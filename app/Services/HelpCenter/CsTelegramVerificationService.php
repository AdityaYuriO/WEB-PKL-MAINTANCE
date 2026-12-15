<?php

namespace App\Services\HelpCenter;

use App\Models\HelpCsAgent;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use InvalidArgumentException;
use RuntimeException;

class CsTelegramVerificationService
{
    private const CODE_ALPHABET = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';

    private const CODE_LENGTH = 8;

    private const DEFAULT_TTL_MINUTES = 15;

    public function __construct(
        private readonly TelegramBotService $telegramBotService
    ) {
    }

    /**
     * Membuat kode verifikasi unik untuk akun pengguna WebPKL yang terdaftar sebagai CS.
     *
     * @return array{
     *     cs_agent_id: int,
     *     code: string,
     *     expires_at: Carbon,
     *     bot_username: string|null,
     *     start_command: string,
     *     deep_link: string|null
     * }
     *
     * @throws RuntimeException Jika user tidak terdaftar sebagai CS atau CS tidak aktif.
     */
    public function generateVerificationCodeForUser(User $user, int $ttlMinutes = self::DEFAULT_TTL_MINUTES): array
    {
        if (! HelpCsAgent::hasAllowedWebRole($user)) {
            throw new RuntimeException('Akun pengguna tidak memenuhi syarat sebagai Customer Service aktif.');
        }

        $agent = HelpCsAgent::query()
            ->where('user_id', $user->id)
            ->first();

        if (! $agent) {
            throw new RuntimeException('Akun pengguna belum terdaftar sebagai Customer Service.');
        }

        return $this->generateVerificationCode($agent, $ttlMinutes);
    }

    /**
     * Memutuskan tautan akun Telegram milik CS yang sedang login secara eksplisit.
     * Tidak dipanggil saat CS hanya mengubah status ketersediaan menjadi busy/offline.
     *
     * @throws RuntimeException Jika akun belum terdaftar sebagai agen CS aktif.
     */
    public function disconnectTelegramForUser(User $user): HelpCsAgent
    {
        $agent = HelpCsAgent::resolveActiveWebAgent($user);
        if (! $agent) {
            throw new RuntimeException('Akun pengguna tidak terdaftar sebagai Customer Service aktif.');
        }

        return $this->disconnectTelegramForAgent($agent, 'agent_self');
    }

    /**
     * Memutuskan tautan akun Telegram suatu agen CS secara aman dalam transaksi terkunci.
     *
     * @throws RuntimeException Jika agen CS tidak ditemukan atau terhapus.
     */
    public function disconnectTelegramForAgent(HelpCsAgent $agent, string $actor = 'hubin'): HelpCsAgent
    {
        return DB::transaction(function () use ($agent, $actor): HelpCsAgent {
            $lockedAgent = HelpCsAgent::withTrashed()
                ->whereKey($agent->id)
                ->lockForUpdate()
                ->first();

            if (! $lockedAgent || $lockedAgent->trashed()) {
                throw new RuntimeException('Agen Customer Service tidak ditemukan.');
            }

            $hadTelegram = filled($lockedAgent->telegram_chat_id) || $lockedAgent->telegram_verified_at !== null;
            $now = now();

            $lockedAgent->update([
                'telegram_chat_id' => null,
                'telegram_username' => null,
                'telegram_verified_at' => null,
                'verification_code' => null,
                'verification_expires_at' => null,
                'availability_status' => 'offline',
                'last_active_at' => $now,
            ]);

            if ($hadTelegram) {
                Log::info('Koneksi Telegram agen Customer Service diputus.', [
                    'cs_agent_id' => $lockedAgent->id,
                    'actor' => $actor,
                ]);
            }

            return $lockedAgent->fresh();
        });
    }

