<?php

namespace App\Http\Controllers;

use App\Jobs\ProcessAlumniPrivacyCleanupChunkJob;
use App\Models\AlumniPrivacyCleanupBatch;
use App\Services\AlumniPrivacyCleanupService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;
use RuntimeException;

class AlumniPrivacyCleanupController extends Controller
{
    public function __construct(
        private readonly AlumniPrivacyCleanupService $cleanupService,
    ) {
    }

    public function index(Request $request): View
    {
        $this->authorize('viewAny', AlumniPrivacyCleanupBatch::class);

        $filters = [
            'search' => trim((string) $request->query('search', '')),
            'status' => trim((string) $request->query('status', '')),
        ];

        $alumni = $this->cleanupService
            ->buildAlumniQuery($filters)
            ->paginate(15)
            ->withQueryString();

        $activeBatch = $this->cleanupService->getActiveBatch();
        $latestBatch = $activeBatch ?? $this->cleanupService->getLatestBatch();

        $auditBatches = Schema::hasTable('alumni_privacy_cleanup_batches')
            ? AlumniPrivacyCleanupBatch::query()
                ->with('initiator:id,nip,role')
                ->latest('id')
                ->limit(8)
                ->get()
            : collect();

        return view('alumni_privacy.index', [
            'alumni' => $alumni,
            'stats' => $this->cleanupService->getSummaryStats(),
            'filters' => $filters,
            'categories' => AlumniPrivacyCleanupService::CLEANUP_CATEGORIES,
            'retainedItems' => AlumniPrivacyCleanupService::RETAINED_DATA_ITEMS,
            'activeBatchData' => $activeBatch ? $this->cleanupService->serializeBatch($activeBatch) : null,
            'latestBatchData' => $latestBatch ? $this->cleanupService->serializeBatch($latestBatch) : null,
            'auditBatches' => $auditBatches,
            'routePrefix' => $this->resolveRoutePrefix($request),
            'executionMode' => $this->cleanupService->usesSyncQueue() ? 'chunked_sync' : 'queue',
        ]);
    }

    public function startBulk(Request $request): JsonResponse
    {
        $this->authorize('execute', AlumniPrivacyCleanupBatch::class);

        $validated = $request->validate([
            'confirmed' => ['required', 'accepted'],
        ], [
            'confirmed.accepted' => 'Konfirmasi eksplisit wajib dicentang sebelum penghapusan dijalankan.',
        ]);

        if (! $validated) {
            return $this->jsonNoStore(['ok' => false, 'message' => 'Konfirmasi wajib disetujui.'], 422);
        }

        try {
            $result = $this->cleanupService->startBulkCleanup($request->user());
            $batch = $result['batch'];

            if ($result['already_active'] && $batch instanceof AlumniPrivacyCleanupBatch) {
                return $this->jsonNoStore([
                    'ok' => false,
                    'already_active' => true,
                    'message' => 'Masih ada proses penghapusan massal yang sedang berjalan.',
                    'batch' => $this->cleanupService->serializeBatch($batch),
                ], 409);
            }

            return $this->jsonNoStore([
                'ok' => true,
                'message' => 'Proses penghapusan data pribadi alumni dimulai.',
                'batch' => $this->cleanupService->serializeBatch($batch),
            ], 202);
        } catch (RuntimeException $e) {
            return $this->jsonNoStore([
                'ok' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    public function startSingle(Request $request, int $userId): JsonResponse
    {
        $this->authorize('execute', AlumniPrivacyCleanupBatch::class);

        $request->validate([
            'confirmed' => ['required', 'accepted'],
        ], [
            'confirmed.accepted' => 'Konfirmasi eksplisit wajib dicentang sebelum penghapusan dijalankan.',
        ]);

        try {
            $result = $this->cleanupService->startSingleCleanup($request->user(), $userId);
            $batch = $result['batch'];

            return $this->jsonNoStore([
                'ok' => true,
                'message' => $batch->isActive()
                    ? 'Permintaan penghapusan data pribadi alumni telah dijadwalkan.'
                    : 'Pemrosesan data pribadi alumni selesai.',
                'batch' => $this->cleanupService->serializeBatch($batch, $result['last_item']),
            ], $batch->isActive() ? 202 : 200);
        } catch (RuntimeException $e) {
            return $this->jsonNoStore([
                'ok' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    public function batchStatus(int $batchId): JsonResponse
    {
        $batch = AlumniPrivacyCleanupBatch::query()->findOrFail($batchId);
        $this->authorize('view', $batch);

        return $this->jsonNoStore([
            'ok' => true,
            'batch' => $this->cleanupService->serializeBatch($batch),
        ]);
    }

    public function processNextChunk(Request $request, int $batchId): JsonResponse
    {
        $batch = AlumniPrivacyCleanupBatch::query()->findOrFail($batchId);
        $this->authorize('processBatch', $batch);

        $sliceSeconds = max(0.0, min(2.5, (float) $request->input('slice_seconds', 0)));
        $lastProcessedItem = null;
        $processedItems = [];

        if ($this->cleanupService->usesSyncQueue() && $batch->isActive()) {
            $result = $sliceSeconds > 0.0
                ? $this->cleanupService->processSequentialSlice($batch->id, 200, $sliceSeconds)
                : $this->cleanupService->processSequentialSlice($batch->id, AlumniPrivacyCleanupService::CHUNK_SIZE, 0.0);

            $lastProcessedItem = $result['last_item'];
            $processedItems = $result['processed_items'] ?? [];
        }

        $fresh = AlumniPrivacyCleanupBatch::query()->findOrFail($batch->id);

        return $this->jsonNoStore([
            'ok' => true,
            'batch' => $this->cleanupService->serializeBatch($fresh, $lastProcessedItem, $processedItems),
        ]);
    }

    public function retryFailed(int $batchId): JsonResponse
    {
        $batch = AlumniPrivacyCleanupBatch::query()->findOrFail($batchId);
        $this->authorize('processBatch', $batch);

        try {
            $updated = $this->cleanupService->retryFailedItems($batch);

            return $this->jsonNoStore([
                'ok' => true,
                'message' => 'Melanjutkan pemrosesan untuk alumni yang gagal.',
                'batch' => $this->cleanupService->serializeBatch($updated),
            ], 202);
        } catch (RuntimeException $e) {
            return $this->jsonNoStore([
                'ok' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    private function resolveRoutePrefix(Request $request): string
    {
        return $request->routeIs('hubin.alumni-privacy.*')
            ? 'hubin.alumni-privacy.'
            : 'administrator.alumni-privacy.';
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function jsonNoStore(array $data, int $status = 200): JsonResponse
    {
        return response()->json($data, $status, [
            'Cache-Control' => 'no-store, no-cache, must-revalidate, private',
            'Pragma' => 'no-cache',
            'Expires' => '0',
        ]);
    }
}
