<?php

use App\Exports\DataAbsenKaprog;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\AbsensiGuruController;
use App\Http\Controllers\DataAbsensiController;
use App\Http\Controllers\Hubin\JurnalController;
use App\Http\Controllers\IndikatorPenilaianController;
use App\Http\Controllers\JournalApprovalController;
use App\Http\Controllers\JournalController;
use App\Http\Controllers\JurnalSiswaController;
use App\Http\Controllers\KonfirAbsenSiswaController;
use App\Http\Controllers\AbsensiSiswaController;
use App\Http\Controllers\LaporanIduka;
use App\Http\Controllers\LaporanSiswaController;
use App\Http\Controllers\PembimbingDataController;
use App\Http\Controllers\PendampingController;
use App\Http\Controllers\PengajuanIzinSiswaController;
use App\Http\Controllers\ProgresSiswaController;
use App\Http\Controllers\RekapAbsensiController;
use App\Http\Controllers\SuratPengantarPklController;
use App\Http\Controllers\TujuanPembelajaranController;
use App\Http\Controllers\PenilaianController;
use App\Http\Controllers\UsersController;
use App\Models\Cp;
use App\Models\Guru;
use App\Http\Controllers\SertifikatController;
use App\Models\Iduka;
use App\Models\IdukaHoliday;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PdfController;
use App\Http\Controllers\DataController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\OrtuController;
use App\Http\Controllers\CpAtpController;
use App\Http\Controllers\DaftarCetakController;
use App\Http\Controllers\DaftarIdukaController;
use App\Http\Controllers\HubinController;
use App\Http\Controllers\IdukaController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\KonkeController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\KaprogController;
use App\Http\Controllers\ProkerController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RateHubRatingController;
use App\Http\Controllers\AdminPasswordResetLinkController;
use App\Http\Controllers\AlumniPrivacyCleanupController;
use App\Http\Controllers\AnnouncementDisplayController;
use App\Http\Controllers\AnnouncementManagementController;
use App\Http\Controllers\LegalDocumentManagementController;
use App\Http\Controllers\LegalDocumentPublicController;
use App\Http\Controllers\StudentRecap2026Controller;
use App\Http\Controllers\AdminRecap2026AiController;
use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\HubinStudentRegistrationLinkController;
use App\Http\Controllers\PublicStudentRegistrationController;
use App\Http\Controllers\TwoFactorChallengeController;
use App\Http\Controllers\TwoFactorSettingsController;
use App\Http\Controllers\WebAuthnController;
use App\Http\Controllers\AdminSessionController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\HakAksesController;
use App\Http\Controllers\HelpCsPanelController;
use App\Http\Controllers\HelpCsTicketController;
use App\Http\Controllers\HelpFaqController;
use App\Http\Controllers\HelpHubinAgentController;
use App\Http\Controllers\HelpNotificationController;
use App\Http\Controllers\HelpPublicCenterController;
use App\Http\Controllers\HelpStudentPanelController;
use App\Http\Controllers\HelpTicketController;
use App\Http\Middleware\EnsureHelpCsAgent;
use App\Http\Controllers\IdukaAtpController;
use App\Http\Controllers\PembimbingController;
use App\Http\Controllers\PersuratanController;
use App\Http\Controllers\DataPribadiController;
use App\Http\Controllers\KaprogIdukaController;
use App\Http\Controllers\UsulanIdukaController;
use App\Http\Controllers\PengajuanPklController;
use App\Http\Controllers\PindahPklController;
use App\Http\Controllers\PusatbantuanController;
use App\Http\Controllers\SuratPengantarController;
use App\Http\Controllers\TenagaKependidikanController;
use App\Http\Controllers\DataPribadiPersuratanController;
use App\Http\Controllers\KepsekController;
use App\Http\Controllers\Pembimbingsiswacontroller;
use App\Http\Controllers\PercetakanAtpController;
use App\Http\Controllers\MonitoringController;
use App\Http\Controllers\NilaiAkhirController;
use Maatwebsite\Excel\Facades\Excel;

Route::get('/PKL SMKN 1 Kawali', function () {
    if (Auth::check()) {
        return redirect()->route(Auth::user()->role . '.dashboard');
    }

    $landingCounts = \App\Models\User::where('status', 'aktif')
        ->whereIn('role', ['siswa', 'iduka'])
        ->selectRaw('role, COUNT(*) as total')
        ->groupBy('role')
        ->pluck('total', 'role');

    $pklMapData = app(\App\Services\LandingPklMapService::class)->getActiveDistribution();
    $galleryItems = app(\App\Services\GalleryPklService::class)->getLandingFeed();

    // Periksa tanggal aktivasi animasi Tahun Baru berdasarkan waktu WIB saat halaman dibuka
    $newYearTimezone = (string) config('new_year.timezone', 'Asia/Jakarta');
    $newYearStartRaw = trim((string) config('new_year.start_at_wib', '2027-01-01 00:00:00'));
    $showNewYear2027 = false;
    try {
        if ($newYearStartRaw !== '') {
            $newYearStartAt = Carbon::parse($newYearStartRaw, $newYearTimezone);
            $showNewYear2027 = Carbon::now($newYearTimezone)->greaterThanOrEqualTo($newYearStartAt);
        }
    } catch (\Throwable $e) {
        $showNewYear2027 = false;
    }

    return view('landing.landing', [
        'totalSiswaAktif' => (int) $landingCounts->get('siswa', 0),
        'totalMitraAktif' => (int) $landingCounts->get('iduka', 0),
        'pklMapLocations' => $pklMapData['locations'],
        'pklMapTotalLokasi' => $pklMapData['total_lokasi'],
        'pklMapTotalSiswa' => $pklMapData['total_siswa_terpetakan'],
        'galleryItems' => $galleryItems,
        'showNewYear2027' => $showNewYear2027,
    ]);
});

Route::get('/', function () {
    if (Auth::check()) {
        $authUser = Auth::user();
        if (
            strtolower(trim((string) ($authUser->role ?? ''))) === 'siswa'
            && strtolower(trim((string) ($authUser->status ?? ''))) === 'alumni'
        ) {
            return redirect()->route('alumni.page');
        }

        return redirect()->route($authUser->role . '.dashboard');
    }
    return redirect('/PKL SMKN 1 Kawali');
});

// Halaman khusus siswa berstatus alumni (tanpa dashboard, sidebar, navbar, maupun fitur siswa)
Route::middleware(['auth'])->get('/alumni', [HakAksesController::class, 'alumni'])->name('alumni.page');

Route::get('/login', [HakAksesController::class, 'index'])->name('login');
Route::post('/login', [HakAksesController::class, 'login']);

// WebAuthn / Passkey Biometrik (aktivasi & login publik terverifikasi kriptografi)
Route::get('/biometrik/aktifkan', [WebAuthnController::class, 'startActivationIntent'])
    ->middleware('throttle:30,1,webauthn_intent')
    ->name('webauthn.activate.intent');
Route::prefix('login/biometrik')
    ->name('webauthn.login.')
    ->group(function () {
        Route::post('/opsi', [WebAuthnController::class, 'authenticationOptions'])
            ->middleware('throttle:20,1,webauthn_auth_opts')
            ->name('options');
        Route::post('/verifikasi', [WebAuthnController::class, 'authenticate'])
            ->middleware('throttle:12,1,webauthn_auth_verify')
            ->name('verify');
    });

// Tantangan verifikasi Two-Factor Authentication (sebelum sesi login penuh dibuat)
Route::prefix('verifikasi-2fa')
    ->name('two-factor.challenge.')
    ->group(function () {
        Route::get('/', [TwoFactorChallengeController::class, 'show'])
            ->middleware('throttle:60,1,tfa_view')
            ->name('show');
        Route::post('/', [TwoFactorChallengeController::class, 'verify'])
            ->middleware('throttle:10,1,tfa_verify')
            ->name('verify');
        Route::post('/batal', [TwoFactorChallengeController::class, 'cancel'])
            ->name('cancel');
    });

// Reset password via link sekali pakai yang dibuat oleh Administrator (tanpa wajib login)
Route::get('/reset-password/link/{token}', [AdminPasswordResetLinkController::class, 'show'])
    ->middleware('throttle:30,1,adm_pwd_reset_view')
    ->name('password.admin-reset.show');
Route::post('/reset-password/link', [AdminPasswordResetLinkController::class, 'update'])
    ->middleware('throttle:15,1,adm_pwd_reset_submit')
    ->name('password.admin-reset.update');

// Halaman publik dokumen legal (tanpa wajib login)
Route::get('/ketentuan-layanan', [LegalDocumentPublicController::class, 'terms'])
    ->name('legal.terms');
Route::get('/kebijakan-privasi', [LegalDocumentPublicController::class, 'privacy'])
    ->name('legal.privacy');

// Halaman publik Sejarah Tata Riksa K-One (tanpa wajib login; TIDAK membuat route /sejarah)
Route::get('/5374R4H/sejarah', [\App\Http\Controllers\SejarahPublicController::class, 'show'])
    ->name('sejarah.public');
Route::get('/5374R4H/sejarah/media/{filename}', [\App\Http\Controllers\SejarahPublicController::class, 'media'])
    ->where('filename', '[A-Za-z0-9][A-Za-z0-9_\-]{0,120}\.(jpg|jpeg|png|webp)')
    ->name('sejarah.media');
Route::get('/sitemap.xml', [\App\Http\Controllers\SejarahPublicController::class, 'sitemap'])
    ->name('sitemap.xml');

// Gallery PKL publik: titik masuk tombol kirim & penyaji media aman
Route::prefix('galeri-pkl')->name('gallery.')->group(function () {
    Route::get('/kirim', [\App\Http\Controllers\GalleryPublicController::class, 'submitEntry'])
        ->name('submit.entry');
    Route::get('/media/album/{album}/cover', [\App\Http\Controllers\GalleryPublicController::class, 'albumCover'])
        ->whereNumber('album')
        ->name('media.album-cover');
    Route::get('/media/album-foto/{photo}', [\App\Http\Controllers\GalleryPublicController::class, 'albumPhoto'])
        ->whereNumber('photo')
        ->name('media.album-photo');
    Route::get('/media/kiriman/{submission}', [\App\Http\Controllers\GalleryPublicController::class, 'submissionPhoto'])
        ->whereNumber('submission')
        ->name('media.submission');
});

// Pendaftaran akun siswa mandiri melalui Link Pendaftaran Hubin (tanpa wajib login)
Route::prefix('daftar-siswa')
    ->name('student-registration.')
    ->group(function () {
        Route::get('/{slug}', [PublicStudentRegistrationController::class, 'show'])
            ->where('slug', '[A-Za-z0-9]+')
            ->middleware('throttle:60,1,sreg_view')
            ->name('show');
        Route::post('/{slug}', [PublicStudentRegistrationController::class, 'store'])
            ->where('slug', '[A-Za-z0-9]+')
            ->middleware('throttle:10,1,sreg_submit')
            ->name('store');
        Route::get('/{slug}/berhasil', [PublicStudentRegistrationController::class, 'success'])
            ->where('slug', '[A-Za-z0-9]+')
            ->middleware('throttle:30,1,sreg_view')
            ->name('success');
    });

// Lupa password via OTP email 6 digit (tanpa wajib login, mendukung seluruh role WebPKL)
Route::prefix('lupa-password')
    ->name('password.forgot.')
    ->group(function () {
        Route::get('/', [ForgotPasswordController::class, 'showNipForm'])
            ->middleware('throttle:60,1,fpw_nip_view')
            ->name('form');
        Route::post('/', [ForgotPasswordController::class, 'sendOtp'])
            ->middleware('throttle:10,1,fpw_nip_send')
            ->name('send');
        Route::get('/verifikasi', [ForgotPasswordController::class, 'showOtpForm'])
            ->middleware('throttle:60,1,fpw_otp_view')
            ->name('verify.form');
        Route::post('/verifikasi', [ForgotPasswordController::class, 'verifyOtp'])
            ->middleware('throttle:15,1,fpw_otp_verify')
            ->name('verify.submit');
        Route::post('/kirim-ulang', [ForgotPasswordController::class, 'resendOtp'])
            ->middleware('throttle:6,1,fpw_otp_resend')
            ->name('resend');
        Route::get('/reset', [ForgotPasswordController::class, 'showResetForm'])
            ->middleware('throttle:60,1,fpw_reset_view')
            ->name('reset.form');
        Route::post('/reset', [ForgotPasswordController::class, 'resetPassword'])
            ->middleware('throttle:15,1,fpw_reset_submit')
            ->name('reset.update');
    });