    /**
     * Membuat kode verifikasi Telegram unik dengan masa berlaku untuk agen CS terdaftar.
     *
     * @return array{
     *     cs_agent_id: int,
     *     code: string,
     *     expires_at: Carbon,
     *     bot_username: string|null,
     *     start_command: string,
     *     deep_link: string|null
     * }
     *
     * @throws RuntimeException Jika agen CS terhapus atau tidak aktif.
     * @throws InvalidArgumentException Jika masa berlaku kode tidak valid.
     */
    public function generateVerificationCode(HelpCsAgent $agent, int $ttlMinutes = self::DEFAULT_TTL_MINUTES): array
    {
        if ($ttlMinutes < 1 || $ttlMinutes > 1440) {
            throw new InvalidArgumentException('Masa berlaku kode verifikasi harus antara 1 hingga 1440 menit.');
        }

        return DB::transaction(function () use ($agent, $ttlMinutes): array {
            $lockedAgent = HelpCsAgent::withTrashed()
                ->whereKey($agent->id)
                ->lockForUpdate()
                ->first();

            if (! $lockedAgent || $lockedAgent->trashed()) {
                throw new RuntimeException('Agen Customer Service tidak ditemukan.');
            }

            if (! $lockedAgent->is_active) {
                throw new RuntimeException('Agen Customer Service tidak aktif sehingga tidak dapat membuat kode verifikasi.');
            }

            $code = $this->generateUniqueCode();
            $expiresAt = now()->addMinutes($ttlMinutes);

            $lockedAgent->update([
                'verification_code' => $code,
                'verification_expires_at' => $expiresAt,
            ]);

            $botUsername = $this->telegramBotService->getBotUsername();
            $startCommand = "/start {$code}";
            $deepLink = $botUsername !== null
                ? "https://t.me/{$botUsername}?start={$code}"
                : null;

            Log::info('Kode verifikasi Telegram CS berhasil dibuat.', [
                'cs_agent_id' => $lockedAgent->id,
                'expires_at' => $expiresAt->toIso8601String(),
            ]);

            return [
                'cs_agent_id' => $lockedAgent->id,
                'code' => $code,
                'expires_at' => $expiresAt,
                'bot_username' => $botUsername,
                'start_command' => $startCommand,
                'deep_link' => $deepLink,
            ];
        });
    }

    /**
     * Mengekstrak kode verifikasi dari perintah Telegram `/start KODE_VERIFIKASI`.
     */
    public function parseStartCode(string $text): ?string
    {
        $trimmed = trim($text);
        if ($trimmed === '') {
            return null;
        }

        if (preg_match('/^\/start(?:@([A-Za-z0-9_]+))?(?:\s+([^\s]+))?$/i', $trimmed, $matches) !== 1) {
            return null;
        }

        $mentionedBot = $matches[1] ?? '';
        $expectedBot = $this->telegramBotService->getBotUsername();
        if ($mentionedBot !== '' && $expectedBot !== null && strcasecmp($mentionedBot, $expectedBot) !== 0) {
            return null;
        }

        $rawCode = trim((string) ($matches[2] ?? ''));
        if ($rawCode === '') {
            return null;
        }

        return strtoupper($rawCode);
    }

    /**
     * Memproses payload update Telegram untuk perintah `/start KODE_VERIFIKASI`.
     *
     * @param  array<string, mixed>  $update
     * @return array{
     *     ok: bool,
     *     status: string,
     *     message: string,
     *     reply_text: string,
     *     cs_agent: HelpCsAgent|null,
     *     telegram_reply: array<string, mixed>|null
     * }
     */
    public function handleTelegramStartUpdate(array $update, bool $notifyTelegram = false): array
    {
        $message = $update['message'] ?? null;
        if (! is_array($message)) {
            return $this->buildFailureResult(
                'invalid_update',
                'Payload update Telegram tidak berisi objek pesan.',
                'Format pesan tidak dapat diproses.'
            );
        }

        $chat = is_array($message['chat'] ?? null) ? $message['chat'] : [];
        $chatId = isset($chat['id']) ? trim((string) $chat['id']) : '';
        $chatType = isset($chat['type']) ? strtolower(trim((string) $chat['type'])) : 'private';

        if ($chatId === '') {
            return $this->buildFailureResult(
                'missing_chat_id',
                'Chat ID Telegram tidak ditemukan pada payload update.',
                'Gagal mengidentifikasi akun Telegram Anda.'
            );
        }

        if ($chatType !== 'private') {
            return $this->buildFailureResult(
                'unsupported_chat_type',
                'Verifikasi CS hanya dapat dilakukan melalui chat pribadi dengan bot.',
                'Silakan kirim perintah verifikasi melalui chat pribadi langsung ke bot.'
            );
        }

        $text = is_string($message['text'] ?? null) ? $message['text'] : '';
        $from = is_array($message['from'] ?? null) ? $message['from'] : [];
        $username = is_string($from['username'] ?? null) ? $from['username'] : null;

        return $this->verifyByStartCommand($text, $chatId, $username, $notifyTelegram);
    }

