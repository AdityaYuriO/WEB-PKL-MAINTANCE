<?php

namespace App\Http\Controllers;

use App\Models\AbsensiGuru;
use App\Models\HelpCsAgent;
use App\Models\PengajuanPkl;
use App\Models\PengajuanUsulan;
use App\Models\User;
use App\Models\UsulanIduka;
use App\Models\PindahPkl;
use App\Services\Auth\LoginPasswordGuardService;
use App\Services\Auth\PwaLoginTrackerService;
use App\Services\Auth\TwoFactorAuthService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class HakAksesController extends Controller
{
    public function hubin()
    {
        // Data Usulan dari dua tabel
        $jumlahUsulan = PengajuanUsulan::count() + UsulanIduka::count();

        // Status Diterima
        $jumlahDiterima = PengajuanUsulan::where('status', 'diterima')->count()
            + UsulanIduka::where('status', 'diterima')->count();

        // Status Ditolak
        $jumlahDitolak = PengajuanUsulan::where('status', 'ditolak')->count()
            + UsulanIduka::where('status', 'ditolak')->count();



        return view('hubin.dashboard', compact(
            'jumlahUsulan',
            'jumlahDiterima',
            'jumlahDitolak'
        ));
    }

    function siswa()
    {
        $user = auth()->user();

        $usulanSiswa = UsulanIduka::where('user_id', $user->id)->get();
        $pengajuanSiswa = PengajuanPkl::where('siswa_id', $user->id)->with('iduka')->get();
        $usulanPkl = PengajuanUsulan::with(['iduka'])->where('user_id', $user->id)->get();

        $sudahDiterima = PengajuanPkl::where('siswa_id', $user->id)
            ->where('status', 'diterima')
            ->exists();

        // 🔍 Cek apakah sudah pernah mengajukan usulan atau pengajuan PKL dan statusnya proses/diterima
        $usulanAktif = UsulanIduka::where('user_id', $user->id)
            ->whereIn('status', ['proses', 'diterima'])
            ->exists();

        $pengajuanAktif = PengajuanUsulan::where('user_id', $user->id)
            ->whereIn('status', ['proses', 'diterima'])
            ->exists();

        $sudahAjukan = $usulanAktif || $pengajuanAktif;

        $user = Auth::user()->load('pembimbing');

        // ✅ Cek status spesifik: proses atau diterima
        $statusAjukan = UsulanIduka::where('user_id', $user->id)
            ->whereIn('status', ['proses', 'diterima'])
            ->value('status') ?? PengajuanUsulan::where('user_id', $user->id)
                ->whereIn('status', ['proses', 'diterima'])
                ->value('status');

        // 🔍 Tambahan: Ambil data riwayat pindah PKL
        // Di Controller function siswa()
$riwayatPindahPkl = PindahPkl::where('siswa_id', $user->id)
    ->with([
        'idukaLama:id,nama',
        'historyPkl' // Load relasi historyPkl
    ])
    ->orderBy('created_at', 'desc')
    ->get();

        // 🔍 Cek status pengajuan pindah PKL terbaru
        $statusPindahPkl = PindahPkl::where('siswa_id', $user->id)
            ->whereIn('status', ['menunggu','menunggu_surat','diterima_iduka','ditolak_iduka','siap_kirim'])
            ->latest()
            ->first();

        // 🔍 Cek kelengkapan data pribadi siswa dari database
        $user->load('dataPribadi');
        $isDataLengkap = $user->isDataPribadiLengkap();
        $missingFields = $user->getMissingDataPribadiFields();

        return view('siswa.dashboard', compact(
            'usulanSiswa',
            'pengajuanSiswa',
            'usulanPkl',
            'sudahDiterima',
            'sudahAjukan',
            'statusAjukan',
            'user',
            'riwayatPindahPkl',
            'statusPindahPkl',
            'isDataLengkap',
            'missingFields'
        ));
    }

    function guru()
    {
        $user = auth()->user();

        // Cek status absensi hari ini
        $todayAbsensi = AbsensiGuru::where('user_id', $user->id)
            ->where('tanggal', Carbon::today()->toDateString())
            ->first();

        $sudahAbsen = $todayAbsensi ? true : false;
        $sudahPulang = $todayAbsensi && $todayAbsensi->jam_pulang ? true : false;
        $statusHariIni = $todayAbsensi ? $todayAbsensi->status : null;

        // Ambil riwayat absensi guru (7 hari terakhir)
        $riwayatAbsensi = AbsensiGuru::where('user_id', $user->id)
            ->orderBy('tanggal', 'desc')
            ->orderBy('created_at', 'desc')
            ->take(7)
            ->get();

        // Data lokasi sekolah
        $lokasiSekolah = [
            'latitude' => -7.161891,
            'longitude' => 108.328864,
            'radius' => 1000 // dalam meter
        ];

        return view('dashboard', compact(
            'sudahAbsen',
            'sudahPulang',
            'statusHariIni',
            'riwayatAbsensi',
            'lokasiSekolah',
            'todayAbsensi'
        ));
    }


    function iduka()
    {
        return view('iduka.dashboard');
    }
    function kaprog()
    {
        return view('kaprog.dashboard');
    }
    function persuratan()
    {
        return view('persuratan.dashboard');
    }


    function ppkl()
    {
        return view('dashboard');
    }
    function orangtua()
    {
        return view('orangtua.dashboard');
    }
    function psekolah()
    {
        return view('dashboard');
    }
    function kepsek()
    {
        return view('dashboard');
    }
    function pendamping()
    {
        return view('dashboard');
    }

    public function administrator()
    {
        $user = Auth::user();
        $activeCsAgent = HelpCsAgent::resolveActiveWebAgent($user);

        return view('administrator.dashboard', compact('activeCsAgent'));
    }
    public function index(Request $request)
    {
        return view('login', [
            'biometricIntentActive' => WebAuthnController::hasValidActivationIntent($request),
        ]);
    }
    public function login(Request $request, ?LoginPasswordGuardService $loginGuard = null)
    {
        $request->validate([
            'nip' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'nip.required' => 'nip Wajib Diisi',
            'nip.string' => 'nip tidak valid',
            'password.required' => 'Password Wajib Diisi',
            'password.string' => 'Password tidak valid',
        ]);

        $loginGuard ??= app(LoginPasswordGuardService::class);
        $twoFactor = app(TwoFactorAuthService::class);
        $nip = (string) $request->input('nip');
        $password = (string) $request->input('password');

        $attempt = $loginGuard->verifyCredentialsWithoutLogin($nip, $password);

        if ($attempt['status'] === LoginPasswordGuardService::STATUS_AUTHENTICATED && $attempt['user'] instanceof User) {
            $user = $attempt['user'];

            // Jika 2FA aktif dan perangkat belum dipercaya, tahan sesi autentikasi sampai OTP valid
            if ($twoFactor->isEnabled($user) && ! $twoFactor->hasValidTrustedDevice($user, $request)) {
                if (Auth::guard('web')->check()) {
                    Auth::guard('web')->logout();
                }

                $request->session()->regenerate();
                $request->session()->put(TwoFactorChallengeController::SESSION_KEY, [
                    'user_id' => (int) $user->id,
                    'expires_at' => now()->addMinutes(TwoFactorChallengeController::CHALLENGE_TTL_MINUTES)->timestamp,
                    'attempts' => 0,
                    'is_pwa_standalone' => $request->input('is_pwa_standalone') === '1' ? '1' : '0',
                    'pwa_device_key' => (string) $request->input('pwa_device_key', ''),
                ]);

                if ($request->expectsJson()) {
                    return response()->json([
                        'ok' => false,
                        'two_factor_required' => true,
                        'redirect' => route('two-factor.challenge.show'),
                    ], 200);
                }

                return redirect()->route('two-factor.challenge.show');
            }

            Auth::login($user);
            $request->session()->regenerate();
            app(PwaLoginTrackerService::class)->recordIfStandaloneLogin($user, $request);

            $dashboardRedirect = $this->redirectToDashboardByRole(
                (string) $user->role,
                (string) ($user->status ?? '')
            );
            $isAlumni = strtolower(trim((string) $user->role)) === 'siswa'
                && strtolower(trim((string) ($user->status ?? ''))) === 'alumni';

            if (WebAuthnController::consumeActivationIntent($request) && ! $isAlumni) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'ok' => true,
                        'biometric_enroll' => true,
                        'csrf_token' => csrf_token(),
                        'options_url' => route('security.biometric.options', [], false),
                        'register_url' => route('security.biometric.register', [], false),
                        'diagnostic_url' => route('security.biometric.diagnostic', [], false),
                        'redirect' => $dashboardRedirect->getTargetUrl(),
                    ], 200);
                }

                return $dashboardRedirect->with('biometric_autostart', true);
            }

            if ($request->expectsJson()) {
                return response()->json([
                    'ok' => true,
                    'biometric_enroll' => false,
                    'redirect' => $dashboardRedirect->getTargetUrl(),
                ], 200);
            }

            return $dashboardRedirect;
        }

        if ($attempt['status'] === LoginPasswordGuardService::STATUS_ENCRYPTION_ERROR) {
            if ($request->expectsJson()) {
                return response()->json([
                    'ok' => false,
                    'message' => LoginPasswordGuardService::ENCRYPTION_ERROR_MESSAGE,
                    'errors' => [
                        'auth_encryption' => [LoginPasswordGuardService::ENCRYPTION_ERROR_MESSAGE],
                    ],
                ], 422);
            }

            return redirect('/login')
                ->withErrors([
                    'auth_encryption' => LoginPasswordGuardService::ENCRYPTION_ERROR_MESSAGE,
                ])
                ->withInput($request->only('nip'));
        }

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => false,
                'message' => LoginPasswordGuardService::GENERIC_INVALID_MESSAGE,
                'errors' => [
                    'nip' => [LoginPasswordGuardService::GENERIC_INVALID_MESSAGE],
                ],
            ], 422);
        }

        return redirect('/login')
            ->withErrors(LoginPasswordGuardService::GENERIC_INVALID_MESSAGE)
            ->withInput($request->only('nip'));
    }

    public function alumni(Request $request)
    {
        $user = $request->user();
        if (! $user) {
            return redirect()->route('login');
        }

        $role = strtolower(trim((string) ($user->role ?? '')));
        $status = strtolower(trim((string) ($user->status ?? '')));

        if ($role !== 'siswa' || $status !== 'alumni') {
            return $this->redirectToDashboardByRole((string) $user->role, (string) ($user->status ?? ''));
        }

        return view('siswa.alumni', [
            'user' => $user,
        ]);
    }

    public function redirectToDashboardByRole(string $role, string $status = '')
    {
        if (strtolower(trim($role)) === 'siswa' && strtolower(trim($status)) === 'alumni') {
            return redirect()->route('alumni.page');
        }

        if ($role == 'hubin') {
            return redirect()->route('hubin.dashboard');
        } elseif ($role == 'siswa') {
            return redirect()->route('siswa.dashboard');
        } elseif ($role == 'kaprog') {
            return redirect()->route('kaprog.dashboard');
        } elseif ($role == 'guru') {
            return redirect()->route('guru.dashboard');
        } elseif ($role == 'ppkl') {
            return redirect()->route('ppkl.dashboard');
        } elseif ($role == 'psekolah') {
            return redirect()->route('psekolah.dashboard');
        } elseif ($role == 'iduka') {
            return redirect()->route('iduka.dashboard');
        } elseif ($role == 'orangtua') {
            return redirect()->route('orangtua.dashboard');
        } elseif ($role == 'persuratan') {
            return redirect()->route('persuratan.dashboard');
        } elseif ($role == 'kepsek') {
            return redirect()->route('kepsek.dashboard');
        } elseif ($role == 'pendamping') {
            return redirect()->route('pendamping.dashboard');
        } elseif ($role == 'administrator') {
            return redirect()->route('administrator.dashboard');
        }

        return redirect('/');
    }
    public function logout()
    {
        request()->session()->forget(WebAuthnController::SETUP_INTENT_SESSION_KEY);
        Auth::logout();
        return redirect('');
    }
}