// Pusat Bantuan publik (Landing Page & Login, tanpa wajib login; pengirim tercatat Anonim)
Route::prefix('bantuan')
    ->name('public.help-center.')
    ->group(function () {
        Route::get('/', [HelpPublicCenterController::class, 'index'])
            ->middleware('throttle:60,1,help_public_page')
            ->name('index');
        Route::get('/tiket/{id}', [HelpPublicCenterController::class, 'showTicketPage'])
            ->middleware('throttle:60,1,help_public_page')
            ->whereNumber('id')
            ->name('tickets.detail');

        Route::get('/faqs', [HelpPublicCenterController::class, 'faqsIndex'])
            ->middleware('throttle:60,1,help_public_faqs')
            ->name('faqs.index');
        Route::get('/faqs/{id}', [HelpPublicCenterController::class, 'faqsShow'])
            ->middleware('throttle:60,1,help_public_faqs')
            ->whereNumber('id')
            ->name('faqs.show');

        Route::get('/tickets', [HelpPublicCenterController::class, 'ticketsIndex'])
            ->middleware('throttle:120,1,help_public_tickets_read')
            ->name('tickets.index');
        Route::post('/tickets', [HelpPublicCenterController::class, 'ticketsStore'])
            ->middleware('throttle:15,1,help_public_tickets_create')
            ->name('tickets.store');
        Route::get('/tickets/{id}', [HelpPublicCenterController::class, 'ticketsShow'])
            ->middleware('throttle:120,1,help_public_tickets_read')
            ->whereNumber('id')
            ->name('tickets.show');
        Route::post('/tickets/{id}/messages', [HelpPublicCenterController::class, 'ticketsStoreMessage'])
            ->middleware('throttle:30,1,help_public_messages_create')
            ->whereNumber('id')
            ->name('tickets.messages.store');
        Route::delete('/tickets/{id}/messages/{messageId}', [HelpPublicCenterController::class, 'ticketsDestroyMessage'])
            ->middleware('throttle:30,1,help_public_messages_delete')
            ->whereNumber('id')
            ->whereNumber('messageId')
            ->name('tickets.messages.destroy');
        Route::get('/messages/{messageId}/media', [HelpPublicCenterController::class, 'showMedia'])
            ->middleware('throttle:120,1,help_public_media_read')
            ->whereNumber('messageId')
            ->name('messages.media');
        Route::post('/session/clear', [HelpPublicCenterController::class, 'clearSession'])
            ->middleware('throttle:30,1,help_public_clear')
            ->name('session.clear');
    });

Route::get('/home', function () {
    return redirect('/logout');
});


// Siswa biodata
Route::middleware(['auth', 'hakakses:siswa'])->group(function () {
    Route::get('/dashboard/siswa', [HakAksesController::class, 'siswa'])->name('siswa.dashboard');


    Route::get('/test-absensi-sunday', function () {
        // Simpan tanggal asli
        $originalToday = Carbon::today();

        // Override tanggal menjadi hari Minggu
        Carbon::setTestNow(Carbon::parse('2025-11-02'));

        // Panggil controller absensi
        $controller = app(\App\Http\Controllers\AbsensiController::class);
        $response = $controller->index();

        // Kembalikan tanggal asli
        Carbon::setTestNow();

        return $response;
    });

    //DATA PRIBADI SISWA
    Route::get('/siswa/data-pribadi', [DataPribadiController::class, 'create'])->name('siswa.data_pribadi.create');
    Route::post('/siswa/data-pribadi', [DataPribadiController::class, 'store'])->name('siswa.data_pribadi.store');

    //USULAN
    Route::get('/form-usulan', [DataController::class, 'dataUsulan'])->name('usulan.index');
    Route::get('/usulan', [UsulanIdukaController::class, 'index'])->name('usulan.index');
    Route::post('/usulan', [UsulanIdukaController::class, 'store'])->name('usulan.store');
    Route::get('/usulan/cetak/{id}', [UsulanIdukaController::class, 'cetakSurat'])->name('usulan.cetakSurat');
    Route::get('/surat-usulan/detail', [DataController::class, 'detailUsulan'])->name('detail.usulan');
    Route::get('/surat-usulan', [DataController::class, 'suratUsulanPDF'])->name('surat.usulan');
    Route::get('/surat-usulan/PDF', [PdfController::class, 'usulanPdf'])->name('usulan.pdf');
    Route::get('/siswa-usulan/PDF', [PdfController::class, 'siswaUsulanPdf'])->name('siswa.usulan.pdf');
    Route::get('/surat-pengajuan/detail', [DataController::class, 'detailPengajuan'])->name('detail.pengajuan');

    //PINDAHTEMPAT
    Route::get('/pindah-pkl/create', [PindahPklController::class, 'create'])->name('pindah-pkl.create');
    Route::post('/pindah-pkl/store', [PindahPklController::class, 'store'])->name('pindah-pkl.store');
    Route::post('/pindah-pkl/ajukan', [PindahPklController::class, 'ajukan'])->name('pindah-pkl.ajukan');


    // riwayat pengajuan pindah tempat PKL siswa
    Route::get('/siswa/pindah-pkl/riwayat', [App\Http\Controllers\PindahPklController::class, 'riwayatPindah']);

    //MENAMPILKAN DATA IDUKA
    Route::get('/data-iduka/usulan', [UsulanIdukaController::class, 'dataIdukaUsulan'])->name('iduka.usulan');
    //MEMBUAT AJUAN USULAN
    Route::get('/iduka/{id}', [UsulanIdukaController::class, 'detailIdukaUsulan'])->name('detail.datausulan');

    //-------
    Route::post('/usulan-iduka/{iduka}', [UsulanIdukaController::class, 'storeAjukanPkl'])->name('usulan.iduka.storeAjukanPkl');

    Route::post('/usulan-iduka/approve/{id}', [UsulanIdukaController::class, 'approvePengajuanPkl'])->name('usulan.iduka.approve');
    Route::post('/usulan-iduka/reject/{id}', [UsulanIdukaController::class, 'rejectPengajuanPkl'])->name('usulan.iduka.reject');
    Route::get('/api/check-data-pribadi', function () {
        $user = Auth::user();
        $dataPribadi = \App\Models\DataPribadi::where('user_id', $user->id)->first();

        return response()->json([
            'complete' => !is_null($dataPribadi)
        ]);
    });

    //absensi


    Route::prefix('absensi')->name('absensi.')->group(function () {
        Route::get('/', [AbsensiController::class, 'index'])->name('index');
        Route::post('/izin', [AbsensiController::class, 'izin'])->name('izin');
        Route::post('/dinas-luar', [AbsensiController::class, 'dinasLuar'])->name('dinas-luar');
        Route::delete('/batal-izin', [AbsensiController::class, 'batalIzin'])->name('batal-izin');
        Route::post('/masuk', [AbsensiController::class, 'masuk'])->name('masuk');
        Route::post('/pulang', [AbsensiController::class, 'pulang'])->name('pulang.siswa');
        Route::get('/status', [AbsensiController::class, 'getStatus'])->name('status');
        Route::get('/riwayat', [AbsensiController::class, 'riwayat'])->name('riwayat');
        Route::get('/riwayat/data', [AbsensiController::class, 'getRiwayatData'])->name('riwayat.data');
        Route::get('/detail/{id}', [AbsensiController::class, 'detailRiwayat'])->name('detail.riwayat');
        Route::get('/cek-izin', [AbsensiController::class, 'cekStatusIzin'])->name('cek-izin');
        Route::get('/cek-dinas', [AbsensiController::class, 'cekStatusDinas'])->name('cek-dinas');
        Route::get('/get-status', [AbsensiController::class, 'getStatus'])->name('get-status');
    });
    //jurnal
    Route::get('/jurnal', [JournalController::class, 'index'])->name('jurnal.index');
    Route::post('/jurnal', [JournalController::class, 'store'])->name('jurnal.store');
    Route::get('/jurnal/{id}/show', [JournalController::class, 'show'])->name('jurnal.show');
    Route::get('/jurnal/{jurnal}/edit', [JournalController::class, 'edit'])->name('jurnal.edit');
    Route::put('/jurnal/{jurnal}', [JournalController::class, 'update'])->name('jurnal.update');
    Route::delete('/jurnal/{jurnal}', [JournalController::class, 'destroy'])->name('jurnal.destroy');
    Route::get('/jurnal/riwayat', [JournalController::class, 'riwayat'])->name('jurnal.riwayat');

    // Halaman UI Help Center untuk siswa (terpisah dari /pusat-bantuan Surat Pengantar)
    Route::get('/help-center', [HelpStudentPanelController::class, 'index'])
        ->middleware('throttle:60,1,help_student_page')
        ->name('help-center.index');
    Route::get('/help-center/tickets/{id}', [HelpStudentPanelController::class, 'showTicket'])
        ->middleware('throttle:60,1,help_student_page')
        ->whereNumber('id')
        ->name('help-center.tickets.detail');

    // WEBPKL Recap 2026 (khusus role siswa aktif — hanya menampilkan data milik sendiri)
    Route::get('/recap-2026', [StudentRecap2026Controller::class, 'show'])
        ->middleware('throttle:60,1,recap_2026')
        ->name('siswa.recap-2026');
    Route::get('/recap-2026/status', [StudentRecap2026Controller::class, 'status'])
        ->middleware('throttle:60,1,recap_2026_status')
        ->name('siswa.recap-2026.status');
    Route::get('/recap-2026/foto/{journalId}', [StudentRecap2026Controller::class, 'photo'])
        ->whereNumber('journalId')
        ->middleware('throttle:120,1,recap_2026_photo')
        ->name('siswa.recap-2026.photo');

    // Pengajuan & status Gallery PKL milik siswa aktif sendiri
    Route::prefix('siswa/gallery-pkl')->name('siswa.gallery.')->group(function () {
        Route::get('/', [\App\Http\Controllers\StudentGalleryController::class, 'index'])
            ->name('index');
        Route::post('/', [\App\Http\Controllers\StudentGalleryController::class, 'store'])
            ->middleware('throttle:15,1,siswa_gallery_write')
            ->name('store');
        Route::get('/{submission}/edit', [\App\Http\Controllers\StudentGalleryController::class, 'edit'])
            ->whereNumber('submission')
            ->name('edit');
        Route::put('/{submission}', [\App\Http\Controllers\StudentGalleryController::class, 'update'])
            ->whereNumber('submission')
            ->middleware('throttle:20,1,siswa_gallery_write')
            ->name('update');
        Route::delete('/{submission}', [\App\Http\Controllers\StudentGalleryController::class, 'destroy'])
            ->whereNumber('submission')
            ->middleware('throttle:20,1,siswa_gallery_write')
            ->name('destroy');
    });
});

// Proxy pengiriman rating widget RateHub (session siswa WebPKL -> server-to-server RateHub)
Route::post('/api/ratehub/rating', [RateHubRatingController::class, 'store'])
    ->middleware(['auth', 'throttle:30,1'])
    ->name('ratehub.rating.store');

