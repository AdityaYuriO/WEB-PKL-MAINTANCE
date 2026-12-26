<?php

namespace App\Jobs;

use App\Services\AlumniPrivacyCleanupService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProcessAlumniPrivacyCleanupChunkJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public int $tries = 3;

    public int $timeout = 120;

    public function __construct(
        public readonly int $batchId,
        public readonly int $chunkSize = AlumniPrivacyCleanupService::CHUNK_SIZE,
    ) {
    }

    public function handle(AlumniPrivacyCleanupService $service): void
    {
        // Proses berurutan SATU PER SATU (transaksi terpisah per alumni) dalam 1 Job berjangka waktu 45 detik
        // agar tidak membuat 500 Job baru untuk 500 alumni. Hanya lanjut ke Job berikutnya bila masih tersisa.
        $result = $service->processSequentialSlice($this->batchId, 5000, 45.0);

        if (! $service->usesSyncQueue() && ! $result['locked'] && $result['has_more']) {
            self::dispatch($this->batchId, $this->chunkSize);
        }
    }
}
