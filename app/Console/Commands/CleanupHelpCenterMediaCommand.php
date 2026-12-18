<?php

namespace App\Console\Commands;

use App\Services\HelpCenter\HelpMediaService;
use Illuminate\Console\Command;

class CleanupHelpCenterMediaCommand extends Command
{
    protected $signature = 'help-center:cleanup-media {--dry-run : Tampilkan jumlah media kedaluwarsa tanpa menghapus}';

    protected $description = 'Menghapus file foto Help Center yang telah melewati batas penyimpanan 48 jam beserta metadata lampirannya tanpa menghapus teks percakapan.';

    public function handle(HelpMediaService $mediaService): int
    {
        $dryRun = (bool) $this->option('dry-run');
        $summary = $mediaService->purgeExpiredMedia($dryRun);

        $prefix = $dryRun ? '[DRY-RUN] ' : '';
        $this->info(sprintf(
            '%sPembersihan media Help Center selesai: %d pesan diproses, %d file fisik dihapus.',
            $prefix,
            $summary['messages_cleaned'],
            $summary['files_deleted']
        ));

        return self::SUCCESS;
    }
}
