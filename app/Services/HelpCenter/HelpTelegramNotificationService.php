<?php

namespace App\Services\HelpCenter;

use App\Models\HelpCsAgent;
use App\Models\HelpMessage;
use App\Models\HelpTicket;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

class HelpTelegramNotificationService
{
    private const MAX_BODY_CHARS = 3000;

    public function __construct(
        private readonly TelegramBotService $telegramBotService
    ) {
    }

    /**
     * Mengirim notifikasi ke Telegram CS saat tiket ditugaskan atau dialihkan kepadanya.
     *
     * @return array{sent: bool, status: string, telegram_message_id: int|null, message: HelpMessage|null}
     */
    public function notifyTicketAssigned(
        HelpTicket $ticket,
        ?HelpMessage $preferredMessage = null,
        bool $isReassignment = false
    ): array {
        $targetMessage = $preferredMessage
            ?? $ticket->messages()
                ->where('sender_type', 'student')
                ->orderByDesc('created_at')
                ->orderByDesc('id')
                ->first()
            ?? $ticket->messages()
                ->where('sender_type', '!=', 'cs')
                ->orderByDesc('created_at')
                ->orderByDesc('id')
                ->first();

        $title = $isReassignment ? 'Pengalihan Tiket Bantuan' : 'Tiket Bantuan Baru';

        return $this->dispatchToAssignedCs($ticket, $targetMessage, $title);
    }

    /**
     * Meneruskan pesan baru dari siswa ke Telegram CS yang sedang ditugaskan pada tiket.
     *
     * @return array{sent: bool, status: string, telegram_message_id: int|null, message: HelpMessage|null}
     */
    public function notifyStudentMessage(
        HelpTicket $ticket,
        HelpMessage $studentMessage,
        bool $wasReassigned = false
    ): array {
        $title = $wasReassigned ? 'Pengalihan Tiket Bantuan' : 'Pesan Baru dari Siswa';

        return $this->dispatchToAssignedCs($ticket, $studentMessage, $title);
    }

    /**
     * Menjalankan pengiriman aman satu arah dari WebPKL ke Telegram CS dengan proteksi duplikasi dan gagal-aman.
     *
     * @return array{sent: bool, status: string, telegram_message_id: int|null, message: HelpMessage|null}
     */
    private function dispatchToAssignedCs(
        HelpTicket $ticket,
        ?HelpMessage $targetMessage,
        string $title
    ): array {
        $freshTicket = HelpTicket::query()
            ->with(['student:id,name,nip'])
            ->find($ticket->id);

        if (! $freshTicket || $freshTicket->status === 'closed' || $freshTicket->assigned_cs_id === null) {
            return $this->skipResult('ticket_not_dispatchable', $targetMessage);
        }

        if ($targetMessage !== null) {
            $freshTarget = HelpMessage::query()->find($targetMessage->id);
            if (! $freshTarget || $freshTarget->sender_type === 'cs' || $freshTarget->source === 'telegram') {
                return $this->skipResult('skipped_loop_prevention', $freshTarget ?? $targetMessage);
            }
            $targetMessage = $freshTarget;
        }

        $csAgent = HelpCsAgent::query()->find($freshTicket->assigned_cs_id);
        if (! $csAgent || ! $csAgent->is_active || $csAgent->telegram_verified_at === null || blank($csAgent->telegram_chat_id)) {
            return $this->skipResult('cs_telegram_unavailable', $targetMessage);
        }

        $targetChatId = trim((string) $csAgent->telegram_chat_id);

        if (! $this->telegramBotService->isConfigured()) {
            Log::warning('Notifikasi Telegram Help Center dilewati karena konfigurasi bot belum lengkap.', [
                'ticket_id' => $freshTicket->id,
                'cs_agent_id' => $csAgent->id,
            ]);

            return $this->skipResult('bot_not_configured', $targetMessage);
        }

        $lockKey = $targetMessage !== null
            ? 'help_tg_notify_msg_'.$targetMessage->id.'_'.md5($targetChatId)
            : 'help_tg_notify_ticket_'.$freshTicket->id.'_'.md5($targetChatId);

        return Cache::lock($lockKey, 15)->block(5, function () use ($freshTicket, $csAgent, $targetChatId, $targetMessage, $title): array {
            $lockedTicket = HelpTicket::query()->with(['student:id,name,nip'])->find($freshTicket->id);
            if (! $lockedTicket || $lockedTicket->status === 'closed' || (int) $lockedTicket->assigned_cs_id !== (int) $csAgent->id) {
                return $this->skipResult('ticket_state_changed', $targetMessage);
            }

            $freshMessage = $targetMessage !== null ? HelpMessage::query()->find($targetMessage->id) : null;
            if ($freshMessage !== null) {
                if ((int) $freshMessage->ticket_id !== (int) $lockedTicket->id
                    || $freshMessage->sender_type === 'cs'
                    || $freshMessage->source === 'telegram') {
                    return $this->skipResult('skipped_loop_prevention', $freshMessage);
                }

                if ($this->alreadyDeliveredToChat($freshMessage, $targetChatId)) {
                    return [
                        'sent' => false,
                        'status' => 'duplicate_skipped',
                        'telegram_message_id' => $freshMessage->telegram_message_id,
                        'message' => $freshMessage,
                    ];
                }
            }

            $text = $this->formatNotificationText($lockedTicket, $freshMessage, $title);

            try {
                $localPhotoPath = $this->resolveReadablePhotoPath($freshMessage);
                if ($localPhotoPath !== null) {
                    $apiResponse = $this->telegramBotService->sendPhoto($targetChatId, $localPhotoPath, $text);
                } else {
                    $apiResponse = $this->telegramBotService->sendMessage($targetChatId, $text, [
                        'disable_web_page_preview' => true,
                    ]);
                }
            } catch (Throwable $exception) {
                Log::error('Pengecualian saat mengirim notifikasi tiket ke Telegram CS.', [
                    'ticket_id' => $lockedTicket->id,
                    'cs_agent_id' => $csAgent->id,
                    'error' => $this->telegramBotService->sanitizeSensitiveText($exception->getMessage()),
                ]);

                $apiResponse = [
                    'ok' => false,
                    'message_id' => null,
                ];
            }

            $sentOk = ($apiResponse['ok'] ?? false) === true;
            $tgMessageId = $sentOk && isset($apiResponse['message_id']) ? (int) $apiResponse['message_id'] : null;

            if ($freshMessage !== null) {
                $freshMessage = DB::transaction(function () use ($freshMessage, $targetChatId, $tgMessageId, $sentOk): HelpMessage {
                    $lockedMsg = HelpMessage::query()->whereKey($freshMessage->id)->lockForUpdate()->first();
                    if (! $lockedMsg) {
                        return $freshMessage;
                    }

                    $lockedMsg->update([
                        'telegram_chat_id' => $targetChatId,
                        'telegram_message_id' => $sentOk ? $tgMessageId : null,
                        'delivery_status' => $sentOk ? 'sent' : 'failed',
                    ]);

                    return $lockedMsg->fresh();
                });
            }

            return [
                'sent' => $sentOk,
                'status' => $sentOk ? 'sent' : 'failed',
                'telegram_message_id' => $tgMessageId,
                'message' => $freshMessage,
            ];
        });
    }