    /**
     * Memverifikasi perintah `/start KODE_VERIFIKASI` dan menautkan akun Telegram ke CS.
     *
     * @return array{
     *     ok: bool,
     *     status: string,
     *     message: string,
     *     reply_text: string,
     *     cs_agent: HelpCsAgent|null,
     *     telegram_reply: array<string, mixed>|null
     * }
     */
    public function verifyByStartCommand(
        string $text,
        string|int $chatId,
        ?string $telegramUsername = null,
        bool $notifyTelegram = false
    ): array {
        $normalizedChatId = trim((string) $chatId);
        if ($normalizedChatId === '' || strlen($normalizedChatId) > 64) {
            return $this->buildFailureResult(
                'invalid_chat_id',
                'Telegram Chat ID tidak valid.',
                'Gagal mengidentifikasi Chat ID Telegram Anda.'
            );
        }

        $trimmedText = trim($text);
        $invalidCodeReply = 'Kode aktivasi tidak valid. Silakan periksa kembali kode yang Anda masukkan dan coba lagi menggunakan perintah /start [CODE].';
        $expiredCodeReply = 'Kode aktivasi sudah kedaluwarsa. Silakan buat kode aktivasi baru melalui Panel CS WebPKL.';
        $alreadyLinkedReply = 'Aktivasi ditolak. Akun Telegram Anda sudah terhubung dengan akun WebPKL lain. Silakan putuskan koneksi akun sebelumnya melalui Panel CS WebPKL terlebih dahulu.';
        $verifiedSuccessReply = "Berhasil! Akun Telegram Anda telah terhubung dengan WebPKL sebagai Agent Customer Service.\n\nSekarang Anda dapat menerima notifikasi tiket dan membalas pesan siswa melalui bot Telegram TATA RIKSA K-ONE.";

        if (preg_match('/^\/start(?:@([A-Za-z0-9_]+))?(?:\s+([^\s]+))?$/i', $trimmedText, $matches) !== 1) {
            return $this->sendVerificationReplyIfNeeded(
                $notifyTelegram,
                $normalizedChatId,
                $this->buildFailureResult(
                    'unsupported_command',
                    'Pesan bukan perintah /start verifikasi CS.',
                    $invalidCodeReply
                )
            );
        }

        $mentionedBot = $matches[1] ?? '';
        $expectedBot = $this->telegramBotService->getBotUsername();
        if ($mentionedBot !== '' && $expectedBot !== null && strcasecmp($mentionedBot, $expectedBot) !== 0) {
            return $this->buildFailureResult(
                'wrong_bot',
                'Perintah ditujukan untuk username bot yang berbeda.',
                'Perintah tidak ditujukan untuk bot Help Center WebPKL.'
            );
        }

        $code = $this->parseStartCode($trimmedText);
        if ($code === null) {
            return $this->sendVerificationReplyIfNeeded(
                $notifyTelegram,
                $normalizedChatId,
                $this->buildFailureResult(
                    'missing_code',
                    'Kode verifikasi tidak disertakan setelah perintah /start.',
                    $invalidCodeReply
                )
            );
        }

        if (strlen($code) > 32) {
            return $this->sendVerificationReplyIfNeeded(
                $notifyTelegram,
                $normalizedChatId,
                $this->buildFailureResult(
                    'invalid_code',
                    'Format kode verifikasi tidak valid.',
                    $invalidCodeReply
                )
            );
        }

        $normalizedUsername = $this->normalizeUsername($telegramUsername);

        $result = DB::transaction(function () use (
            $code,
            $normalizedChatId,
            $normalizedUsername,
            $invalidCodeReply,
            $expiredCodeReply,
            $alreadyLinkedReply,
            $verifiedSuccessReply
        ): array {
            $agent = HelpCsAgent::withTrashed()
                ->where('verification_code', $code)
                ->lockForUpdate()
                ->first();

            if (! $agent || $agent->trashed()) {
                Log::warning('Verifikasi Telegram CS ditolak: kode tidak cocok atau agen tidak terdaftar.', [
                    'telegram_chat_id' => $normalizedChatId,
                    'reason' => 'invalid_or_unregistered',
                ]);

                return $this->buildFailureResult(
                    'invalid_code',
                    'Kode verifikasi tidak valid atau akun belum terdaftar sebagai CS.',
                    $invalidCodeReply
                );
            }

            if (! $agent->is_active) {
                Log::warning('Verifikasi Telegram CS ditolak: agen CS tidak aktif.', [
                    'cs_agent_id' => $agent->id,
                    'telegram_chat_id' => $normalizedChatId,
                    'reason' => 'agent_inactive',
                ]);

                return $this->buildFailureResult(
                    'agent_inactive',
                    'Akun CS berstatus tidak aktif.',
                    'Akun CS Anda sedang nonaktif. Hubungi administrator WebPKL untuk mengaktifkannya.'
                );
            }

            if ($agent->user_id !== null) {
                $linkedUser = User::query()->find($agent->user_id);
                if (! HelpCsAgent::hasAllowedWebRole($linkedUser)) {
                    Log::warning('Verifikasi Telegram CS ditolak: akun pengguna WebPKL tidak valid atau nonaktif.', [
                        'cs_agent_id' => $agent->id,
                        'telegram_chat_id' => $normalizedChatId,
                        'reason' => 'agent_user_ineligible',
                    ]);

                    return $this->buildFailureResult(
                        'agent_user_ineligible',
                        'Akun WebPKL yang tertaut tidak memenuhi syarat sebagai agen CS.',
                        'Akun WebPKL Anda tidak lagi memiliki hak akses sebagai Customer Service.'
                    );
                }
            }

            if ($agent->verification_expires_at === null || $agent->verification_expires_at->isPast()) {
                Log::warning('Verifikasi Telegram CS ditolak: kode verifikasi kedaluwarsa.', [
                    'cs_agent_id' => $agent->id,
                    'telegram_chat_id' => $normalizedChatId,
                    'reason' => 'code_expired',
                ]);

                return $this->buildFailureResult(
                    'code_expired',
                    'Kode verifikasi Telegram CS sudah kedaluwarsa.',
                    $expiredCodeReply
                );
            }

            $existingChatOwner = HelpCsAgent::withTrashed()
                ->where('telegram_chat_id', $normalizedChatId)
                ->where('id', '!=', $agent->id)
                ->lockForUpdate()
                ->first();

            if ($existingChatOwner !== null) {
                Log::warning('Verifikasi Telegram CS ditolak: Telegram Chat ID sudah digunakan CS lain.', [
                    'cs_agent_id' => $agent->id,
                    'telegram_chat_id' => $normalizedChatId,
                    'reason' => 'chat_id_conflict',
                ]);

                return $this->buildFailureResult(
                    'chat_id_conflict',
                    'Satu Telegram Chat ID tidak boleh terhubung ke lebih dari satu akun CS.',
                    $alreadyLinkedReply
                );
            }

            $now = now();

            $agent->update([
                'telegram_chat_id' => $normalizedChatId,
                'telegram_username' => $normalizedUsername,
                'telegram_verified_at' => $now,
                'last_active_at' => $now,
                'verification_code' => null,
                'verification_expires_at' => null,
            ]);

            Log::info('Akun Telegram CS berhasil diverifikasi dan dihubungkan.', [
                'cs_agent_id' => $agent->id,
                'telegram_chat_id' => $normalizedChatId,
            ]);

            return [
                'ok' => true,
                'status' => 'verified',
                'message' => 'Akun Telegram CS berhasil diverifikasi.',
                'reply_text' => $verifiedSuccessReply,
                'cs_agent' => $agent->fresh(),
                'telegram_reply' => null,
            ];
        });

        return $this->sendVerificationReplyIfNeeded($notifyTelegram, $normalizedChatId, $result);
    }