// Help Center FAQ, Tiket, dan Pesan untuk siswa (session WebPKL + role siswa)
Route::prefix('siswa/help-center')
    ->name('siswa.help-center.')
    ->middleware(['auth', 'hakakses:siswa'])
    ->group(function () {
        Route::get('/faqs', [HelpFaqController::class, 'index'])
            ->middleware('throttle:60,1,help_faqs')
            ->name('faqs.index');
        Route::get('/faqs/{id}', [HelpFaqController::class, 'show'])
            ->middleware('throttle:60,1,help_faqs')
            ->whereNumber('id')
            ->name('faqs.show');

        Route::get('/tickets', [HelpTicketController::class, 'index'])
            ->middleware('throttle:120,1,help_tickets_read')
            ->name('tickets.index');
        Route::post('/tickets', [HelpTicketController::class, 'store'])
            ->middleware('throttle:15,1,help_tickets_create')
            ->name('tickets.store');
        Route::get('/tickets/{id}', [HelpTicketController::class, 'show'])
            ->middleware('throttle:120,1,help_tickets_read')
            ->whereNumber('id')
            ->name('tickets.show');
        Route::post('/tickets/{id}/messages', [HelpTicketController::class, 'storeMessage'])
            ->middleware('throttle:30,1,help_messages_create')
            ->whereNumber('id')
            ->name('tickets.messages.store');
        Route::delete('/tickets/{id}/messages/{messageId}', [HelpTicketController::class, 'destroyMessage'])
            ->middleware('throttle:30,1,help_messages_delete')
            ->whereNumber('id')
            ->whereNumber('messageId')
            ->name('tickets.messages.destroy');
        Route::get('/messages/{messageId}/media', [HelpTicketController::class, 'showMedia'])
            ->middleware('throttle:120,1,help_media_read')
            ->whereNumber('messageId')
            ->name('messages.media');
    });

// Help Center Panel, Pengaturan Pribadi, Chat & Manajemen Tiket untuk seluruh agen CS aktif (termasuk non-Hubin)
Route::prefix('cs/help-center')
    ->name('cs.help-center.')
    ->middleware(['auth', EnsureHelpCsAgent::class])
    ->group(function () {
        Route::get('/', [HelpCsPanelController::class, 'agentPanel'])
            ->middleware('throttle:60,1,help_cs_panel_view')
            ->name('panel');
        Route::patch('/availability', [HelpCsPanelController::class, 'updateAvailability'])
            ->middleware('throttle:30,1,help_cs_agent_availability')
            ->name('availability.update');
        Route::get('/telegram/status', [HelpCsPanelController::class, 'telegramStatus'])
            ->middleware('throttle:30,1,help_cs_tg_status')
            ->name('telegram.status');
        Route::post('/telegram/verification-code', [HelpCsPanelController::class, 'generateVerificationCode'])
            ->middleware('throttle:10,1,help_cs_tg_verify')
            ->name('telegram.verification-code');
        Route::delete('/telegram/connection', [HelpCsPanelController::class, 'disconnectTelegram'])
            ->middleware('throttle:15,1,help_cs_tg_disconnect')
            ->name('telegram.disconnect');

        Route::get('/tickets', [HelpCsTicketController::class, 'index'])
            ->middleware('throttle:120,1,help_cs_tickets_read')
            ->name('tickets.index');
        Route::get('/tickets/{id}', [HelpCsTicketController::class, 'show'])
            ->middleware('throttle:120,1,help_cs_tickets_read')
            ->whereNumber('id')
            ->name('tickets.show');
        Route::post('/tickets/{id}/messages', [HelpCsTicketController::class, 'storeMessage'])
            ->middleware('throttle:40,1,help_cs_messages_create')
            ->whereNumber('id')
            ->name('tickets.messages.store');
        Route::patch('/tickets/{id}/messages/{messageId}', [HelpCsTicketController::class, 'updateMessage'])
            ->middleware('throttle:40,1,help_cs_messages_update')
            ->whereNumber('id')
            ->whereNumber('messageId')
            ->name('tickets.messages.update');
        Route::delete('/tickets/{id}/messages/{messageId}', [HelpCsTicketController::class, 'destroyMessage'])
            ->middleware('throttle:30,1,help_cs_messages_delete')
            ->whereNumber('id')
            ->whereNumber('messageId')
            ->name('tickets.messages.destroy');
        Route::get('/messages/{messageId}/media', [HelpCsTicketController::class, 'showMedia'])
            ->middleware('throttle:120,1,help_cs_media_read')
            ->whereNumber('messageId')
            ->name('messages.media');
        Route::patch('/tickets/{id}/status', [HelpCsTicketController::class, 'updateStatus'])
            ->middleware('throttle:30,1,help_cs_tickets_status')
            ->whereNumber('id')
            ->name('tickets.status.update');
        Route::post('/tickets/{id}/reopen', [HelpCsTicketController::class, 'reopen'])
            ->middleware('throttle:20,1,help_cs_tickets_reopen')
            ->whereNumber('id')
            ->name('tickets.reopen');
    });



// Endpoint sinkronisasi & read-tracking notifikasi Help Center lintas role (siswa, CS, Hubin)
Route::prefix('help-center/notifications')
    ->name('help-center.notifications.')
    ->middleware(['auth'])
    ->group(function () {
        Route::get('/poll', [HelpNotificationController::class, 'poll'])
            ->middleware('throttle:120,1,help_notifications_poll')
            ->name('poll');
        Route::get('/{id}/open', [HelpNotificationController::class, 'open'])
            ->middleware('throttle:60,1,help_notifications_open')
            ->name('open');
        Route::post('/{id}/read', [HelpNotificationController::class, 'markRead'])
            ->middleware('throttle:60,1,help_notifications_read')
            ->name('read');
        Route::post('/read-all', [HelpNotificationController::class, 'markAllRead'])
            ->middleware('throttle:30,1,help_notifications_read_all')
            ->name('read-all');
    });

Route::middleware(['auth', 'hakakses:hubin'])->group(function () {
    Route::get('/dashboard/hubin', [HakAksesController::class, 'hubin'])->name('hubin.dashboard');


    Route::put('/siswa/{id}/update-siswa', [SiswaController::class, 'updateSiswa'])->name('siswa.updateSiswa');


    //PENGAJUAN
    Route::get('/review-pengajuan', [HubinController::class, 'index'])->name('review.pengajuan');
    Route::get('/detail-pengajuan', [HubinController::class, 'show'])->name('detail.pengajuan');
    Route::get('/history/diterima', [HubinController::class, 'diterima'])->name('history.diterima');
    Route::get('/history/ditolak', [HubinController::class, 'ditolak'])->name('history.ditolak');

    //KELAS
    Route::get('/data-kelas', [DataController::class, 'kelas'])->name('kelas.index');
    Route::get('/kelas', [KelasController::class, 'index'])->name('kelas.index');
    Route::post('/kelas', [KelasController::class, 'store'])->name('kelas.store');
    Route::put('/kelas/{kelas}', [KelasController::class, 'update'])->name('kelas.update');
    Route::delete('/kelas/{kelas}', [KelasController::class, 'destroy'])->name('kelas.destroy');
    Route::get('/siswa/{id}/kelas', [KelasController::class, 'showSiswa'])->name('siswa.kelas');

    Route::get('/siswa/{id}/detail', [SiswaController::class, 'show'])->name('siswa.detail');

    Route::get('/pusat-bantuan', [SuratPengantarController::class, 'index'])->name('pusatbantuan.index');
    Route::post('/pusat-bantuan/store', [SuratPengantarController::class, 'store'])->name('surat.store');
    Route::post('/pusat-bantuan/update/{id}', [SuratPengantarController::class, 'update'])->name('surat.update');

    // Panel CS Help Center khusus role hubin (terpisah dari /pusat-bantuan Surat Pengantar)
    Route::prefix('hubin/help-center')
        ->name('hubin.help-center.')
        ->group(function () {
            Route::get('/', [HelpCsPanelController::class, 'index'])
                ->middleware('throttle:60,1,help_cs_panel_view')
                ->name('index');
            Route::post('/agent/activate', [HelpCsPanelController::class, 'activateAgent'])
                ->middleware('throttle:10,1,help_cs_agent_activate')
                ->name('agent.activate');
            Route::patch('/agent/availability', [HelpCsPanelController::class, 'updateAvailability'])
                ->middleware([EnsureHelpCsAgent::class, 'throttle:30,1,help_cs_agent_availability'])
                ->name('agent.availability');
            Route::get('/telegram/status', [HelpCsPanelController::class, 'telegramStatus'])
                ->middleware([EnsureHelpCsAgent::class, 'throttle:30,1,help_cs_tg_status'])
                ->name('telegram.status');
            Route::post('/telegram/verification-code', [HelpCsPanelController::class, 'generateVerificationCode'])
                ->middleware([EnsureHelpCsAgent::class, 'throttle:10,1,help_cs_tg_verify'])
                ->name('telegram.verification-code');

            // Manajemen Agen CS & Pemantauan Tiket Lintas Agen (khusus role hubin)
            Route::get('/agents', [HelpHubinAgentController::class, 'index'])
                ->middleware('throttle:60,1,help_hubin_agents_read')
                ->name('agents.index');
            Route::get('/agents/candidates', [HelpHubinAgentController::class, 'candidates'])
                ->middleware('throttle:60,1,help_hubin_agents_read')
                ->name('agents.candidates');
            Route::post('/agents', [HelpHubinAgentController::class, 'store'])
                ->middleware('throttle:20,1,help_hubin_agents_write')
                ->name('agents.store');
            Route::patch('/agents/{id}', [HelpHubinAgentController::class, 'update'])
                ->middleware('throttle:30,1,help_hubin_agents_write')
                ->whereNumber('id')
                ->name('agents.update');
            Route::delete('/agents/{id}/telegram', [HelpHubinAgentController::class, 'disconnectTelegram'])
                ->middleware('throttle:20,1,help_hubin_agents_write')
                ->whereNumber('id')
                ->name('agents.telegram.disconnect');
            Route::get('/tickets', [HelpHubinAgentController::class, 'ticketsIndex'])
                ->middleware('throttle:120,1,help_hubin_tickets_read')
                ->name('tickets.index');
            Route::get('/tickets/{id}', [HelpHubinAgentController::class, 'ticketsShow'])
                ->middleware('throttle:120,1,help_hubin_tickets_read')
                ->whereNumber('id')
                ->name('tickets.show');
            Route::get('/messages/{messageId}/media', [HelpHubinAgentController::class, 'showMedia'])
                ->middleware('throttle:120,1,help_hubin_media_read')
                ->whereNumber('messageId')
                ->name('messages.media');
        });

    // Pusat Pengumuman (khusus role hubin)
    Route::prefix('hubin/pengumuman')
        ->name('hubin.announcements.')
        ->group(function () {
            Route::get('/', [AnnouncementManagementController::class, 'index'])
                ->name('index');
            Route::get('/tambah', [AnnouncementManagementController::class, 'create'])
                ->name('create');
            Route::post('/', [AnnouncementManagementController::class, 'store'])
                ->middleware('throttle:30,1,ann_write')
                ->name('store');
            Route::get('/{announcement}/edit', [AnnouncementManagementController::class, 'edit'])
                ->whereNumber('announcement')
                ->name('edit');
            Route::put('/{announcement}', [AnnouncementManagementController::class, 'update'])
                ->whereNumber('announcement')
                ->middleware('throttle:30,1,ann_write')
                ->name('update');
            Route::patch('/{announcement}/toggle', [AnnouncementManagementController::class, 'toggle'])
                ->whereNumber('announcement')
                ->middleware('throttle:30,1,ann_write')
                ->name('toggle');
            Route::delete('/{announcement}', [AnnouncementManagementController::class, 'destroy'])
                ->whereNumber('announcement')
                ->middleware('throttle:30,1,ann_write')
                ->name('destroy');
        });

    // Penghapusan Data Pribadi Alumni (khusus role hubin)
    Route::prefix('hubin/penghapusan-data-alumni')
        ->name('hubin.alumni-privacy.')
        ->group(function () {
            Route::get('/', [AlumniPrivacyCleanupController::class, 'index'])
                ->name('index');
            Route::post('/hapus-massal', [AlumniPrivacyCleanupController::class, 'startBulk'])
                ->middleware('throttle:10,1,alumni_privacy_write')
                ->name('start-bulk');
            Route::post('/{userId}/hapus', [AlumniPrivacyCleanupController::class, 'startSingle'])
                ->whereNumber('userId')
                ->middleware('throttle:30,1,alumni_privacy_write')
                ->name('start-single');
            Route::get('/batch/{batchId}', [AlumniPrivacyCleanupController::class, 'batchStatus'])
                ->whereNumber('batchId')
                ->name('batch-status');
            Route::post('/batch/{batchId}/proses-chunk', [AlumniPrivacyCleanupController::class, 'processNextChunk'])
                ->whereNumber('batchId')
                ->middleware('throttle:600,1,alumni_privacy_chunk')
                ->name('process-chunk');
            Route::post('/batch/{batchId}/lanjutkan-gagal', [AlumniPrivacyCleanupController::class, 'retryFailed'])
                ->whereNumber('batchId')
                ->middleware('throttle:10,1,alumni_privacy_write')
                ->name('retry-failed');
        });

    // Pengelolaan Dokumen Legal (khusus role hubin)
    Route::prefix('hubin/dokumen-legal')
        ->name('hubin.legal-documents.')
        ->group(function () {
            Route::get('/', [LegalDocumentManagementController::class, 'index'])
                ->name('index');
            Route::get('/{slug}/edit', [LegalDocumentManagementController::class, 'edit'])
                ->whereIn('slug', ['ketentuan-layanan', 'kebijakan-privasi'])
                ->name('edit');
            Route::post('/{slug}/preview', [LegalDocumentManagementController::class, 'preview'])
                ->whereIn('slug', ['ketentuan-layanan', 'kebijakan-privasi'])
                ->middleware('throttle:60,1,legal_doc_preview')
                ->name('preview');
            Route::put('/{slug}', [LegalDocumentManagementController::class, 'update'])
                ->whereIn('slug', ['ketentuan-layanan', 'kebijakan-privasi'])
                ->middleware('throttle:20,1,legal_doc_write')
                ->name('update');
        });


    Route::get('/daftar/data-iduka', [DaftarIdukaController::class, 'index'])->name('hubin.iduka.daftar');
    Route::put('/hubin/iduka/{id}', [DaftarIdukaController::class, 'update'])->name('hubin.iduka.update');
    Route::post('/hubin/iduka/store-cabang', [DaftarIdukaController::class, 'storeCabang'])->name('hubin.iduka.store-cabang');
    Route::get('/hubin/daftarcetak', [DaftarCetakController::class, 'index'])->name('hubin.daftarcetak');
    Route::get('/hubin/daftarcetak/download', [DaftarCetakController::class, 'downloadExcel'])->name('hubin.daftarcetak.download');

    Route::get('/progres/siswa', [ProgresSiswaController::class, 'index'])->name('progres.siswa.index');

    //user siswa
    Route::get('/user-siswa', [UsersController::class, 'index'])->name('user.siswa');
    Route::post('/siswa-store', [UsersController::class, 'store'])->name('user.siswa.store');

    // Link Pendaftaran Siswa (khusus role hubin)
    Route::prefix('user-siswa/link-pendaftaran')
        ->name('hubin.student-registration.')
        ->group(function () {
            Route::get('/', [HubinStudentRegistrationLinkController::class, 'index'])
                ->name('index');
            Route::post('/', [HubinStudentRegistrationLinkController::class, 'store'])
                ->middleware('throttle:20,1,srl_write')
                ->name('store');
            Route::patch('/{link}/toggle', [HubinStudentRegistrationLinkController::class, 'toggle'])
                ->whereNumber('link')
                ->middleware('throttle:30,1,srl_write')
                ->name('toggle');
            Route::delete('/{link}', [HubinStudentRegistrationLinkController::class, 'destroy'])
                ->whereNumber('link')
                ->middleware('throttle:20,1,srl_write')
                ->name('destroy');
        });

    //users guru
    Route::get('/user-guru', [UsersController::class, 'guruIndex'])->name('user.guru');
    Route::post('/siswa', [UsersController::class, 'guruStore'])->name('user.guru.store');
});

