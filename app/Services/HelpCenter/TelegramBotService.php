<?php

namespace App\Services\HelpCenter;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;
use InvalidArgumentException;
use RuntimeException;
use Throwable;

class TelegramBotService
{
    private const WEBHOOK_SECRET_PATTERN = '/^[A-Za-z0-9_-]{1,256}$/';

    /**
     * Memeriksa apakah token bot Telegram telah dikonfigurasi dengan format aman.
     */
    public function isConfigured(): bool
    {
        return $this->getValidatedTokenOrNull() !== null
            && $this->getValidatedBaseUrlOrNull() !== null;
    }

    /**
     * Memvalidasi konfigurasi Telegram sebelum melakukan request API.
     *
     * @throws RuntimeException Jika konfigurasi Telegram belum lengkap atau tidak valid.
     */
    public function validateConfiguration(): void
    {
        if ($this->getValidatedBaseUrlOrNull() === null) {
            throw new RuntimeException('Konfigurasi base URL Telegram API tidak valid.');
        }

        if ($this->getValidatedTokenOrNull() === null) {
            throw new RuntimeException('Konfigurasi token bot Telegram belum tersedia atau tidak valid.');
        }
    }

    /**
     * Mengambil username bot Telegram (tanpa awalan @).
     */
    public function getBotUsername(): ?string
    {
        $username = ltrim(trim((string) config('services.telegram.bot_username', '')), '@');

        return $username !== '' ? $username : null;
    }

    /**
     * Memeriksa apakah secret webhook Telegram sudah dikonfigurasi.
     */
    public function isWebhookSecretConfigured(): bool
    {
        return $this->getValidatedWebhookSecretOrNull() !== null;
    }

    /**
     * Memvalidasi secret webhook agar tersedia dan sesuai aturan Telegram Bot API.
     *
     * @throws RuntimeException Jika secret webhook belum diisi atau formatnya tidak valid.
     */
    public function validateWebhookSecretConfiguration(): void
    {
        $rawSecret = trim((string) config('services.telegram.webhook_secret', ''));

        if ($rawSecret === '') {
            throw new RuntimeException('Konfigurasi TELEGRAM_WEBHOOK_SECRET belum diisi.');
        }

        if (preg_match(self::WEBHOOK_SECRET_PATTERN, $rawSecret) !== 1) {
            throw new RuntimeException('TELEGRAM_WEBHOOK_SECRET hanya boleh berisi karakter A-Z, a-z, 0-9, underscore (_), atau strip (-) maksimal 256 karakter.');
        }
    }

    /**
     * Membangun URL lengkap endpoint webhook Help Center dari APP_URL dan route Tahap 4C.
     *
     * @throws RuntimeException Jika APP_URL kosong atau tidak valid.
     */
    public function buildHelpCenterWebhookUrl(): string
    {
        $appUrl = rtrim(trim((string) config('app.url', '')), '/');

        if ($appUrl === '' || filter_var($appUrl, FILTER_VALIDATE_URL) === false) {
            throw new RuntimeException('Konfigurasi APP_URL tidak valid.');
        }

        $relativePath = Route::has('api.help-center.telegram.webhook')
            ? route('api.help-center.telegram.webhook', [], false)
            : '/api/help-center/telegram/webhook';

        return $appUrl.'/'.ltrim($relativePath, '/');
    }

    /**
     * Memvalidasi bahwa URL webhook menggunakan HTTPS yang valid.
     *
     * @throws InvalidArgumentException Jika URL webhook tidak valid atau tidak menggunakan HTTPS.
     */
    public function validateWebhookHttpsUrl(string $url): string
    {
        $normalizedUrl = trim($url);

        if ($normalizedUrl === '' || filter_var($normalizedUrl, FILTER_VALIDATE_URL) === false) {
            throw new InvalidArgumentException('URL webhook Telegram tidak valid.');
        }

        $scheme = strtolower((string) parse_url($normalizedUrl, PHP_URL_SCHEME));
        $host = strtolower((string) parse_url($normalizedUrl, PHP_URL_HOST));

        if ($scheme !== 'https' || $host === '') {
            throw new InvalidArgumentException('URL webhook Telegram wajib menggunakan protokol HTTPS (periksa APP_URL).');
        }

        return $normalizedUrl;
    }

