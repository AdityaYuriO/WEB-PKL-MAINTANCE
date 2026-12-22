<?php

namespace App\Http\Controllers;

use App\Models\StudentRegistrationLink;
use App\Services\StudentRegistrationLinkService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class HubinStudentRegistrationLinkController extends Controller
{
    public function __construct(
        private readonly StudentRegistrationLinkService $linkService,
    ) {
    }

    public function index(Request $request): View
    {
        $this->authorize('viewAny', StudentRegistrationLink::class);

        $links = StudentRegistrationLink::query()
            ->with(['creator:id,name', 'usages' => function ($query): void {
                $query->with(['user' => function ($userQuery): void {
                    $userQuery->select('id', 'name', 'nip', 'email', 'kelas_id', 'konke_id', 'tahun_ajaran', 'created_at')
                        ->with(['kelas:id,name_kelas,kelas', 'konke:id,name_konke']);
                }])->orderByDesc('registered_at');
            }])
            ->orderByDesc('created_at')
            ->paginate(10);

        $revealedTokens = [];
        foreach ($links->items() as $link) {
            $revealedTokens[$link->id] = $this->linkService->revealToken($link);
        }

        $stats = [
            'total_links' => StudentRegistrationLink::query()->count(),
            'active_links' => StudentRegistrationLink::query()
                ->where('is_active', true)
                ->where('expires_at', '>=', now())
                ->whereColumn('used_count', '<', 'max_uses')
                ->count(),
            'total_registered' => (int) StudentRegistrationLink::query()->sum('used_count'),
        ];

        return view('hubin.student_registration.index', [
            'links' => $links,
            'revealedTokens' => $revealedTokens,
            'stats' => $stats,
            'suggestedToken' => $this->linkService->generateSecureToken(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', StudentRegistrationLink::class);

        $validator = Validator::make($request->all(), [
            'label' => ['required', 'string', 'max:120'],
            'token' => ['nullable', 'string', 'min:8', 'max:64', 'regex:/^[A-Za-z0-9\-_]+$/'],
            'max_uses' => ['required', 'integer', 'min:1', 'max:5000'],
            'expires_at' => ['required', 'date', 'after:now'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'label.required' => 'Nama/label link wajib diisi.',
            'label.max' => 'Nama/label link maksimal 120 karakter.',
            'token.min' => 'Token pendaftaran minimal 8 karakter.',
            'token.max' => 'Token pendaftaran maksimal 64 karakter.',
            'token.regex' => 'Token hanya boleh berisi huruf, angka, tanda hubung (-), atau garis bawah (_).',
            'max_uses.required' => 'Batas maksimal pendaftar wajib diisi.',
            'max_uses.integer' => 'Batas maksimal pendaftar harus berupa angka.',
            'max_uses.min' => 'Batas maksimal pendaftar minimal 1 siswa.',
            'max_uses.max' => 'Batas maksimal pendaftar maksimal 5000 siswa.',
            'expires_at.required' => 'Tanggal dan jam kedaluwarsa wajib diisi.',
            'expires_at.date' => 'Format tanggal kedaluwarsa tidak valid.',
            'expires_at.after' => 'Tanggal kedaluwarsa harus di masa mendatang.',
        ]);

        $validated = $validator->validate();
        $validated['is_active'] = $request->boolean('is_active', true);

        $result = $this->linkService->createLink($validated, $request->user());

        return redirect()
            ->route('hubin.student-registration.index')
            ->with('success', 'Link pendaftaran siswa berhasil dibuat.')
            ->with('created_link_url', $result['link']->publicUrl())
            ->with('created_link_token', $result['plain_token'])
            ->with('created_link_label', $result['link']->label);
    }

    public function toggle(Request $request, StudentRegistrationLink $link): RedirectResponse
    {
        $this->authorize('update', $link);

        $updated = $this->linkService->toggleStatus($link, $request->user());
        $label = $updated->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('success', "Link pendaftaran \"{$updated->label}\" berhasil {$label}.");
    }

    public function destroy(StudentRegistrationLink $link): RedirectResponse
    {
        $this->authorize('delete', $link);

        $title = $link->label;
        $this->linkService->deleteLink($link);

        return redirect()
            ->route('hubin.student-registration.index')
            ->with('success', "Link pendaftaran \"{$title}\" berhasil dihapus.");
    }
}