// Route monitoring hanya untuk login dan role kaprog, hubin, pembimbing
Route::middleware(['auth', 'hakakses:kaprog,hubin,guru,kepsek'])->prefix('monitoring')->group(function () {
    Route::get('/', [MonitoringController::class, 'index'])->name('monitoring.index');
    Route::get('/create', [MonitoringController::class, 'create'])->name('monitoring.create');
    Route::post('/', [MonitoringController::class, 'store'])->name('monitoring.store');
    Route::get('/{monitoring}', [MonitoringController::class, 'show'])->name('monitoring.show');
    Route::get('/{monitoring}/edit', [MonitoringController::class, 'edit'])->name('monitoring.edit');
    Route::put('/{monitoring}', [MonitoringController::class, 'update'])->name('monitoring.update');
    Route::delete('/{monitoring}', [MonitoringController::class, 'destroy'])->name('monitoring.destroy');
});


Route::middleware(['auth', 'hakakses:hubin,psekolah'])->group(function () {
    //data daftar iduka
    Route::get('/daftar/iduka', [KaprogIdukaController::class, 'index'])->name('hubin.iduka.index');
    Route::get('/daftar/iduka/detail/{id}', [KaprogIdukaController::class, 'show'])->name('hubin.detail.iduka');
    Route::get('/download/detail-iduka/PDF/{id}', [PdfController::class, 'unduhDetailIdukaPDF'])->name('detailIduka.pdf');
    Route::post('/iduka/hubin/store', [KaprogIdukaController::class, 'store'])->name('hubin.iduka.store');
    Route::get('/create/data-iduka', [KaprogIdukaController::class, 'create'])->name('hubin.iduka.create');
    Route::get('/iduka/{id}/edit', [KaprogIdukaController::class, 'edit'])->name('hubin.iduka.edit');
    Route::put('/update/{id}', [KaprogIdukaController::class, 'update'])->name('hubin.iduka.update');
    Route::delete('/hapus-iduka/{id}', [KaprogIdukaController::class, 'destroy'])->name('hubin.iduka.destroy');
    Route::get('/hubin/download-atp-iduka/{id}', [KaprogIdukaController::class, 'downloadAtpIduka'])
        ->name('hubin.download.atp');
    Route::put('/setting/iduka/{id}/tanggal', [KaprogIdukaController::class, 'updateTanggal'])->name('hubin.tanggal.update');

    //siswa
    Route::get('/data-kelas', [DataController::class, 'kelas'])->name('kelas.index');
    Route::get('/kelas', [KelasController::class, 'index'])->name('kelas.index');
    Route::post('/kelas', [KelasController::class, 'store'])->name('kelas.store');
    Route::put('/kelas/{kelas}', [KelasController::class, 'update'])->name('kelas.update');
    Route::delete('/kelas/{kelas}', [KelasController::class, 'destroy'])->name('kelas.destroy');
    Route::get('/siswa/{id}/kelas', [KelasController::class, 'showSiswa'])->name('siswa.kelas');

    //guru
    Route::get('/data-guru', [GuruController::class, 'dataguru'])->name('guru.index');
    Route::get('/data-guru/detail', [GuruController::class, 'detailGuru'])->name('guru.detail');
    Route::get('/create', [GuruController::class, 'create'])->name('guru.create');
    Route::post('/store', [GuruController::class, 'store'])->name('guru.store');
    Route::get('/data-guru/{guru}/edit', [GuruController::class, 'edit'])->name('guru.edit');
    Route::put('/data-guru/{guru}/update', [GuruController::class, 'update'])->name('guru.update');
    Route::delete('/data-guru/{guru}', [GuruController::class, 'destroy'])->name('guru.destroy');

    //TK
    Route::get('/data-tenaga-kependidikan', [TenagaKependidikanController::class, 'tenagaKependidikan'])->name('tk.index');
    Route::get('/kependik/create', [TenagaKependidikanController::class, 'create'])->name('kependik.create');
    Route::post('/kependik/store', [TenagaKependidikanController::class, 'store'])->name('kependik.store');
    Route::get('/kependik/{id}/edit', [TenagaKependidikanController::class, 'edit'])->name('kependik.edit');
    Route::put('/kependik/{id}', [TenagaKependidikanController::class, 'update'])->name('kependik.update');
    Route::delete('/kependik/{id}', [TenagaKependidikanController::class, 'destroy'])->name('kependik.destroy');

    // SISWA
    Route::get('/data-siswa-detail', [SiswaController::class, 'show'])->name('detail.siswa');
    Route::post('/siswa/store', [SiswaController::class, 'store'])->name('siswa.store');
    Route::get('/data-siswa', [SiswaController::class, 'index'])->name('data.siswa');
    Route::delete('/siswa/destroy/{id}', [SiswaController::class, 'destroy'])->name('siswa.destroy');
    Route::put('/siswa/update/{id}', [SiswaController::class, 'update'])->name('siswa.update');
    Route::get('/siswa', [SiswaController::class, 'index'])->name('siswa.index');




    //export import data siswa
    Route::get('/siswa/download-template', [SiswaController::class, 'downloadTemplate'])->name('siswa.download-template');
    Route::post('/kaprog/import', [SiswaController::class, 'importExcel'])->name('siswa.import');


    //PROKER
    Route::get('/program-keahlian', [DataController::class, 'proker'])->name('proker.index');
    Route::get('/proker', [ProkerController::class, 'index'])->name('proker.index');
    Route::post('/proker', [ProkerController::class, 'store'])->name('proker.store');
    Route::put('/proker/{proker}', [ProkerController::class, 'update'])->name('proker.update');
    Route::delete('/proker/{proker}', [ProkerController::class, 'destroy'])->name('proker.destroy');

    //KONKE
    Route::get('/konsentrasi-keahlian', [DataController::class, 'konke'])->name('konke.index');
    Route::get('/konke', [KonkeController::class, 'index'])->name('konke.index');
    Route::post('/konke', [KonkeController::class, 'store'])->name('konke.store');
    Route::put('/konke/{konke}', [KonkeController::class, 'update'])->name('konke.update');
    Route::delete('/konke/{konke}', [KonkeController::class, 'destroy'])->name('konke.destroy');
});