    /**
     * Kirim balasan hasil verifikasi ke Telegram hanya saat diminta oleh webhook dan bot terkonfigurasi.
     *
     * @param  array<string, mixed>  $result
     * @return array<string, mixed>
     */
    private function sendVerificationReplyIfNeeded(bool $notifyTelegram, string $normalizedChatId, array $result): array
    {
        $replyText = trim((string) ($result['reply_text'] ?? ''));

        if (! $notifyTelegram || $normalizedChatId === '' || $replyText === '' || ! $this->telegramBotService->isConfigured()) {
            return $result;
        }

        try {
            $result['telegram_reply'] = $this->telegramBotService->sendMessage($normalizedChatId, $replyText);
        } catch (\Throwable $e) {
            Log::warning('Gagal mengirim balasan verifikasi CS ke Telegram.', [
                'telegram_chat_id' => $normalizedChatId,
                'status' => $result['status'] ?? null,
                'exception' => $e::class,
            ]);

            $result['telegram_reply'] = [
                'ok' => false,
                'description' => 'Gagal mengirim balasan ke Telegram API.',
            ];
        }

        return $result;
    }

    private function generateUniqueCode(): string
    {
        $alphabetLength = strlen(self::CODE_ALPHABET);

        for ($attempt = 0; $attempt < 10; $attempt++) {
            $code = '';
            for ($i = 0; $i < self::CODE_LENGTH; $i++) {
                $code .= self::CODE_ALPHABET[random_int(0, $alphabetLength - 1)];
            }

            $exists = HelpCsAgent::withTrashed()
                ->where('verification_code', $code)
                ->exists();

            if (! $exists) {
                return $code;
            }
        }

        throw new RuntimeException('Gagal menghasilkan kode verifikasi unik. Silakan coba lagi.');
    }

    private function normalizeUsername(?string $username): ?string
    {
        if ($username === null) {
            return null;
        }

        $clean = ltrim(trim($username), '@');
        if ($clean === '') {
            return null;
        }

        return Str::limit($clean, 100, '');
    }

    /**
     * @return array{
     *     ok: bool,
     *     status: string,
     *     message: string,
     *     reply_text: string,
     *     cs_agent: HelpCsAgent|null,
     *     telegram_reply: array<string, mixed>|null
     * }
     */
    private function buildFailureResult(string $status, string $message, string $replyText): array
    {
        return [
            'ok' => false,
            'status' => $status,
            'message' => $message,
            'reply_text' => $replyText,
            'cs_agent' => null,
            'telegram_reply' => null,
        ];
    }
}
