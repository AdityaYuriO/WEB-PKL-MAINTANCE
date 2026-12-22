<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Konke;
use App\Models\StudentRegistrationLink;
use App\Models\tahunAjaran;
use App\Services\StudentRegistrationLinkService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class PublicStudentRegistrationController extends Controller
{
    public function __construct(
        private readonly StudentRegistrationLinkService $linkService,
    ) {
    }

    public function show(string $slug): View
    {
        $link = StudentRegistrationLink::query()->where('slug', $slug)->first();
        if (! $link instanceof StudentRegistrationLink) {
            return view('student_registration.status', [
                'statusKey' => 'not_found',
                'title' => 'Link Pendaftaran Tidak Ditemukan',
                'message' => 'Tautan pendaftaran yang Anda buka tidak tersedia atau telah dihapus oleh Hubin.',
            ]);
        }

        $statusKey = $link->statusKey();
        if ($statusKey !== 'active') {
            return view('student_registration.status', $this->statusViewData($statusKey));
        }

        $konkes = Konke::query()->orderBy('name_konke')->get(['id', 'name_konke']);
        $kelasList = Kelas::query()->orderBy('kelas')->orderBy('name_kelas')->get(['id', 'kelas', 'konke_id', 'name_kelas']);
        $tahunAjarans = tahunAjaran::query()->orderByDesc('tahun_ajaran')->get(['id', 'tahun_ajaran']);

        return view('student_registration.form', [
            'link' => $link,
            'remainingQuota' => $link->remainingQuota(),
            'konkes' => $konkes,
            'kelasList' => $kelasList,
            'tahunAjarans' => $tahunAjarans,
        ]);
    }

    public function store(Request $request, string $slug): View|RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email:rfc', 'max:255'],
            'nip' => ['required', 'string', 'max:50', 'regex:/^[A-Za-z0-9\.\-\/]+$/'],
            'konke_id' => ['required', 'integer', 'exists:konkes,id'],
            'kelas_id' => ['required', 'integer', 'exists:kelas,id'],
            'tahun_ajaran_id' => ['required', 'integer', 'exists:tahun_ajaran,id'],
            'password' => ['required', 'string', 'min:8', 'max:128', 'confirmed'],
            'token' => ['required', 'string', 'max:64'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.max' => 'Nama lengkap maksimal 255 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'nip.required' => 'NIP/NIS wajib diisi.',
            'nip.regex' => 'Format NIP/NIS tidak valid.',
            'konke_id.required' => 'Konsentrasi keahlian wajib dipilih.',
            'konke_id.exists' => 'Konsentrasi keahlian tidak valid.',
            'kelas_id.required' => 'Kelas wajib dipilih.',
            'kelas_id.exists' => 'Kelas tidak valid.',
            'tahun_ajaran_id.required' => 'Tahun ajaran wajib dipilih.',
            'tahun_ajaran_id.exists' => 'Tahun ajaran tidak valid.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.max' => 'Password maksimal 128 karakter.',
            'password.confirmed' => 'Password dan Re Password harus cocok.',
            'token.required' => 'Token pendaftaran wajib diisi.',
        ]);

        $validated = $validator->validate();

        // Hanya kirim kolom yang diizinkan — field role/status dari request diabaikan total
        $result = $this->linkService->registerStudent($slug, $validated, $request->ip());

        if (($result['ok'] ?? false) === true) {
            return redirect()
                ->route('student-registration.success', ['slug' => $slug])
                ->with('sreg_completed', true);
        }

        $status = (string) ($result['status'] ?? 'not_found');
        if (in_array($status, ['not_found', 'inactive', 'expired', 'quota_full'], true)) {
            return view('student_registration.status', $this->statusViewData($status));
        }

        if ($status === 'invalid_token') {
            return view('student_registration.status', $this->statusViewData('invalid_token'));
        }

        $errors = is_array($result['field_errors'] ?? null)
            ? $result['field_errors']
            : ['token' => 'Pendaftaran tidak dapat diproses. Silakan periksa kembali data Anda.'];

        return back()
            ->withInput($request->except(['password', 'password_confirmation', 'token']))
            ->withErrors($errors);
    }

    public function success(Request $request, string $slug): View|RedirectResponse
    {
        if (! $request->session()->get('sreg_completed')) {
            return redirect()->route('student-registration.show', ['slug' => $slug]);
        }

        return view('student_registration.success');
    }

    /**
     * @return array{statusKey: string, title: string, message: string}
     */
    private function statusViewData(string $statusKey): array
    {
        return match ($statusKey) {
            'inactive' => [
                'statusKey' => 'inactive',
                'title' => 'Link Pendaftaran Dinonaktifkan',
                'message' => 'Tautan pendaftaran ini sedang dinonaktifkan oleh Hubin. Silakan hubungi pihak Hubin untuk informasi lebih lanjut.',
            ],
            'expired' => [
                'statusKey' => 'expired',
                'title' => 'Link Pendaftaran Kedaluwarsa',
                'message' => 'Masa berlaku tautan pendaftaran ini telah berakhir. Silakan minta tautan terbaru kepada Hubin.',
            ],
            'quota_full' => [
                'statusKey' => 'quota_full',
                'title' => 'Kuota Pendaftaran Habis',
                'message' => 'Jumlah maksimal pendaftar pada tautan ini telah tercapai. Silakan hubungi Hubin apabila masih memerlukan akses.',
            ],
            'invalid_token' => [
                'statusKey' => 'invalid_token',
                'title' => 'Token Pendaftaran Tidak Valid',
                'message' => 'Token yang Anda masukkan tidak sesuai dengan tautan pendaftaran ini. Pastikan token yang diberikan Hubin sudah benar dan coba kembali.',
            ],
            default => [
                'statusKey' => 'not_found',
                'title' => 'Link Pendaftaran Tidak Ditemukan',
                'message' => 'Tautan pendaftaran yang Anda buka tidak tersedia atau telah dihapus oleh Hubin.',
            ],
        };
    }
}