Route::middleware(['auth', 'hakakses:persuratan'])->group(function () {

    //PENGAJUAN
    Route::get('/pengajuan', [PersuratanController::class, 'index'])->name('pengajuan');
    Route::get('/persuratan/data-pribadi', [PersuratanController::class, 'create'])->name('persuratan.data_pribadi.create');

    Route::get('/persuratan/data_pribadi', [DataPribadiPersuratanController::class, 'create'])->name('persuratan.data_pribadi.create');
    Route::post('/persuratan/data_pribadi', [DataPribadiPersuratanController::class, 'store'])->name('persuratan.data_pribadi.store');

    //SURAT PENGANTAR
    Route::get('/surat-pengantar-pdf', [PersuratanController::class, 'suratPengantar'])->name('surat.pengantar');
    Route::get('/surat-pengantar-PDF', [PdfController::class, 'suratPengantarPDF'])->name('surat.pengantarPDF');

    Route::get('/persuratan/download-kelompok/{iduka_id}', [PersuratanController::class, 'downloadKelompokPdf'])->name('download.kelompok.pdf');

    Route::get('/surat-pengantar/pdf/{id}', [SuratPengantarController::class, 'suratPengantarPDF'])->name('surat.pengantar.pdf');

    Route::get('/surat-semuapengantarpdf/{iduka_id}', [SuratPengantarController::class, 'semuasurat'])
        ->name('semua.surat.pdf');

    //persuratan
    Route::get('/pengajuan', [PersuratanController::class, 'index'])->name('pengajuan');
    Route::get('/review-pengajuan/iduka', [PersuratanController::class, 'reviewPengajuan'])->name('persuratan.review');
    Route::get('/review/persuratan/pengajuan/detail/{iduka_id}', [PersuratanController::class, 'detailUsulan'])->name('persuratan.review.detailUsulanPkl');
    Route::get('/review/pengajuan/history-dikirim', [PersuratanController::class, 'historykirim'])->name('persuratan.review.historyDikirim');

    //konfirmasi persuratan
    Route::post('/review/pengajuan/proses/{id}', [PersuratanController::class, 'prosesPengajuan'])->name('persuratan.pengajuan.proses');
    Route::post('/review/pengajuan/kirim-semua/{iduka_id}', [PersuratanController::class, 'kirimSemua'])->name('review.pengajuan.kirimSemua');

    Route::post('/surat-pengantar/cetak-pilihan', [SuratPengantarController::class, 'cetakPilihan'])->name('persuratan.suratPengantar.cetakPilihan');

    //Surat Balasan
    Route::get('/persuratan/suratBalasan', [PersuratanController::class, 'suratBalasan'])->name('persuratan.suratBalasan');
    Route::get('/persuratan/suratBalasan/{iduka_id}/detailbalasan', [PersuratanController::class, 'detailbalasan'])->name('persuratan.suratBalasan.detailbalasan');
    Route::get('/surat-balasan/download/{id}', [PersuratanController::class, 'downloadSuratBalasan'])
        ->name('persuratan.surat-balasan.download');
    Route::get('/surat-balasan/history', [PersuratanController::class, 'historyBalasan'])->name('persuratan.suratBalasan.history');

    Route::get('/data-iduka/atp', [PercetakanAtpController::class, 'index'])->name('cetak.iduka.index');
    Route::get('/iduka/atp/detail/{id}', [PercetakanAtpController::class, 'show'])->name('cetak.iduka');
    Route::get('/persuratan/download-atp-iduka/{id}', [PercetakanAtpController::class, 'downloadAtpIduka'])
        ->name('persuratan.download.atp');
    // Single download
    Route::get('/surat-balasan/download/{id}', [App\Http\Controllers\PersuratanController::class, 'downloadSuratBalasan'])
        ->name('persuratan.suratBalasan.download');

    // Multiple download
    Route::post('/surat-balasan/download-multiple', [App\Http\Controllers\PersuratanController::class, 'downloadMultipleBalasan'])
        ->name('persuratan.suratBalasan.downloadMultiple');
    Route::post('/update-status-surat', [App\Http\Controllers\PersuratanController::class, 'updateStatusSurat'])->name('persuratan.updateStatusSurat');

    Route::post('/surat-balasan/download-massal', [PersuratanController::class, 'massDownload'])->name('persuratan.suratBalasan.massDownload');

    //surat pengantar
    Route::get('/surat-pengantar', [SuratPengantarPklController::class, 'index'])->name('surat-pengantar.index');

    Route::get('/surat-pengantar/cetak/{id}', [SuratPengantarPklController::class, 'cetak'])->name('surat-pengantar.cetak');
    Route::get('/surat-pengantar/cetak-semua', [SuratPengantarPklController::class, 'cetakSemua'])->name('surat-pengantar.cetak-semua');

    // Route untuk pindah PKL
    Route::get('/persuratan/pindah-pkl', [PersuratanController::class, 'pindahPklIndex'])->name('persuratan.pindah_pkl.index');
    Route::post('/persuratan/pindah-pkl/konfirmasi/{id}', [PersuratanController::class, 'konfirmasiPindahPkl'])->name('persuratan.pindah_pkl.konfirmasi');
    Route::get('/persuratan/pindah-pkl/selesai', [PersuratanController::class, 'pindahPklSelesai'])->name('persuratan.pindah_pkl.selesai');
    Route::get('/pindah-pkl/download-surat/{id}', [PindahPklController::class, 'downloadSurat'])->name('pindah-pkl.download-surat');
});

Route::middleware(['auth', 'hakakses:iduka'])->group(function () {

    Route::get('/iduka/pindah-pkl/index', [PindahPklController::class, 'indexIduka'])->name('iduka.pindah_pkl.index');
    Route::post('/iduka/pindah-pkl/konfirmasi/{id}', [PindahPklController::class, 'konfirmasiIduka'])->name('iduka.pindah_pkl.konfirmasi');
    Route::get('/iduka/pindah-pkl/riwayat', [PindahPklController::class, 'riwayatIduka'])->name('iduka.pindah_pkl.riwayat');

    Route::get('/data-pribadi/iduka', [IdukaController::class, 'dataPribadiIduka'])->name('iduka.pribadi');
    Route::get('/edit/data-pribadi/iduka', [IdukaController::class, 'editDataPribadiIduka'])->name('edit.iduka.pribadi');

    Route::get('/iduka/data-pribadi', [IdukaController::class, 'dataPribadiIduka'])->name('iduka.data-pribadi');
    Route::get('/iduka/edit', [IdukaController::class, 'edit'])->name('iduka.edit');
    Route::put('/iduka/updatePribadi/{id}', [IdukaController::class, 'updatePribadi'])->name('iduka.updatePribadi');

    // Route untuk halaman TP
    Route::get('/iduka-atp', [IdukaAtpController::class, 'index'])->name('tp.iduka');

    // Route untuk menyimpan TP baru (HAPUS DUPLIKAT, CUKUP 1 SAJA)
    Route::post('/iduka-atp/store', [IdukaAtpController::class, 'store'])->name('iduka_atp.store');

    // Route untuk update TP (bulk update)
    Route::put('/iduka-atp/update', [IdukaAtpController::class, 'updateBulk'])->name('iduka_atp.update');

    // Route untuk delete TP
    Route::delete('/iduka-atp/destroy/{id}', [IdukaAtpController::class, 'destroy'])->name('iduka_atp.destroy');

    // Route untuk cetak
    Route::get('/cetak-atp-langsung', [IdukaAtpController::class, 'cetakAtpLangsung'])->name('cetak.atp.langsung');

    // ? Route untuk get semua data IdukaAtp (TAMBAHKAN INI - PENTING untuk Modal Update!)
    Route::get('/get-all-iduka-atp', [IdukaAtpController::class, 'getAllIdukaAtp']);

    // ? Route untuk get CP & ATP berdasarkan konke_id (GANTI dengan method controller, bukan closure!)
    Route::get('/get-cp-atp/{konke_id}', [IdukaAtpController::class, 'getCpAtp']);

    // Route untuk show TP berdasarkan iduka_id
    Route::get('/iduka_atp/{iduka_id}', [IdukaAtpController::class, 'show'])->name('iduka.tp.tp_show');

    //PEMBIMBING IDUKA
    Route::get('/pembimbing/create', [PembimbingController::class, 'create'])->name('iduka.pembimbing.create');
    Route::post('/pembimbing/store', [PembimbingController::class, 'store'])->name('iduka.pembimbing.store');
    Route::get('/pembimbing/show', [PembimbingController::class, 'show'])->name('iduka.pembimbing.show');
    Route::put('/pembimbing/update/{id}', [PembimbingController::class, 'update'])->name('iduka.pembimbing.update');
    Route::get('/iduka/download-pdf/{id}', [IdukaController::class, 'downloadPDF'])->name('iduka.download-pdf');

    Route::get('/data-institusi', [IdukaController::class, 'dataInstitusi'])->name('data.institusi');

    Route::post('/iduka/{id}/store', [IdukaController::class, 'storeInstitusi'])->name('iduka.storeInstitusi');

    // Route::put('/iduka/{id}/update', [IdukaController::class, 'update'])->name('iduka.update');
    Route::put('/iduka/{id}/update-institusi', [IdukaController::class, 'updateInstitusi'])->name('iduka.updateInstitusi');

    //validasi di iduka
    Route::get('/pengajuan-review', [PengajuanPklController::class, 'reviewPengajuan'])->name('pengajuan.review');
    Route::get('/detail-pengajuan/iduka/{id}', [PengajuanPklController::class, 'showPengajuan'])->name('pengajuan.detail');
    Route::patch('/pengajuan/{id}/terima', [PengajuanPklController::class, 'terima'])->name('pengajuan.terima');
    Route::patch('/pengajuan/{id}/tolak', [PengajuanPklController::class, 'tolak'])->name('pengajuan.tolak');

    Route::get('/review/pengajuan/diterima', [PengajuanPklController::class, 'reviewPengajuanDiterima'])->name('review.pengajuanditerima');
    Route::get('/review/pengajuan/ditolak', [PengajuanPklController::class, 'reviewPengajuanDitolak'])->name('review.pengajuanditolak');

    Route::get('/iduka/daftar/siswa-diterima', [IdukaController::class, 'siswaDiterima'])->name('iduka.siswa.diterima');
});


Route::middleware(['auth', 'hakakses:iduka,guru,kaprog'])->group(function () {
    Route::get('/konfir/absen', [KonfirAbsenSiswaController::class, 'index'])->name('konfir.absen.index');
    Route::get('/iduka/get-data/{id}', [KonfirAbsenSiswaController::class, 'getData'])
        ->name('iduka.getData');




    Route::prefix('iduka')->name('iduka.')->group(function () {
        // Tampil halaman konfirmasi
        Route::get('/konfirmasi-absen', [KonfirAbsenSiswaController::class, 'index'])
            ->name('konfirmasi-absen');

        // Proses individual konfirmasi
        Route::post('/konfirmasi-absen/{id}', [KonfirAbsenSiswaController::class, 'konfirmasiAbsensi'])
            ->name('konfirmasi-absen.proses');

        // Route untuk konfirmasi banyak absensi
        Route::post('/konfirmasi-banyak-absen', [KonfirAbsenSiswaController::class, 'konfirmasiBanyakAbsen'])
            ->name('konfirmasi-banyak-absen');

        // Route untuk konfirmasi izin
        Route::post('/konfirmasi-izin/{id}', [KonfirAbsenSiswaController::class, 'konfirmasiIzin'])
            ->name('konfirmasi-izin');

        // Route untuk detail absen dan izin
        Route::get('/detail-absen/{id}', [KonfirAbsenSiswaController::class, 'detailAbsen'])
            ->name('detail-absen');
        Route::get('/detail-izin/{id}', [KonfirAbsenSiswaController::class, 'detailIzin'])
            ->name('detail-izin');

        // Route untuk API endpoints
        Route::get('/api/absensi-hari-ini', [KonfirAbsenSiswaController::class, 'getAbsensiHariIni'])
            ->name('api.absensi-hari-ini');
        Route::get('/api/absensi-pending', [KonfirAbsenSiswaController::class, 'getAbsensiPending'])
            ->name('api.absensi-pending');
        Route::get('/api/izin-pending', [KonfirAbsenSiswaController::class, 'getIzinPending'])
            ->name('api.izin-pending');

        // Route untuk tolak absen
        Route::post('/tolak-absen/{id}', [KonfirAbsenSiswaController::class, 'tolakAbsensi'])
            ->name('tolak-absen');

        // Filter riwayat absen
        Route::get('/riwayat-absensi', [KonfirAbsenSiswaController::class, 'filterRiwayat'])
            ->name('filter-riwayat');

        // Route untuk konfirmasi dinas
        Route::post('/konfirmasi-dinas/{id}', [KonfirAbsenSiswaController::class, 'konfirmasiDinas'])
            ->name('konfirmasi-dinas');

        // Route untuk koordinat
        Route::post('/tambah-kordinat', [KonfirAbsenSiswaController::class, 'kordinat'])
            ->name('tambah.kordinat');

        // Routes for managing holidays per IDUKA
        Route::get('/holidays/{iduka_id}', [KonfirAbsenSiswaController::class, 'getHolidays'])
            ->name('holidays.get');
        // Use a safer POST path to avoid collision with routes like /iduka/{id}/store
        Route::post('/holidays', [KonfirAbsenSiswaController::class, 'saveHoliday'])
            ->name('holidays.store');
        Route::delete('/holidays/{id}', [KonfirAbsenSiswaController::class, 'deleteHoliday'])
            ->name('holidays.destroy');
    });

    Route::post('/get-riwayat-absen', [KonfirAbsenSiswaController::class, 'getRiwayatAbsen'])
        ->name('iduka.get-riwayat-absen');

    Route::post('/clear-session', function () {
        session()->forget(['success', 'error']);
        return response()->json(['success' => true]);
    })->name('clear.session');


    Route::get('/pembimbing/dashboard', [PembimbingDataController::class, 'index'])
        ->name('pembimbing.dashboard');

    Route::get('/approval', [JournalApprovalController::class, 'index'])->name('approval.index');
    Route::get('/approval/riwayat', [JournalApprovalController::class, 'riwayat'])->name('approval.riwayat');
    Route::post('/approval/{id}/approve', [JournalApprovalController::class, 'approve'])->name('approval.approve');
    Route::post('/approval/{id}/reject', [JournalApprovalController::class, 'reject'])->name('approval.reject');
    Route::get('/approval/{id}/detail', [JournalApprovalController::class, 'showDetail'])->name('approval.detail');
});

