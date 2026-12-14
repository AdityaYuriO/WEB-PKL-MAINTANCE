<?php

namespace App\Console\Commands;

use App\Services\HelpCenter\TelegramBotService;
use Carbon\Carbon;
use Illuminate\Console\Command;
use InvalidArgumentException;
use RuntimeException;

class HelpCenterTelegramWebhookCommand extends Command
{
    protected $signature = 'help-center:telegram-webhook
        {action=info : Aksi webhook Telegram (set|info|delete)}
        {--drop-pending : Hapus pending updates saat set atau delete webhook}';

    protected $description = 'Mengelola registrasi, status, dan penghapusan webhook Telegram Help Center';

    public function handle(TelegramBotService $botService): int
    {
        $action = strtolower(trim((string) $this->argument('action')));

        $action = match ($action) {
            'register', 'set' => 'set',
            'status', 'info' => 'info',
            'remove', 'delete' => 'delete',
            default => $action,
        };

        if (! in_array($action, ['set', 'info', 'delete'], true)) {
            $this->error("Aksi '{$action}' tidak dikenali. Gunakan: set, info, atau delete.");
            $this->line('Contoh:');
            $this->line('  php artisan help-center:telegram-webhook set');
            $this->line('  php artisan help-center:telegram-webhook info');
            $this->line('  php artisan help-center:telegram-webhook delete --drop-pending');

            return self::FAILURE;
        }

        $this->renderSafeConfigStatus($botService);

        try {
            return match ($action) {
                'set' => $this->handleSetWebhook($botService),
                'info' => $this->handleGetWebhookInfo($botService),
                'delete' => $this->handleDeleteWebhook($botService),
            };
        } catch (InvalidArgumentException|RuntimeException $exception) {
            $this->error($botService->sanitizeSensitiveText($exception->getMessage()));

            return self::FAILURE;
        }
    }

    private function handleSetWebhook(TelegramBotService $botService): int
    {
        $targetUrl = $botService->validateWebhookHttpsUrl($botService->buildHelpCenterWebhookUrl());
        $dropPending = (bool) $this->option('drop-pending');

        $this->line("Mendaftarkan webhook ke: {$targetUrl}");

        $response = $botService->setWebhook($targetUrl, [
            'drop_pending_updates' => $dropPending,
        ]);

        if (! $response['ok']) {
            return $this->renderApiFailure($botService, 'Gagal mendaftarkan webhook Telegram.', $response);
        }

        $description = $response['description'] ?: 'Webhook Telegram berhasil didaftarkan.';
        $this->info($botService->sanitizeSensitiveText($description));

        return self::SUCCESS;
    }

    private function handleGetWebhookInfo(TelegramBotService $botService): int
    {
        $response = $botService->getWebhookInfo();

        if (! $response['ok']) {
            return $this->renderApiFailure($botService, 'Gagal mengambil informasi webhook Telegram.', $response);
        }

        $info = is_array($response['result']) ? $response['result'] : [];
        $registeredUrl = trim((string) ($info['url'] ?? ''));

        $this->info('Informasi Webhook Telegram:');
        $this->table(
            ['Parameter', 'Nilai'],
            [
                ['URL Webhook', $registeredUrl !== '' ? $registeredUrl : '(belum terdaftar)'],
                ['Custom Certificate', ! empty($info['has_custom_certificate']) ? 'Ya' : 'Tidak'],
                ['Pending Updates', (string) ($info['pending_update_count'] ?? 0)],
                ['Max Connections', isset($info['max_connections']) ? (string) $info['max_connections'] : '-'],
                ['Allowed Updates', ! empty($info['allowed_updates']) && is_array($info['allowed_updates']) ? implode(', ', $info['allowed_updates']) : '(default Telegram)'],
                ['Error Terakhir', isset($info['last_error_date']) ? Carbon::createFromTimestamp((int) $info['last_error_date'])->toDateTimeString() : '-'],
                ['Pesan Error Terakhir', is_string($info['last_error_message'] ?? null) ? $botService->sanitizeSensitiveText($info['last_error_message']) : '-'],
            ]
        );

        return self::SUCCESS;
    }

    private function handleDeleteWebhook(TelegramBotService $botService): int
    {
        $dropPending = (bool) $this->option('drop-pending');
        $response = $botService->deleteWebhook($dropPending);

        if (! $response['ok']) {
            return $this->renderApiFailure($botService, 'Gagal menghapus webhook Telegram.', $response);
        }

        $description = $response['description'] ?: 'Webhook Telegram berhasil dihapus.';
        $this->info($botService->sanitizeSensitiveText($description));

        return self::SUCCESS;
    }

    private function renderSafeConfigStatus(TelegramBotService $botService): void
    {
        $username = $botService->getBotUsername();
        $tokenStatus = $botService->isConfigured() ? 'Tersedia (disembunyikan)' : 'Belum dikonfigurasi';
        $secretStatus = $botService->isWebhookSecretConfigured() ? 'Tersedia (disembunyikan)' : 'Belum dikonfigurasi / tidak valid';

        $this->line('Konfigurasi Bot Help Center:');
        $this->line('  Bot Username    : '.($username !== null ? "@{$username}" : '(belum diisi)'));
        $this->line("  Bot Token       : {$tokenStatus}");
        $this->line("  Webhook Secret  : {$secretStatus}");
    }

    /**
     * @param  array<string, mixed>  $response
     */
    private function renderApiFailure(TelegramBotService $botService, string $headline, array $response): int
    {
        $this->error($headline);

        if ($response['status'] !== null) {
            $this->line('  HTTP Status : '.$response['status']);
        }

        if ($response['error_code'] !== null) {
            $this->line('  Error Code  : '.$response['error_code']);
        }

        $description = is_string($response['description'] ?? null)
            ? $botService->sanitizeSensitiveText($response['description'])
            : 'Permintaan gagal.';

        $this->line("  Keterangan  : {$description}");

        return self::FAILURE;
    }
}