    /**
     * Memverifikasi header secret token webhook Telegram secara constant-time.
     */
    public function verifyWebhookSecret(?string $providedSecret): bool
    {
        $expectedSecret = trim((string) config('services.telegram.webhook_secret', ''));

        if ($expectedSecret === '' || $providedSecret === null || $providedSecret === '') {
            return false;
        }

        return hash_equals($expectedSecret, trim($providedSecret));
    }

    /**
     * Mengirim pesan teks melalui Telegram Bot API secara aman.
     *
     * @param  string|int  $chatId
     * @param  array<string, mixed>  $options
     * @return array{
     *     ok: bool,
     *     status: int|null,
     *     error_code: int|null,
     *     description: string|null,
     *     message_id: int|null,
     *     result: mixed
     * }
     *
     * @throws RuntimeException Jika konfigurasi bot belum siap.
     * @throws InvalidArgumentException Jika chat_id atau teks pesan kosong.
     */
    public function sendMessage(string|int $chatId, string $text, array $options = []): array
    {
        $normalizedChatId = trim((string) $chatId);
        if ($normalizedChatId === '') {
            throw new InvalidArgumentException('Chat ID tujuan Telegram wajib diisi.');
        }

        if (trim($text) === '') {
            throw new InvalidArgumentException('Isi pesan Telegram tidak boleh kosong.');
        }

        $payload = array_filter([
            'chat_id' => $normalizedChatId,
            'text' => $text,
            'parse_mode' => $options['parse_mode'] ?? null,
            'reply_to_message_id' => $options['reply_to_message_id'] ?? null,
            'disable_web_page_preview' => $options['disable_web_page_preview'] ?? null,
            'disable_notification' => $options['disable_notification'] ?? null,
            'reply_markup' => $options['reply_markup'] ?? null,
        ], static fn (mixed $value): bool => $value !== null);

        return $this->postTelegramApi('sendMessage', $payload);
    }

    /**
     * Mengirim foto beserta caption melalui Telegram Bot API (`sendPhoto`).
     *
     * @param  array<string, mixed>  $options
     * @return array{
     *     ok: bool,
     *     status: int|null,
     *     error_code: int|null,
     *     description: string|null,
     *     message_id: int|null,
     *     result: mixed
     * }
     */
    public function sendPhoto(string|int $chatId, string $localFilePath, string $caption = '', array $options = []): array
    {
        $normalizedChatId = trim((string) $chatId);
        if ($normalizedChatId === '') {
            throw new InvalidArgumentException('Chat ID tujuan Telegram wajib diisi.');
        }

        if (! is_file($localFilePath) || ! is_readable($localFilePath)) {
            throw new InvalidArgumentException('Berkas foto tidak ditemukan atau tidak dapat dibaca.');
        }

        $safeFileName = basename($localFilePath);
        $fields = array_filter([
            'chat_id' => $normalizedChatId,
            'caption' => trim($caption) !== '' ? mb_substr(trim($caption), 0, 1024) : null,
            'parse_mode' => $options['parse_mode'] ?? null,
            'reply_to_message_id' => $options['reply_to_message_id'] ?? null,
            'disable_notification' => $options['disable_notification'] ?? null,
        ], static fn (mixed $value): bool => $value !== null);

        return $this->executeTelegramRequest('sendPhoto', function ($http, string $endpoint) use ($localFilePath, $safeFileName, $fields) {
            $contents = @file_get_contents($localFilePath);
            if (! is_string($contents) || $contents === '') {
                throw new InvalidArgumentException('Isi berkas foto kosong atau gagal dibaca.');
            }

            return $http->attach('photo', $contents, $safeFileName)->post($endpoint, $fields);
        });
    }