Route::middleware(['auth', 'hakakses:kaprog'])->group(function () {

    Route::get('/dashboard/kaprog', [HakAksesController::class, 'kaprog'])->name('kaprog.dashboard');
    //sementara
    Route::get('/detail-Surat-Pengajuan/{id}', [PersuratanController::class, 'show'])->name('persuratan.suratPengajuan.detailSuratPengajuan');

    //USULAN KAPROG
    Route::get('/review-usulan', [KaprogController::class, 'reviewUsulan'])->name('review.usulan');
    //form usulan
    Route::get('kaprog/review/detail/{id}', [KaprogController::class, 'show'])->name('kaprog.review.detail');
    //pengajuan usulan
    Route::get('/kaprog/review/usulan-pkl/{iduka_id}', [KaprogController::class, 'showDetailPengajuanIduka'])->name('kaprog.review.detailUsulanPkl');
    Route::put('/kaprog/review/usulan-pkl/status/{id}', [KaprogController::class, 'diterimaUsulan'])->name('kaprog.usulan-pkl.status');

    // halaman list pengajuan pindah PKL
    Route::get('/kaprog/pindah-pkl', [App\Http\Controllers\PindahPklController::class, 'indexKaprog']);

    Route::post('/kaprog/pindah-pkl/{id}/verifikasi', [PindahPklController::class, 'verifikasi'])->name('kaprog.pindah_pkl.verifikasi');

    Route::post('/kaprog/update-surat-izin/{id}', [KaprogController::class, 'updateSuratIzin'])->name('kaprog.updateSuratIzin');

    Route::get('/kaprog/review/pengajuan-iduka/{iduka_id}', [KaprogController::class, 'showPengajuanByIduka'])->name('kaprog.review.detailPengajuanByIduka');
    Route::post('/kaprog/review/pengajuan-iduka/{id}', [KaprogController::class, 'verifikasiPengajuan'])->name('kaprog.review.verifikasiPengajuan');
    Route::get('/detail-pengajuan/{id}', [KaprogController::class, 'show'])->name('detail.pengajuan');
    Route::put('/usulan-diterimaUsulan/{id}', [KaprogController::class, 'diterimaUsulan'])->name('usulan.diterimaUsulan');
    Route::put('/usulan-diterimaUsulanIduka/{id}', [KaprogController::class, 'diterimaUsulanIduka'])->name('usulan.diterimaUsulanIduka');
    Route::post('/kaprog/persetujuan-pembatalan', [KaprogController::class, 'persetujuanPembatalan'])->name('kaprog.persetujuan-pembatalan');

    //cek
    Route::get('/review/pengajuan/kaprog/detail/{iduka_id}', [KaprogController::class, 'detailusulan'])->name('kaprog.review.detailUsulanPkl');
    Route::put('/usulan-diterima/{id}', [KaprogController::class, 'diterima'])->name('usulan.diterima');
    Route::put('/usulan-ditolak/{id}', [KaprogController::class, 'ditolak'])->name('usulan.ditolak');
    Route::get('/kaprog/usulan-pkl/detail/{pengajuan}', [KaprogController::class, 'detailPengajuanSiswa'])->name('kaprog.usulan-pkl.detailSiswa');

    //USULAN KAPGROG
    Route::get('/kaprog/usulan', [UsulanIdukaController::class, 'listUsulan'])->name('kaprog.usulan');
    Route::post('/kaprog/usulan/terima/{id}', [UsulanIdukaController::class, 'terima'])->name('kaprog.usulan.terima');
    Route::post('/kaprog/usulan/tolak/{id}', [UsulanIdukaController::class, 'tolak'])->name('kaprog.usulan.tolak');

    //pengajuan iduka
    Route::get('/kaprog/review-pengajuan', [KaprogController::class, 'reviewPengajuan'])->name('kaprog.review.pengajuan');
    Route::get('/kaprog/review-pengajuan/{iduka_id}/detail', [KaprogController::class, 'detailUsulanPkl'])->name('kaprog.review.reviewdetail');
    Route::post('/review/pengajuan/{id}', [KaprogController::class, 'prosesPengajuan'])->name('kaprog.pengajuan.prosesPengajuan');
    Route::post('/kaprog/review/kirim-semua/{iduka_id}', [KaprogController::class, 'kirimSemua'])->name('kaprog.review.kirimSemua');
    Route::get('/kaprog/review/detailUsulan/{id}', [KaprogController::class, 'showUsulan'])->name('kaprog.review.detailUsulan');
    Route::get('/history/diterima', [KaprogController::class, 'historyDiterima'])->name('review.historyditerima');
    Route::get('/history/ditolak', [KaprogController::class, 'historyDitolak'])->name('review.historyditolak');

    Route::post('/kaprog/pembatalan/terima/{id}', [KaprogController::class, 'terimaPembatalan'])->name('kaprog.pembatalan.terima');
    Route::post('/kaprog/pembatalan/tolak/{id}', [KaprogController::class, 'tolakPembatalan'])->name('kaprog.pembatalan.tolak');

    Route::get('/kaprog/siswa/{id}/detail', [SiswaController::class, 'show'])->name('kaprog.siswa.detail');
    Route::get('/kaprog/siswa', [SiswaController::class, 'index'])->name('kaprog.siswa.index');


    //TP
    Route::get('/cp', [CpAtpController::class, 'cp'])->name('cp.index');
    Route::post('/cp', [CpAtpController::class, 'store'])->name('cp.store');
    Route::get('/cp/{id}', [CpAtpController::class, 'show'])->name('cp.show');
    Route::put('/cp/{id}', [CpAtpController::class, 'update'])->name('cp.update');
    Route::delete('/cp/{id}', [CpAtpController::class, 'destroy'])->name('cp.destroy');
    Route::get('/kaprog/download-atp-iduka/{id}', [IdukaController::class, 'downloadAtpIduka'])
        ->name('kaprog.download.atp');

    // DATA IDUKA LOG KAPROG dan hubin
    Route::get('/data-iduka', [IdukaController::class, 'index'])->name('data.iduka');
    Route::get('/iduka/detail/{id}', [IdukaController::class, 'show'])->name('detail.iduka');
    Route::post('/iduka/store', [IdukaController::class, 'store'])->name('iduka.store');
    Route::get('/data-iduka/{id}/edit', [IdukaController::class, 'editiduka'])->name('iduka.edit');

    Route::put('/iduka/{id}', [IdukaController::class, 'update'])->name('iduka.update');

    Route::put('/iduka/{id}/tanggal', [IdukaController::class, 'updateTanggal'])->name('kaprog.tanggal.update');
    //--------

    Route::get('/kaprog/histori-pengajuan', [KaprogController::class, 'historiPengajuan'])->name('kaprog.review.histori');

    Route::get('/absen-kaprog', [KaprogController::class, 'dataAbsen'])->name('absen.siswa.kaprog');
    Route::get('/kaprog/absensi/export', [KaprogController::class, 'export'])
        ->name('kaprog.absensi.export');
    // Tambahkan route ini di web.php
    Route::get('/kaprog/siswa-belum-dikonfirmasi', [KaprogController::class, 'getSiswaBelumDikonfirmasi'])->name('kaprog.siswa-belum-dikonfirmasi');
    Route::get('/kaprog/siswa-belum-absen', [KaprogController::class, 'getSiswaBelumAbsen'])->name('kaprog.siswa-belum-absen');
    Route::get('/kaprog/pembimbing-belum-konfirmasi', [KaprogController::class, 'getPembimbingBelumKonfirmasi'])->name('kaprog.pembimbing-belum-konfirmasi');
});


Route::middleware(['auth'])->group(function () {
    //untuk hidden/unhidden
    Route::put('/iduka/{iduka}/toggle-visibility', [KaprogController::class, 'toggleVisibility'])
        ->name('iduka.toggleVisibility');
    //sreach iduka di kaprog/hubin
    Route::get('/iduka', [IdukaController::class, 'index'])->name('iduka.index');

    //update data iduka yang ada di hubin dan kaprog
    Route::put('/iduka-update/{id}', [IdukaController::class, 'updateiduka'])->name('updateiduka.update');
    Route::delete('/iduka/{id}', [IdukaController::class, 'destroy'])->name('iduka.destroy');

    Route::get('/dashboard/kaprog', [HakAksesController::class, 'kaprog'])->name('kaprog.dashboard');
    Route::get('/dashboard/iduka', [HakAksesController::class, 'iduka'])->name('iduka.dashboard');
    Route::get('/dashboard/persuratan', [HakAksesController::class, 'persuratan'])->name('persuratan.dashboard');
    Route::get('/dashboard/pembmbingpkl', [HakAksesController::class, 'ppkl'])->name('ppkl.dashboard');
    Route::get('/dashboard/orangtua', [HakAksesController::class, 'orangtua'])->name('orangtua.dashboard');
    Route::get('/dashboard/pembimbingsekolah', [HakAksesController::class, 'psekolah'])->name('psekolah.dashboard');
    Route::get('/dashboard/kepsek', [HakAksesController::class, 'kepsek'])->name('kepsek.dashboard');
    Route::get('/dashboard/pendamping', [HakAksesController::class, 'pendamping'])->name('pendamping.dashboard');
    Route::get('/dashboard/guru', [HakAksesController::class, 'guru'])->name('guru.dashboard');


    //mengajukan pkl
    Route::post('/pengajuan/{iduka}', [PengajuanPklController::class, 'ajukan'])->name('pengajuan.ajukan');
    Route::get('/pengajuan', [PengajuanPklController::class, 'index'])->name('pengajuan.index');

    //ORTU
    Route::get('/data-ortu-create', [OrtuController::class])->name('ortu.create');
    Route::get('/persuratan/download/{id}', [PersuratanController::class, 'downloadPdf'])
        ->name('persuratan.download');

    // membuat data persuratan
    Route::get('/pengajuan-iduka-baru', [PersuratanController::class, 'idukaBaru'])->name('pengajuan.iduka');
    Route::get('/detail-iduka-baru', [PersuratanController::class, 'showidukaBaru'])->name('detail.iduka.baru');

    //profill
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.update.password');

    // Keamanan Akun (Two-Factor Authentication Google Authenticator & Perangkat Terpercaya)
    Route::prefix('keamanan-akun')->name('security.')->group(function () {
        Route::get('/', [TwoFactorSettingsController::class, 'index'])
            ->name('index');
        Route::post('/2fa/mulai', [TwoFactorSettingsController::class, 'beginSetup'])
            ->middleware('throttle:10,1,tfa_setup')
            ->name('two-factor.begin');
        Route::post('/2fa/konfirmasi', [TwoFactorSettingsController::class, 'confirmSetup'])
            ->middleware('throttle:10,1,tfa_confirm')
            ->name('two-factor.confirm');
        Route::post('/2fa/batal', [TwoFactorSettingsController::class, 'cancelSetup'])
            ->name('two-factor.cancel');
        Route::post('/2fa/nonaktifkan', [TwoFactorSettingsController::class, 'disable'])
            ->middleware('throttle:10,1,tfa_disable')
            ->name('two-factor.disable');
        Route::delete('/perangkat/{deviceId}', [TwoFactorSettingsController::class, 'revokeDevice'])
            ->whereNumber('deviceId')
            ->middleware('throttle:20,1,tfa_device_revoke')
            ->name('devices.revoke');
        Route::delete('/perangkat', [TwoFactorSettingsController::class, 'revokeAllDevices'])
            ->middleware('throttle:10,1,tfa_device_revoke')
            ->name('devices.revoke-all');

        // Login Biometrik (WebAuthn / Passkeys)
        Route::post('/biometrik/opsi', [WebAuthnController::class, 'registrationOptions'])
            ->middleware('throttle:15,1,webauthn_reg_opts')
            ->name('biometric.options');
        Route::post('/biometrik/daftar', [WebAuthnController::class, 'register'])
            ->middleware('throttle:15,1,webauthn_reg_verify')
            ->name('biometric.register');
        Route::post('/biometrik/diagnostik', [WebAuthnController::class, 'diagnostic'])
            ->middleware('throttle:40,1,webauthn_diag')
            ->name('biometric.diagnostic');
        Route::delete('/biometrik/{id}', [WebAuthnController::class, 'revoke'])
            ->whereNumber('id')
            ->middleware('throttle:20,1,webauthn_revoke')
            ->name('biometric.revoke');
    });

    Route::get('/kaprog/pengajuan/pembatalan', [PengajuanPklController::class, 'listPembatalan'])->name('kaprog.pengajuan.pembatalan');
    Route::put('/kaprog/pengajuan/pembatalan/{id}/tolak', [PengajuanPklController::class, 'tolakPembatalan'])->name('kaprog.pengajuan.tolakPembatalan');
    Route::put('/kaprog/pengajuan/{id}/setujui-pembatalan', [PengajuanPklController::class, 'setujuiPembatalan'])->name('kaprog.pengajuan.setujuiPembatalan');
    Route::post('/siswa/pengajuan/{id}/batal', [PengajuanPklController::class, 'ajukanPembatalan'])->name('siswa.pengajuan.ajukanPembatalan');
});

