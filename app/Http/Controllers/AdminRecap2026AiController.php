<?php

namespace App\Http\Controllers;

use App\Models\StudentRecapAiResult;
use App\Models\User;
use App\Services\Recap2026AiService;
use App\Services\Recap2026Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AdminRecap2026AiController extends Controller
{
    public function __construct(
        private readonly Recap2026Service $recapService,
        private readonly Recap2026AiService $aiService,
    ) {
    }

    public function index(Request $request): View
    {
        $this->ensureAdministrator($request);

        $year = (int) config('recap.year', 2026);
        $statusFilter = trim((string) $request->query('status', ''));
        $search = trim((string) $request->query('q', ''));

        $query = StudentRecapAiResult::query()
            ->with('user:id,name,nip,role,status')
            ->where('period_year', $year);

        if (in_array($statusFilter, [
            StudentRecapAiResult::STATUS_PENDING,
            StudentRecapAiResult::STATUS_PROCESSING,
            StudentRecapAiResult::STATUS_COMPLETED,
            StudentRecapAiResult::STATUS_FAILED,
        ], true)) {
            $query->where('status', $statusFilter);
        }

        if ($search !== '') {
            $like = '%'.addcslashes($search, '%_\\').'%';
            $query->whereHas('user', function ($q) use ($like): void {
                $q->where('name', 'like', $like)->orWhere('nip', 'like', $like);
            });
        }

        $results = $query->latest('updated_at')->paginate(20)->withQueryString();

        $summary = DB::table('student_recap_ai_results')
            ->where('period_year', $year)
            ->selectRaw("
                COUNT(*) as total_rows,
                SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed_cnt,
                SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending_cnt,
                SUM(CASE WHEN status = 'processing' THEN 1 ELSE 0 END) as processing_cnt,
                SUM(CASE WHEN status = 'failed' THEN 1 ELSE 0 END) as failed_cnt,
                SUM(CASE WHEN source = 'ai' THEN 1 ELSE 0 END) as ai_cnt,
                SUM(CASE WHEN source = 'fallback' THEN 1 ELSE 0 END) as fallback_cnt,
                COALESCE(SUM(prompt_tokens), 0) as sum_prompt_tokens,
                COALESCE(SUM(completion_tokens), 0) as sum_completion_tokens,
                COALESCE(SUM(total_tokens), 0) as sum_total_tokens
            ")
            ->first();

        return view('administrator.recap_ai.index', [
            'results' => $results,
            'summary' => $summary,
            'statusFilter' => $statusFilter,
            'search' => $search,
            'provider' => $this->aiService->resolveProviderName(),
            'year' => $year,
        ]);
    }

    public function regenerate(Request $request, int $userId): RedirectResponse
    {
        $admin = $this->ensureAdministrator($request);

        $student = User::query()
            ->whereKey($userId)
            ->where('role', 'siswa')
            ->first();

        if (! $student instanceof User) {
            return back()->with('error', 'Akun siswa tidak ditemukan.');
        }

        $recap = $this->recapService->buildForStudent($student);
        if (empty($recap['has_any_data'])) {
            return back()->with('error', 'Siswa ini belum memiliki data absensi atau jurnal 2026 untuk diregenerasi.');
        }

        $record = $this->aiService->triggerAdminRegeneration((int) $student->id, (int) $admin->id, $recap);

        $msg = $record->provider === 'none'
            ? 'Provider AI belum dikonfigurasi. Hasil disimpan ulang menggunakan fallback lokal.'
            : 'Regenerasi AI untuk '.$student->name.' telah dijadwalkan (status: '.$record->status.').';

        return back()->with('success', $msg);
    }

    private function ensureAdministrator(Request $request): User
    {
        $user = $request->user();
        if (! $user instanceof User || strtolower(trim((string) $user->role)) !== 'administrator') {
            abort(403, 'Hanya Administrator yang berwenang mengelola regenerasi Recap 2026 AI.');
        }

        return $user;
    }
}