    /**
     * Mendaftarkan webhook Telegram menggunakan URL HTTPS dan secret_token dari konfigurasi.
     *
     * @param  array<string, mixed>  $options
     * @return array{
     *     ok: bool,
     *     status: int|null,
     *     error_code: int|null,
     *     description: string|null,
     *     message_id: int|null,
     *     result: mixed
     * }
     *
     * @throws RuntimeException Jika konfigurasi bot atau secret webhook belum valid.
     * @throws InvalidArgumentException Jika URL webhook bukan HTTPS.
     */
    public function setWebhook(?string $url = null, array $options = []): array
    {
        $this->validateConfiguration();
        $this->validateWebhookSecretConfiguration();

        $targetUrl = $this->validateWebhookHttpsUrl($url ?? $this->buildHelpCenterWebhookUrl());
        $secretToken = $this->getValidatedWebhookSecretOrNull();

        $payload = array_filter([
            'url' => $targetUrl,
            'secret_token' => $secretToken,
            'allowed_updates' => $options['allowed_updates'] ?? ['message'],
            'drop_pending_updates' => isset($options['drop_pending_updates']) ? (bool) $options['drop_pending_updates'] : null,
            'max_connections' => $options['max_connections'] ?? null,
        ], static fn (mixed $value): bool => $value !== null);

        return $this->postTelegramApi('setWebhook', $payload);
    }

    /**
     * Mengambil status webhook Telegram saat ini (`getWebhookInfo`).
     *
     * @return array{
     *     ok: bool,
     *     status: int|null,
     *     error_code: int|null,
     *     description: string|null,
     *     message_id: int|null,
     *     result: mixed
     * }
     *
     * @throws RuntimeException Jika konfigurasi token bot belum siap.
     */
    public function getWebhookInfo(): array
    {
        return $this->postTelegramApi('getWebhookInfo');
    }

    /**
     * Menghapus konfigurasi webhook Telegram (`deleteWebhook`).
     *
     * @return array{
     *     ok: bool,
     *     status: int|null,
     *     error_code: int|null,
     *     description: string|null,
     *     message_id: int|null,
     *     result: mixed
     * }
     *
     * @throws RuntimeException Jika konfigurasi token bot belum siap.
     */
    public function deleteWebhook(bool $dropPendingUpdates = false): array
    {
        return $this->postTelegramApi('deleteWebhook', [
            'drop_pending_updates' => $dropPendingUpdates,
        ]);
    }

    /**
     * Menjalankan panggilan HTTP ke endpoint Telegram Bot API dengan penanganan error & redaksi rahasia.
     *
     * @param  array<string, mixed>  $payload
     * @return array{
     *     ok: bool,
     *     status: int|null,
     *     error_code: int|null,
     *     description: string|null,
     *     message_id: int|null,
     *     result: mixed
     * }
     *
     * @throws RuntimeException Jika konfigurasi bot belum lengkap/valid.
     */
    private function postTelegramApi(string $method, array $payload = []): array
    {
        return $this->executeTelegramRequest(
            $method,
            static fn ($http, string $endpoint) => $http->asJson()->post($endpoint, $payload)
        );
    }

    /**
     * @param  callable(\Illuminate\Http\Client\PendingRequest, string): Response  $sender
     * @return array{
     *     ok: bool,
     *     status: int|null,
     *     error_code: int|null,
     *     description: string|null,
     *     message_id: int|null,
     *     result: mixed
     * }
     */
    private function executeTelegramRequest(string $method, callable $sender): array
    {
        $this->validateConfiguration();

        $token = $this->getValidatedTokenOrNull();
        $baseUrl = $this->getValidatedBaseUrlOrNull();
        $timeout = max(1, (int) config('services.telegram.timeout', 10));
        $connectTimeout = max(1, (int) config('services.telegram.connect_timeout', 5));
        $endpoint = "{$baseUrl}/bot{$token}/{$method}";

        try {
            $http = Http::timeout($timeout)
                ->connectTimeout($connectTimeout)
                ->acceptJson();

            $response = $sender($http, $endpoint);

            return $this->formatResponse($response, $method, $token);
        } catch (ConnectionException $exception) {
            $safeMessage = $this->sanitizeSensitiveText($exception->getMessage(), $token);

            Log::warning('Koneksi Telegram Bot API gagal atau timeout.', [
                'method' => $method,
                'error' => $safeMessage,
            ]);

            return [
                'ok' => false,
                'status' => null,
                'error_code' => null,
                'description' => 'Koneksi ke server Telegram gagal atau melewati batas waktu.',
                'message_id' => null,
                'result' => null,
            ];
        } catch (Throwable $exception) {
            $safeMessage = $this->sanitizeSensitiveText($exception->getMessage(), $token);

            Log::error('Kesalahan tidak terduga saat memanggil Telegram Bot API.', [
                'method' => $method,
                'error' => $safeMessage,
            ]);

            return [
                'ok' => false,
                'status' => null,
                'error_code' => null,
                'description' => 'Terjadi kegagalan internal saat menghubungi Telegram Bot API.',
                'message_id' => null,
                'result' => null,
            ];
        }
    }

