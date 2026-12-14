<?php

namespace App\Http\Controllers;

use App\Models\HelpCsAgent;
use App\Models\HelpTelegramLog;
use App\Services\HelpCenter\CsTelegramVerificationService;
use App\Services\HelpCenter\HelpTicketService;
use App\Services\HelpCenter\TelegramBotService;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use JsonException;
use Throwable;

class HelpTelegramWebhookController extends Controller
{
    private const MAX_PAYLOAD_BYTES = 65536;

    private const MAX_TEXT_LENGTH = 4096;

    public function __construct(
        private readonly TelegramBotService $telegramBotService,
        private readonly CsTelegramVerificationService $verificationService,
        private readonly HelpTicketService $ticketService
    ) {
    }

    /**
     * Menerima dan memproses update webhook Telegram Bot Help Center secara stateless.
     */
    public function handle(Request $request): JsonResponse
    {
        if (! $this->telegramBotService->verifyWebhookSecret($request->header('X-Telegram-Bot-Api-Secret-Token'))) {
            return response()->json([
                'ok' => false,
                'message' => 'Unauthorized webhook request.',
            ], 401);
        }

        if (! $request->isJson()) {
            return response()->json([
                'ok' => false,
                'message' => 'Unsupported content type.',
            ], 415);
        }

        $rawBody = (string) $request->getContent();
        if (trim($rawBody) === '') {
            return response()->json([
                'ok' => false,
                'message' => 'Empty webhook payload.',
            ], 400);
        }

        if (strlen($rawBody) > self::MAX_PAYLOAD_BYTES) {
            return response()->json([
                'ok' => false,
                'message' => 'Payload exceeds maximum allowed size.',
            ], 413);
        }

        try {
            $payload = json_decode($rawBody, true, 16, JSON_THROW_ON_ERROR);
        } catch (JsonException) {
            return response()->json([
                'ok' => false,
                'message' => 'Malformed JSON payload.',
            ], 400);
        }

        if (! is_array($payload) || ! isset($payload['update_id']) || ! is_int($payload['update_id']) || $payload['update_id'] <= 0) {
            return response()->json([
                'ok' => false,
                'message' => 'Invalid Telegram update payload.',
            ], 400);
        }

        $updateId = $payload['update_id'];
        $eventType = $this->detectEventType($payload);
        $message = is_array($payload['message'] ?? null) ? $payload['message'] : null;
        $chatId = $this->extractChatId($message);
        $messageId = $this->extractMessageId($message);

        try {
            $log = HelpTelegramLog::create([
                'telegram_update_id' => $updateId,
                'telegram_chat_id' => $chatId,
                'telegram_message_id' => $messageId,
                'event_type' => $eventType,
                'payload' => $this->sanitizePayloadForLog($payload),
                'processing_status' => 'received',
                'received_at' => now(),
            ]);
        } catch (QueryException $exception) {
            if ($this->isDuplicateEntryException($exception)) {
                return response()->json([
                    'ok' => true,
                    'status' => 'duplicate_ignored',
                ], 200);
            }

            Log::error('Gagal mencatat log awal webhook Telegram.', [
                'telegram_update_id' => $updateId,
                'error' => $this->telegramBotService->sanitizeSensitiveText($exception->getMessage()),
            ]);

            return response()->json([
                'ok' => false,
                'message' => 'Failed to persist webhook log.',
            ], 500);
        }

        try {
            return $this->processUpdate($log, $payload, $eventType, $message, $chatId, $messageId);
        } catch (Throwable $exception) {
            $safeError = Str::limit($this->telegramBotService->sanitizeSensitiveText($exception->getMessage()), 1000, '...');

            $log->update([
                'processing_status' => 'failed',
                'error_message' => $safeError,
                'processed_at' => now(),
            ]);

            Log::error('Kegagalan pemrosesan webhook Telegram Help Center.', [
                'help_telegram_log_id' => $log->id,
                'telegram_update_id' => $updateId,
                'exception' => $exception::class,
                'error' => $safeError,
            ]);

            return response()->json([
                'ok' => false,
                'message' => 'Internal webhook processing error.',
            ], 500);
        }
    }