//Pendamping
Route::middleware(['auth', 'hakakses:pendamping'])->group(function () {

    Route::get('/data-iduka/pendamping', [PendampingController::class, 'dataIdukaPendamping'])->name('pendamping.iduka.index');
    Route::get('/data-siswa/pendamping', [PendampingController::class, 'dataSiswaPendamping'])->name('pendamping.kelas.index');
    Route::get('/data-guru/pendamping', [PendampingController::class, 'dataGuruPendamping'])->name('pendamping.guru.index');
    Route::get('/data-tenaga-kependidikan/pendamping', [PendampingController::class, 'dataTKPembimbing'])->name('pendamping.tk.index');
});

//Kepsek
Route::middleware(['auth', 'hakakses:kepsek'])->group(function () {
    Route::get('/data-iduka/kepsek', [KepsekController::class, 'dataIdukaKepsek'])->name('kepsek.iduka.index');
    Route::get('/data-siswa/kepsek', [KepsekController::class, 'dataSiswaKepsek'])->name('kepsek.kelas.index');
    Route::get('/data-guru/kepsek', [KepsekController::class, 'dataGuruKepsek'])->name('kepsek.guru.index');
    Route::get('/data-tenaga-kependidikan/kepsek', [KepsekController::class, 'dataTKKepsek'])->name('kepsek.tk.index');
    Route::get('/kepsek/daftar/iduka/detail/{id}', [KepsekController::class, 'show'])->name('kepsek.detail.iduka');
    Route::get('/kepsek/histori-pengajuan', [KepsekController::class, 'historiPengajuan'])->name('kepsek.reviewPengajuanSiswa');
    Route::get('kepsek/iduka/detail/{id}', [IdukaController::class, 'show'])->name('kepsek.detail.iduka');
    Route::get('/kepsek/siswa/{id}/detail', [SiswaController::class, 'show'])->name('kepsek.siswa.detail');

    Route::get('/kepsek/siswa', [SiswaController::class, 'index'])->name('kepsek.siswa.index');
});

//Administrator
Route::middleware(['auth', 'hakakses:administrator'])->group(function () {
    Route::get('/dashboard/administrator', [HakAksesController::class, 'administrator'])
        ->name('administrator.dashboard');

    Route::prefix('administrator')->name('administrator.')->group(function () {
        Route::get('/sessions', [AdminSessionController::class, 'index'])
            ->name('sessions.index');
        Route::post('/sessions/revoke', [AdminSessionController::class, 'revoke'])
            ->middleware('throttle:30,1,adm_sessions_write')
            ->name('sessions.revoke');
        Route::post('/cache/clear', [AdminSessionController::class, 'clearCache'])
            ->middleware('throttle:10,1,adm_cache_clear')
            ->name('cache.clear');

        Route::get('/users', [AdminUserController::class, 'index'])
            ->name('users.index');
        Route::put('/users/{id}', [AdminUserController::class, 'update'])
            ->whereNumber('id')
            ->middleware('throttle:30,1,adm_users_write')
            ->name('users.update');
        Route::delete('/users/{id}', [AdminUserController::class, 'destroy'])
            ->whereNumber('id')
            ->middleware('throttle:30,1,adm_users_write')
            ->name('users.destroy');
        Route::post('/users/{id}/reset-link', [AdminUserController::class, 'generateResetLink'])
            ->whereNumber('id')
            ->middleware('throttle:20,1,adm_users_reset_link')
            ->name('users.reset-link');

        // Penghapusan Data Pribadi Alumni (khusus role administrator)
        Route::prefix('penghapusan-data-alumni')->name('alumni-privacy.')->group(function () {
            Route::get('/', [AlumniPrivacyCleanupController::class, 'index'])
                ->name('index');
            Route::post('/hapus-massal', [AlumniPrivacyCleanupController::class, 'startBulk'])
                ->middleware('throttle:10,1,alumni_privacy_write')
                ->name('start-bulk');
            Route::post('/{userId}/hapus', [AlumniPrivacyCleanupController::class, 'startSingle'])
                ->whereNumber('userId')
                ->middleware('throttle:30,1,alumni_privacy_write')
                ->name('start-single');
            Route::get('/batch/{batchId}', [AlumniPrivacyCleanupController::class, 'batchStatus'])
                ->whereNumber('batchId')
                ->name('batch-status');
            Route::post('/batch/{batchId}/proses-chunk', [AlumniPrivacyCleanupController::class, 'processNextChunk'])
                ->whereNumber('batchId')
                ->middleware('throttle:600,1,alumni_privacy_chunk')
                ->name('process-chunk');
            Route::post('/batch/{batchId}/lanjutkan-gagal', [AlumniPrivacyCleanupController::class, 'retryFailed'])
                ->whereNumber('batchId')
                ->middleware('throttle:10,1,alumni_privacy_write')
                ->name('retry-failed');
        });

        // Pusat Pengumuman (khusus role administrator)
        Route::prefix('pengumuman')->name('announcements.')->group(function () {
            Route::get('/', [AnnouncementManagementController::class, 'index'])
                ->name('index');
            Route::get('/tambah', [AnnouncementManagementController::class, 'create'])
                ->name('create');
            Route::post('/', [AnnouncementManagementController::class, 'store'])
                ->middleware('throttle:30,1,ann_write')
                ->name('store');
            Route::get('/{announcement}/edit', [AnnouncementManagementController::class, 'edit'])
                ->whereNumber('announcement')
                ->name('edit');
            Route::put('/{announcement}', [AnnouncementManagementController::class, 'update'])
                ->whereNumber('announcement')
                ->middleware('throttle:30,1,ann_write')
                ->name('update');
            Route::patch('/{announcement}/toggle', [AnnouncementManagementController::class, 'toggle'])
                ->whereNumber('announcement')
                ->middleware('throttle:30,1,ann_write')
                ->name('toggle');
            Route::delete('/{announcement}', [AnnouncementManagementController::class, 'destroy'])
                ->whereNumber('announcement')
                ->middleware('throttle:30,1,ann_write')
                ->name('destroy');
        });

        // Pengelolaan Dokumen Legal (khusus role administrator)
        Route::prefix('dokumen-legal')->name('legal-documents.')->group(function () {
            Route::get('/', [LegalDocumentManagementController::class, 'index'])
                ->name('index');
            Route::get('/{slug}/edit', [LegalDocumentManagementController::class, 'edit'])
                ->whereIn('slug', ['ketentuan-layanan', 'kebijakan-privasi'])
                ->name('edit');
            Route::post('/{slug}/preview', [LegalDocumentManagementController::class, 'preview'])
                ->whereIn('slug', ['ketentuan-layanan', 'kebijakan-privasi'])
                ->middleware('throttle:60,1,legal_doc_preview')
                ->name('preview');
            Route::put('/{slug}', [LegalDocumentManagementController::class, 'update'])
                ->whereIn('slug', ['ketentuan-layanan', 'kebijakan-privasi'])
                ->middleware('throttle:20,1,legal_doc_write')
                ->name('update');
        });

        // Monitoring & Regenerasi AI Recap 2026 (khusus role administrator)
        Route::prefix('recap-2026-ai')->name('recap-ai.')->group(function () {
            Route::get('/', [AdminRecap2026AiController::class, 'index'])
                ->name('index');
            Route::post('/{userId}/regenerasi', [AdminRecap2026AiController::class, 'regenerate'])
                ->whereNumber('userId')
                ->middleware('throttle:20,1,adm_recap_ai_regen')
                ->name('regenerate');
        });

        // Manajemen Sejarah Tata Riksa K-One (khusus role administrator)
        Route::prefix('manajemen-sejarah')->name('sejarah.')->group(function () {
            Route::get('/', [\App\Http\Controllers\AdminSejarahController::class, 'index'])
                ->name('index');
            Route::get('/tambah', [\App\Http\Controllers\AdminSejarahController::class, 'create'])
                ->name('create');
            Route::post('/', [\App\Http\Controllers\AdminSejarahController::class, 'store'])
                ->middleware('throttle:30,1,adm_sejarah_write')
                ->name('store');
            Route::get('/preview', [\App\Http\Controllers\AdminSejarahController::class, 'preview'])
                ->name('preview');
            Route::post('/pengaturan', [\App\Http\Controllers\AdminSejarahController::class, 'updateSettings'])
                ->middleware('throttle:20,1,adm_sejarah_write')
                ->name('settings.update');
            Route::post('/urutkan', [\App\Http\Controllers\AdminSejarahController::class, 'reorder'])
                ->middleware('throttle:60,1,adm_sejarah_write')
                ->name('reorder');
            Route::post('/media/upload', [\App\Http\Controllers\AdminSejarahController::class, 'uploadMedia'])
                ->middleware('throttle:40,1,adm_sejarah_media')
                ->name('media.upload');
            Route::get('/{entry}/edit', [\App\Http\Controllers\AdminSejarahController::class, 'edit'])
                ->whereNumber('entry')
                ->name('edit');
            Route::put('/{entry}', [\App\Http\Controllers\AdminSejarahController::class, 'update'])
                ->whereNumber('entry')
                ->middleware('throttle:30,1,adm_sejarah_write')
                ->name('update');
            Route::delete('/{entry}', [\App\Http\Controllers\AdminSejarahController::class, 'destroy'])
                ->whereNumber('entry')
                ->middleware('throttle:30,1,adm_sejarah_write')
                ->name('destroy');
            Route::patch('/{entry}/status', [\App\Http\Controllers\AdminSejarahController::class, 'toggleStatus'])
                ->whereNumber('entry')
                ->middleware('throttle:40,1,adm_sejarah_write')
                ->name('toggle-status');
            Route::patch('/{entry}/pindah', [\App\Http\Controllers\AdminSejarahController::class, 'move'])
                ->whereNumber('entry')
                ->middleware('throttle:60,1,adm_sejarah_write')
                ->name('move');
            Route::delete('/{entry}/media', [\App\Http\Controllers\AdminSejarahController::class, 'deleteMedia'])
                ->whereNumber('entry')
                ->middleware('throttle:40,1,adm_sejarah_media')
                ->name('media.delete');
        });

        // Moderasi Gallery PKL & Manajemen Album Kegiatan Resmi (khusus role administrator)
        Route::prefix('moderasi-gallery')->name('gallery.')->group(function () {
            Route::get('/', [\App\Http\Controllers\AdminGalleryController::class, 'index'])
                ->name('index');

            // Moderasi pengajuan siswa
            Route::post('/pengajuan/{submission}/setujui', [\App\Http\Controllers\AdminGalleryController::class, 'approveSubmission'])
                ->whereNumber('submission')
                ->middleware('throttle:60,1,adm_gallery_mod')
                ->name('submissions.approve');
            Route::post('/pengajuan/{submission}/tolak', [\App\Http\Controllers\AdminGalleryController::class, 'rejectSubmission'])
                ->whereNumber('submission')
                ->middleware('throttle:60,1,adm_gallery_mod')
                ->name('submissions.reject');
            Route::get('/pengajuan/{submission}/edit', [\App\Http\Controllers\AdminGalleryController::class, 'editSubmission'])
                ->whereNumber('submission')
                ->name('submissions.edit');
            Route::put('/pengajuan/{submission}', [\App\Http\Controllers\AdminGalleryController::class, 'updateSubmission'])
                ->whereNumber('submission')
                ->middleware('throttle:40,1,adm_gallery_mod')
                ->name('submissions.update');
            Route::delete('/pengajuan/{submission}', [\App\Http\Controllers\AdminGalleryController::class, 'destroySubmission'])
                ->whereNumber('submission')
                ->middleware('throttle:40,1,adm_gallery_mod')
                ->name('submissions.destroy');

            // Pengelolaan Album Kegiatan Resmi
            Route::get('/album/tambah', [\App\Http\Controllers\AdminGalleryController::class, 'createAlbum'])
                ->name('albums.create');
            Route::post('/album', [\App\Http\Controllers\AdminGalleryController::class, 'storeAlbum'])
                ->middleware('throttle:30,1,adm_gallery_album')
                ->name('albums.store');
            Route::get('/album/{album}/edit', [\App\Http\Controllers\AdminGalleryController::class, 'editAlbum'])
                ->whereNumber('album')
                ->name('albums.edit');
            Route::put('/album/{album}', [\App\Http\Controllers\AdminGalleryController::class, 'updateAlbum'])
                ->whereNumber('album')
                ->middleware('throttle:30,1,adm_gallery_album')
                ->name('albums.update');
            Route::delete('/album/{album}', [\App\Http\Controllers\AdminGalleryController::class, 'destroyAlbum'])
                ->whereNumber('album')
                ->middleware('throttle:30,1,adm_gallery_album')
                ->name('albums.destroy');
            Route::patch('/album/{album}/status', [\App\Http\Controllers\AdminGalleryController::class, 'updateAlbumStatus'])
                ->whereNumber('album')
                ->middleware('throttle:40,1,adm_gallery_album')
                ->name('albums.status');
            Route::patch('/album/{album}/pindah', [\App\Http\Controllers\AdminGalleryController::class, 'moveAlbum'])
                ->whereNumber('album')
                ->middleware('throttle:60,1,adm_gallery_album')
                ->name('albums.move');
            Route::post('/album/{album}/foto', [\App\Http\Controllers\AdminGalleryController::class, 'storeAlbumPhotos'])
                ->whereNumber('album')
                ->middleware('throttle:30,1,adm_gallery_album')
                ->name('albums.photos.store');
            Route::patch('/album/{album}/foto/{photo}', [\App\Http\Controllers\AdminGalleryController::class, 'updateAlbumPhoto'])
                ->whereNumber('album')
                ->whereNumber('photo')
                ->middleware('throttle:60,1,adm_gallery_album')
                ->name('albums.photos.update');
            Route::patch('/album/{album}/foto/{photo}/pindah', [\App\Http\Controllers\AdminGalleryController::class, 'moveAlbumPhoto'])
                ->whereNumber('album')
                ->whereNumber('photo')
                ->middleware('throttle:60,1,adm_gallery_album')
                ->name('albums.photos.move');
            Route::delete('/album/{album}/foto/{photo}', [\App\Http\Controllers\AdminGalleryController::class, 'destroyAlbumPhoto'])
                ->whereNumber('album')
                ->whereNumber('photo')
                ->middleware('throttle:40,1,adm_gallery_album')
                ->name('albums.photos.destroy');
        });
    });
});