    /**
     * Memformat respons Telegram Bot API dan mencatat kegagalan tanpa data rahasia.
     *
     * @return array{
     *     ok: bool,
     *     status: int|null,
     *     error_code: int|null,
     *     description: string|null,
     *     message_id: int|null,
     *     result: mixed
     * }
     */
    private function formatResponse(Response $response, string $method, ?string $token): array
    {
        $decoded = $response->json();
        $data = is_array($decoded) ? $decoded : [];

        if ($response->successful() && ($data['ok'] ?? false) === true) {
            $result = $data['result'] ?? null;

            if (is_array($result) && is_string($result['last_error_message'] ?? null)) {
                $result['last_error_message'] = $this->sanitizeSensitiveText($result['last_error_message'], $token);
            }

            $rawDescription = is_string($data['description'] ?? null)
                ? $this->sanitizeSensitiveText($data['description'], $token)
                : null;

            return [
                'ok' => true,
                'status' => $response->status(),
                'error_code' => null,
                'description' => $rawDescription,
                'message_id' => is_array($result) && isset($result['message_id']) ? (int) $result['message_id'] : null,
                'result' => $result,
            ];
        }

        $errorCode = isset($data['error_code']) ? (int) $data['error_code'] : null;
        $rawDescription = is_string($data['description'] ?? null)
            ? $data['description']
            : 'Permintaan Telegram Bot API ditolak.';
        $safeDescription = $this->sanitizeSensitiveText($rawDescription, $token);

        Log::warning('Telegram Bot API mengembalikan kegagalan.', [
            'method' => $method,
            'http_status' => $response->status(),
            'error_code' => $errorCode,
            'description' => $safeDescription,
        ]);

        return [
            'ok' => false,
            'status' => $response->status(),
            'error_code' => $errorCode,
            'description' => $safeDescription,
            'message_id' => null,
            'result' => null,
        ];
    }

    private function getValidatedTokenOrNull(): ?string
    {
        $token = trim((string) config('services.telegram.bot_token', ''));

        if ($token === '' || preg_match('/[\s\/?#\\\\]/', $token) === 1) {
            return null;
        }

        return $token;
    }

    private function getValidatedWebhookSecretOrNull(): ?string
    {
        $secret = trim((string) config('services.telegram.webhook_secret', ''));

        if ($secret === '' || preg_match(self::WEBHOOK_SECRET_PATTERN, $secret) !== 1) {
            return null;
        }

        return $secret;
    }

    private function getValidatedBaseUrlOrNull(): ?string
    {
        $baseUrl = rtrim(trim((string) config('services.telegram.api_base_url', 'https://api.telegram.org')), '/');

        if ($baseUrl === '' || filter_var($baseUrl, FILTER_VALIDATE_URL) === false) {
            return null;
        }

        $scheme = strtolower((string) parse_url($baseUrl, PHP_URL_SCHEME));
        if (! in_array($scheme, ['http', 'https'], true)) {
            return null;
        }

        return $baseUrl;
    }

    public function sanitizeSensitiveText(string $text, ?string $token = null): string
    {
        $sanitized = $text;

        if ($token !== null && $token !== '') {
            $sanitized = str_replace($token, '[REDACTED]', $sanitized);
        }

        $webhookSecret = trim((string) config('services.telegram.webhook_secret', ''));
        if ($webhookSecret !== '') {
            $sanitized = str_replace($webhookSecret, '[REDACTED]', $sanitized);
        }

        $sanitized = preg_replace('/\/bot[^\/\s]+/i', '/bot[REDACTED]', $sanitized) ?? $sanitized;
        $sanitized = preg_replace('/(X-Telegram-Bot-Api-Secret-Token\s*[:=]\s*)\S+/i', '$1[REDACTED]', $sanitized) ?? $sanitized;

        return $sanitized;
    }
}