    private function alreadyDeliveredToChat(HelpMessage $message, string $targetChatId): bool
    {
        return $message->delivery_status === 'sent'
            && $message->telegram_chat_id === $targetChatId
            && $message->telegram_message_id !== null;
    }

    private function resolveReadablePhotoPath(?HelpMessage $message): ?string
    {
        if (! $message || $message->message_type !== 'image' || blank($message->attachment_path) || $message->deleted_at !== null) {
            return null;
        }

        try {
            $disk = Storage::disk('local');
            $relPath = (string) $message->attachment_path;
            if (! $disk->exists($relPath)) {
                return null;
            }

            $absPath = $disk->path($relPath);

            return is_file($absPath) && is_readable($absPath) ? $absPath : null;
        } catch (Throwable) {
            return null;
        }
    }

    private function formatNotificationText(HelpTicket $ticket, ?HelpMessage $message, string $title): string
    {
        $studentName = $ticket->resolveStudentName();
        $studentNip = $ticket->resolveStudentNip();
        $studentLine = filled($studentNip) ? "{$studentName} ({$studentNip})" : $studentName;

        if ($message !== null && filled($message->message)) {
            $body = Str::limit(trim((string) $message->message), self::MAX_BODY_CHARS, '...');
            if ($message->message_type === 'image' && filled($message->attachment_path)) {
                $body = "[Lampiran Foto]\n".$body;
            }
        } elseif ($message !== null && $message->message_type === 'image' && filled($message->attachment_path)) {
            $body = '(Mengirim lampiran foto)';
        } else {
            $body = '(Belum ada teks pesan)';
        }

        return implode("\n", [
            "[{$title}]",
            "No. Tiket: {$ticket->ticket_number}",
            "Kategori: {$ticket->category}",
            "Subjek: {$ticket->subject}",
            "Siswa: {$studentLine}",
            '',
            'Pesan Terbaru:',
            $body,
            '',
            'Balas pesan ini menggunakan fitur Reply Telegram untuk menjawab siswa.',
        ]);
    }

    /**
     * @return array{sent: bool, status: string, telegram_message_id: int|null, message: HelpMessage|null}
     */
    private function skipResult(string $status, ?HelpMessage $message): array
    {
        return [
            'sent' => false,
            'status' => $status,
            'telegram_message_id' => $message?->telegram_message_id,
            'message' => $message,
        ];
    }
}
