<?php

namespace App\Jobs;

use App\Services\Recap2026AiService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class GenerateRecap2026AiJob implements ShouldQueue, ShouldBeUnique
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    /**
     * Jangan ulang otomatis agar token tidak terbakar saat API gangguan/kuota habis.
     * Regenerasi hanya melalui aksi manual Administrator.
     */
    public int $tries = 1;

    public int $timeout = 30;

    public int $uniqueFor = 120;

    /**
     * @param  array<string, mixed>  $promptSummary  Hanya ringkasan agregat & cuplikan tersanitasi (nol PII).
     * @param  array<string, mixed>  $fallbackPayload
     * @param  array<string, int>  $statsForGuard
     */
    public function __construct(
        public readonly int $recordId,
        public readonly int $userId,
        public readonly int $periodYear,
        public readonly array $promptSummary,
        public readonly array $fallbackPayload,
        public readonly array $statsForGuard,
    ) {
    }

    public function uniqueId(): string
    {
        return 'recap-ai-'.$this->userId.'-'.$this->periodYear;
    }

    public function handle(Recap2026AiService $aiService): void
    {
        $aiService->processQueuedRecord(
            $this->recordId,
            $this->promptSummary,
            $this->fallbackPayload,
            $this->statsForGuard
        );
    }
}
