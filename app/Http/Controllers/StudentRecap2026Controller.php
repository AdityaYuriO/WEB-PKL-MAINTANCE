<?php

namespace App\Http\Controllers;

use App\Models\StudentRecapAiResult;
use App\Services\Recap2026AiService;
use App\Services\Recap2026Service;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class StudentRecap2026Controller extends Controller
{
    public function __construct(
        private readonly Recap2026Service $recapService,
        private readonly Recap2026AiService $aiService,
    ) {
    }

    public function show(Request $request): View
    {
        $user = $request->user();
        if (! $user || strtolower(trim((string) $user->role)) !== 'siswa' || strtolower(trim((string) $user->status)) === 'alumni') {
            abort(403, 'Fitur Recap 2026 hanya tersedia untuk siswa aktif.');
        }

        $recap = $this->recapService->buildForStudent($user);
        $predicate = $this->aiService->resolveForStudent((int) $user->id, $recap);

        return view('siswa.recap-2026.index', [
            'recap' => $recap,
            'predicate' => $predicate,
            'dashboardUrl' => route('siswa.dashboard'),
            'jurnalUrl' => route('jurnal.index'),
            'absensiUrl' => route('absensi.index'),
            'statusUrl' => route('siswa.recap-2026.status'),
        ]);
    }

    /**
     * Polling read-only untuk mengambil hasil AI yang telah selesai oleh Queue/Job.
     * TIDAK pernah memicu pemanggilan AI baru.
     */
    public function status(Request $request): JsonResponse
    {
        $user = $request->user();
        if (! $user || strtolower(trim((string) $user->role)) !== 'siswa' || strtolower(trim((string) $user->status)) === 'alumni') {
            abort(403, 'Akses tidak diizinkan.');
        }

        if (! Schema::hasTable('student_recap_ai_results')) {
            return response()->json(['ok' => false, 'status' => 'completed'], 200);
        }

        $record = StudentRecapAiResult::query()
            ->where('user_id', (int) $user->id)
            ->where('period_year', (int) config('recap.year', 2026))
            ->first();

        if (! $record instanceof StudentRecapAiResult) {
            return response()->json([
                'ok' => true,
                'status' => 'missing',
            ])->header('Cache-Control', 'no-store, no-cache, must-revalidate, private');
        }

        return response()->json([
            'ok' => true,
            'status' => (string) $record->status,
            'predicate' => $record->toPredicatePayload(),
        ])->header('Cache-Control', 'no-store, no-cache, must-revalidate, private');
    }

    public function photo(Request $request, int $journalId): BinaryFileResponse
    {
        $user = $request->user();
        if (! $user || strtolower(trim((string) $user->role)) !== 'siswa' || strtolower(trim((string) $user->status)) === 'alumni') {
            abort(403, 'Akses tidak diizinkan.');
        }

        $resolved = $this->recapService->resolveStudentJournalPhotoAbsolutePath((int) $user->id, $journalId);
        if ($resolved === null) {
            abort(404);
        }

        return response()->file($resolved['path'], [
            'Content-Type' => $resolved['mime'],
            'Cache-Control' => 'private, max-age=3600',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