// Endpoint media & tutup pengumuman untuk seluruh pengguna terautentikasi
Route::middleware(['auth'])->prefix('pengumuman')->name('announcements.')->group(function () {
    Route::get('/{announcement}/media', [AnnouncementDisplayController::class, 'media'])
        ->whereNumber('announcement')
        ->middleware('throttle:120,1,ann_media')
        ->name('media');
    Route::post('/{announcement}/dismiss', [AnnouncementDisplayController::class, 'dismiss'])
        ->whereNumber('announcement')
        ->middleware('throttle:60,1,ann_dismiss')
        ->name('dismiss');
});


//laporan iduka
Route::middleware(['auth', 'hakakses:hubin,kaprog,kepsek'])->group(function () {
    Route::get('/laporan/iduka', [LaporanIduka::class, 'index'])->name('laporan.iduka.index');
    Route::get('/laporan/iduka/{id}/siswa', [LaporanIduka::class, 'showSiswa'])->name('laporan.iduka.siswa');
    Route::get('/laporan/iduka/{id}/export-excel', [LaporanIduka::class, 'exportExcel'])->name('laporan.iduka.export.excel');
    Route::get('/laporan/iduka/export-all', [LaporanIduka::class, 'exportAll'])->name('laporan.iduka.export.all');

    // Routes tambahan untuk fitur baru (opsional)
    Route::get('/laporan/iduka/export-json', [LaporanIduka::class, 'exportJson'])->name('laporan.iduka.export.json');
    Route::get('/laporan/iduka/statistics', [LaporanIduka::class, 'getStatistics'])->name('laporan.iduka.statistics');
    Route::get('/laporan/iduka/preview-export', [LaporanIduka::class, 'previewExport'])->name('laporan.iduka.preview.export');

    Route::get('/progres/siswa', [ProgresSiswaController::class, 'index'])->name('progres.siswa.index');
    Route::get('/progres-siswa/export', [ProgresSiswaController::class, 'export'])->name('progres.siswa.export');

    Route::get('/pembimbing/jurnal/siswa-belum-isi', [JournalController::class, 'siswaBelumIsi'])->name('jurnal.siswa-belum-isi');
    Route::post('/pembimbing/jurnal/kirim-pengingat', [JournalController::class, 'kirimPengingat'])->name('jurnal.kirim-pengingat');
});

Route::middleware(['auth', 'hakakses:hubin,kaprog,kepsek'])->group(function () {
    Route::get('/data-absensi', [DataAbsensiController::class, 'index'])->name('data-absen.index');
    Route::get('/absensi/chart-data', [DataAbsensiController::class, 'chartData']);
    Route::get('/absensi/jurusan-data', [DataAbsensiController::class, 'getJurusanChart']);
    Route::get('/data-absensi/siswa-belum-dikonfirmasi', [DataAbsensiController::class, 'getSiswaBelumDikonfirmasi'])->name('data-absensi.siswa-belum-dikonfirmasi');
    Route::get('/data-absensi/siswa-belum-absen', [DataAbsensiController::class, 'getSiswaBelumAbsen'])->name('data-absensi.siswa-belum-absen');
    Route::get('/data-absensi/pembimbing-belum-konfirmasi', [DataAbsensiController::class, 'getPembimbingBelumKonfirmasi'])->name('data-absensi.pembimbing-belum-konfirmasi');

    //pembimbing siswa
    Route::get('/pembimbing-siswa', [PembimbingSiswaController::class, 'index'])->name('pembimbing.siswa.index');


    Route::prefix('pembimbing-siswa')->name('pembimbing.')->group(function () {
        Route::get('/{id}', [PembimbingSiswaController::class, 'show'])->name('show');
        Route::post('/{id}/tambah-siswa', [PembimbingSiswaController::class, 'store'])->name('store');
        Route::delete('/{id}/hapus-siswa/{siswa_id}', [PembimbingSiswaController::class, 'destroy'])->name('destroy');
    });

    //export
    Route::get('/export/jurusan', [DataAbsensiController::class, 'exportJurusan'])
        ->name('export.jurusan');
});


Route::get('/logout', [HakAksesController::class, 'logout'])->name('logout');



// Route::middleware(['auth', 'hakakses:guru'])->group(function () {

// });

Route::middleware(['auth', 'hakakses:guru'])->group(function () {
    Route::post('/absensi-guru', [AbsensiGuruController::class, 'store'])->name('absensi.guru.store');
    Route::get('/absensi-guru/riwayat', [AbsensiGuruController::class, 'getRiwayat'])->name('absensi.guru.riwayat');
    Route::put('/absensi-guru/{id}/pulang', [AbsensiGuruController::class, 'updateJamPulang'])
        ->name('absensi.pulang');
});

Route::middleware(['auth', 'hakakses:guru,hubin,kaprog,iduka'])->group(function () {
    Route::resource('indikator', IndikatorPenilaianController::class);
    Route::resource('tujuan-pembelajaran', TujuanPembelajaranController::class)->except(['create', 'edit', 'show', 'destroy']);

    Route::get('/penilaian', [PenilaianController::class, 'index'])->name('penilaian.index');
    Route::post('/penilaian/store', [PenilaianController::class, 'store'])->name('penilaian.store');
    Route::get('/penilaian/get-indikator/{siswa_id}', [PenilaianController::class, 'getIndikator'])->name('penilaian.get-indikator');

    Route::get('/nilai-akhir', [NilaiAkhirController::class, 'index'])->name('nilai-akhir.index');
    Route::get('/penilaian/export/{id}', [PenilaianController::class, 'export'])->name('penilaian.export');
    Route::get('/sertifikat/cetak', [SertifikatController::class, 'cetak'])->name('sertifikat.cetak');
    Route::get('/sertifikat/cetak/pdf/{id}', [SertifikatController::class, 'cetakPdf'])->name('sertifikat.cetak.pdf');
    Route::get('/sertifikat/cetak/word/{id}', [SertifikatController::class, 'cetakWord'])->name('sertifikat.cetak.word');
    Route::get('/sertifikat/preview/{id}', [SertifikatController::class, 'previewEditable'])->name('sertifikat.preview');
    Route::post('/sertifikat/cetak-custom/{id}', [SertifikatController::class, 'cetakCustom'])->name('sertifikat.cetak.custom');
});

Route::middleware(['auth', 'hakakses:hubin,kepsek,kaprog,guru'])->group(function () {
    Route::get('/rekap-absensi', action: [RekapAbsensiController::class, 'index'])->name('rekap.absensi.index');
    Route::get('/rekap-absensi/data', [RekapAbsensiController::class, 'data'])->name('rekap.absensi.data');
    Route::get('/rekap-absensi/filter-options', [RekapAbsensiController::class, 'filterOptions'])->name('rekap.absensi.filterOptions');
    // export per kelas (Excel)
    Route::get('/rekap-absensi/export-perkelas', [RekapAbsensiController::class, 'exportPerKelas'])->name('rekap.absensi.exportPerKelas');
});

//api data siswa, diterima,ditolak,
Route::get('/api/chart-data', function () {
    $total = \App\Models\User::where('role', 'siswa')->where('status', 'aktif')->count();
    $diterima = \App\Models\PengajuanPkl::where('status', 'diterima')->count();
    $ditolak = \App\Models\PengajuanPkl::where('status', 'ditolak')->count();

    return response()->json([
        'total' => $total,
        'diterima' => $diterima,
        'ditolak' => $ditolak,
    ]);
});