    /**
     * @param  array<string, mixed>  $payload
     * @param  array<string, mixed>|null  $message
     */
    private function processUpdate(
        HelpTelegramLog $log,
        array $payload,
        string $eventType,
        ?array $message,
        ?string $chatId,
        ?int $messageId
    ): JsonResponse {
        if ($eventType !== 'message' || $message === null) {
            return $this->markIgnored($log, 'ignored_irrelevant_update', 'Jenis update Telegram tidak diproses.');
        }

        $from = is_array($message['from'] ?? null) ? $message['from'] : null;
        if ($from === null || ($from['is_bot'] ?? false) === true) {
            return $this->markIgnored($log, 'ignored_bot_sender', 'Pesan berasal dari bot atau pengirim tidak valid.');
        }

        $chatType = strtolower(trim((string) data_get($message, 'chat.type', '')));
        if ($chatType !== 'private' || $chatId === null) {
            return $this->markIgnored($log, 'ignored_non_private_chat', 'Webhook hanya memproses chat pribadi.');
        }

        $fromId = isset($from['id']) ? trim((string) $from['id']) : '';
        if ($fromId !== '' && $fromId !== $chatId) {
            return $this->markIgnored($log, 'ignored_sender_chat_mismatch', 'Identitas pengirim Telegram tidak sesuai dengan chat.');
        }

        $text = $message['text'] ?? null;
        if (! is_string($text) || trim($text) === '') {
            return $this->markIgnored($log, 'ignored_non_text_message', 'Pesan tidak memiliki teks untuk diproses.');
        }

        if (mb_strlen($text, 'UTF-8') > self::MAX_TEXT_LENGTH) {
            return $this->markIgnored($log, 'ignored_oversized_text', 'Panjang teks pesan melebihi batas yang diizinkan.');
        }

        $trimmedText = trim($text);

        if ($this->isStartCommand($trimmedText)) {
            return $this->handleStartCommand($log, $payload);
        }

        if (str_starts_with($trimmedText, '/')) {
            return $this->handleUnknownCommand($log, $chatId);
        }

        return $this->handlePlainTextMessage($log, $message, $trimmedText, $chatId, $messageId);
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    private function handleStartCommand(HelpTelegramLog $log, array $payload): JsonResponse
    {
        $verification = $this->verificationService->handleTelegramStartUpdate($payload, false);

        $log->update([
            'processing_status' => $verification['ok'] ? 'processed' : 'ignored',
            'error_message' => $verification['ok'] ? null : $verification['status'],
            'processed_at' => now(),
        ]);

        return response()->json([
            'ok' => true,
            'status' => $verification['status'],
        ], 200);
    }

    private function handleUnknownCommand(HelpTelegramLog $log, string $chatId): JsonResponse
    {
        $csAgent = $this->findVerifiedActiveCsByChatId($chatId);
        if ($csAgent !== null) {
            $csAgent->update(['last_active_at' => now()]);
        }

        $log->update([
            'processing_status' => 'ignored',
            'error_message' => 'Perintah tidak dikenal tanpa konteks tiket.',
            'processed_at' => now(),
        ]);

        return response()->json([
            'ok' => false,
            'rejected' => true,
            'status' => 'unknown_command',
            'message' => 'Perintah Telegram tidak dikenal dan diabaikan.',
        ], 200);
    }

    /**
     * @param  array<string, mixed>  $message
     */
    private function handlePlainTextMessage(
        HelpTelegramLog $log,
        array $message,
        string $text,
        string $chatId,
        ?int $messageId
    ): JsonResponse {
        $replyToMessageId = data_get($message, 'reply_to_message.message_id');
        $outcome = $this->ticketService->recordCsTelegramReply(
            $chatId,
            $messageId,
            $replyToMessageId,
            $text
        );

        if (! $outcome['ok']) {
            return $this->markIgnored(
                $log,
                $outcome['status'],
                $outcome['reason'] ?? 'Pesan Telegram ditolak.',
                $outcome['ticket_id'],
                rejectedPayload: true
            );
        }

        $log->update([
            'ticket_id' => $outcome['ticket_id'],
            'processing_status' => 'processed',
            'processed_at' => now(),
        ]);

        return response()->json([
            'ok' => true,
            'status' => $outcome['status'],
            'ticket_id' => $outcome['ticket_id'],
            'help_message_id' => $outcome['message']?->id,
        ], 200);
    }

    private function findVerifiedActiveCsByChatId(string $chatId): ?HelpCsAgent
    {
        return HelpCsAgent::query()
            ->where('telegram_chat_id', $chatId)
            ->where('is_active', true)
            ->whereNotNull('telegram_verified_at')
            ->first();
    }

    private function markIgnored(
        HelpTelegramLog $log,
        string $responseStatus,
        string $reason,
        ?int $ticketId = null,
        bool $rejectedPayload = false
    ): JsonResponse {
        $log->update([
            'ticket_id' => $ticketId,
            'processing_status' => 'ignored',
            'error_message' => $reason,
            'processed_at' => now(),
        ]);

        $response = [
            'ok' => ! $rejectedPayload,
            'status' => $responseStatus,
        ];

        if ($rejectedPayload) {
            $response['rejected'] = true;
            $response['message'] = $reason;
        }

        return response()->json($response, 200);
    }

    private function isStartCommand(string $text): bool
    {
        return preg_match('/^\/start(?:@[A-Za-z0-9_]+)?(?:\s|$)/i', $text) === 1;
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    private function detectEventType(array $payload): string
    {
        $knownKeys = [
            'message',
            'edited_message',
            'channel_post',
            'edited_channel_post',
            'callback_query',
            'inline_query',
            'chosen_inline_result',
            'my_chat_member',
            'chat_member',
            'chat_join_request',
        ];

        foreach ($knownKeys as $key) {
            if (array_key_exists($key, $payload)) {
                return Str::limit($key, 50, '');
            }
        }

        return 'unknown';
    }

    /**
     * @param  array<string, mixed>|null  $message
     */
    private function extractChatId(?array $message): ?string
    {
        if ($message === null) {
            return null;
        }

        $chatId = data_get($message, 'chat.id');
        if ($chatId === null || (! is_int($chatId) && ! is_string($chatId))) {
            return null;
        }

        $normalized = trim((string) $chatId);
        if ($normalized === '') {
            return null;
        }

        return Str::limit($normalized, 64, '');
    }

    /**
     * @param  array<string, mixed>|null  $message
     */
    private function extractMessageId(?array $message): ?int
    {
        if ($message === null) {
            return null;
        }

        $messageId = $message['message_id'] ?? null;

        return is_int($messageId) && $messageId > 0 ? $messageId : null;
    }

    /**
     * Menyamarkan kode verifikasi /start dan data sensitif sebelum payload disimpan ke log DB.
     *
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    private function sanitizePayloadForLog(array $payload): array
    {
        $sanitized = $payload;

        if (isset($sanitized['message']['text']) && is_string($sanitized['message']['text'])) {
            $sanitized['message']['text'] = $this->maskStartVerificationCode($sanitized['message']['text']);
        }

        if (isset($sanitized['edited_message']['text']) && is_string($sanitized['edited_message']['text'])) {
            $sanitized['edited_message']['text'] = $this->maskStartVerificationCode($sanitized['edited_message']['text']);
        }

        return $sanitized;
    }

    private function maskStartVerificationCode(string $text): string
    {
        $masked = preg_replace(
            '/^(\/start(?:@[A-Za-z0-9_]+)?)\s+\S+(.*)$/i',
            '$1 [REDACTED]$2',
            trim($text)
        ) ?? $text;

        return $this->telegramBotService->sanitizeSensitiveText($masked);
    }

    private function isDuplicateEntryException(QueryException $exception): bool
    {
        $sqlState = (string) ($exception->errorInfo[0] ?? '');
        $driverCode = (int) ($exception->errorInfo[1] ?? 0);

        if ($driverCode === 1062) {
            return true;
        }

        return $sqlState === '23000' && str_contains(strtoupper($exception->getMessage()), 'UNIQUE');
    }
}
