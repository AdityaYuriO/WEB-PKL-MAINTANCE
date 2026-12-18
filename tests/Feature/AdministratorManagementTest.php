<?php

namespace Tests\Feature;

use App\Http\Middleware\VerifyRevokedSession;
use App\Models\User;
use App\Services\Admin\AdminSessionManagementService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Tests\TestCase;

class AdministratorManagementTest extends TestCase
{
    private string $tempSessionDir = '';

    protected function setUp(): void
    {
        parent::setUp();

        config()->set('database.default', 'sqlite');
        config()->set('database.connections.sqlite.database', ':memory:');
        config()->set('database.connections.sqlite.foreign_key_constraints', true);

        DB::purge('sqlite');
        DB::reconnect('sqlite');
        $this->assertSame('sqlite', DB::connection()->getDriverName());

        foreach ([
            'notifications',
            'help_cs_agents',
            'sessions',
            'password_reset_tokens',
            'users',
        ] as $table) {
            Schema::connection('sqlite')->dropIfExists($table);
        }

        Schema::connection('sqlite')->create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('nip')->nullable()->unique();
            $table->string('email')->nullable()->unique();
            $table->string('password');
            $table->string('role')->default('siswa');
            $table->string('status')->default('aktif');
            $table->string('tahun_ajaran')->nullable();
            $table->string('profile_photo')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::connection('sqlite')->create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::connection('sqlite')->create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });

        Schema::connection('sqlite')->create('help_cs_agents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('name', 120);
            $table->string('telegram_chat_id', 64)->nullable();
            $table->string('telegram_username', 100)->nullable();
            $table->boolean('is_active')->default(true);
            $table->string('availability_status')->default('offline');
            $table->string('verification_code', 32)->nullable();
            $table->timestamp('verification_expires_at')->nullable();
            $table->timestamp('telegram_verified_at')->nullable();
            $table->timestamp('last_active_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::connection('sqlite')->create('notifications', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('type');
            $table->morphs('notifiable');
            $table->text('data');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });

        $this->tempSessionDir = storage_path('framework/testing_adm_sessions_'.Str::random(10));
        if (! is_dir($this->tempSessionDir)) {
            mkdir($this->tempSessionDir, 0777, true);
        }

        config()->set('session.driver', 'file');
        config()->set('session.files', $this->tempSessionDir);
        config()->set('session.lifetime', 120);
        config()->set('cache.default', 'array');
        config()->set('app.key', config('app.key') ?: 'base64:'.base64_encode(str_repeat('k', 32)));
        $this->app['session']->forgetDrivers();
        Cache::clear();
    }

    protected function tearDown(): void
    {
        if ($this->tempSessionDir !== '' && is_dir($this->tempSessionDir)) {
            foreach (glob($this->tempSessionDir.DIRECTORY_SEPARATOR.'*') ?: [] as $file) {
                if (is_file($file)) {
                    @unlink($file);
                }
            }
            @rmdir($this->tempSessionDir);
        }

        parent::tearDown();
    }

    public function test_only_administrator_can_access_session_and_user_management_endpoints(): void
    {
        $admin = $this->createUser('administrator', 'ADM001', 'admin@webpkl.test', 'Admin Sistem');
        $hubin = $this->createUser('hubin', 'HUB001', 'hubin@webpkl.test', 'Petugas Hubin');
        $guru = $this->createUser('guru', 'GUR001', 'guru@webpkl.test', 'Guru Biasa');
        $siswa = $this->createUser('siswa', 'SIS001', 'siswa@webpkl.test', 'Siswa Test');

        // Guest diarahkan ke login
        $this->get('/administrator/sessions')->assertRedirect(route('login'));
        $this->get('/administrator/users')->assertRedirect(route('login'));

        // Role lain tidak diizinkan mengakses endpoint administrator
        foreach ([$hubin, $guru, $siswa] as $otherUser) {
            $this->actingAs($otherUser)->get('/administrator/sessions')->assertRedirect();
            $this->actingAs($otherUser)->get('/administrator/users')->assertRedirect();
            $this->actingAs($otherUser)->postJson('/administrator/sessions/revoke', ['session_ref' => str_repeat('a', 64)])->assertRedirect();
            $this->actingAs($otherUser)->putJson("/administrator/users/{$siswa->id}", ['name' => 'Ubah'])->assertRedirect();
            $this->actingAs($otherUser)->deleteJson("/administrator/users/{$siswa->id}")->assertRedirect();
            $this->actingAs($otherUser)->postJson("/administrator/users/{$siswa->id}/reset-link")->assertRedirect();
        }

        // Administrator dapat mengakses dashboard & kedua menu
        $this->actingAs($admin)->get('/dashboard/administrator')
            ->assertOk()
            ->assertSee('Manajemen Cache &amp; Session', false)
            ->assertSee('Manajemen User', false);

        $this->actingAs($admin)->get('/administrator/sessions')->assertOk();
        $this->actingAs($admin)->get('/administrator/users')->assertOk();
    }

    public function test_administrator_can_list_sessions_force_logout_user_and_trigger_expired_alert(): void
    {
        $admin = $this->createUser('administrator', 'ADM002', 'adm2@webpkl.test', 'Admin Dua');
        $student = $this->createUser('siswa', 'SIS002', 'sis2@webpkl.test', 'Budi Siswa');

        // Buat file sesi nyata untuk admin dan siswa pada direktori sesi terisolasi
        $adminSessionId = Str::random(40);
        $studentSessionId = Str::random(40);
        $this->writeMockFileSession($adminSessionId, $admin->id);
        $this->writeMockFileSession($studentSessionId, $student->id);

        /** @var AdminSessionManagementService $sessionService */
        $sessionService = app(AdminSessionManagementService::class);
        $sessions = $sessionService->listActiveSessions($adminSessionId);

        $this->assertCount(2, $sessions);
        $adminEntry = $sessions->firstWhere('user_id', $admin->id);
        $studentEntry = $sessions->firstWhere('user_id', $student->id);
        $this->assertNotNull($adminEntry);
        $this->assertNotNull($studentEntry);
        $this->assertTrue($adminEntry['is_current_session']);
        $this->assertFalse($studentEntry['is_current_session']);

        // Sesi Administrator saat ini tidak boleh dihapus tanpa konfirmasi eksplisit
        $this->actingAs($admin)
            ->withSession(['_token' => 'test'])
            ->withoutExceptionHandling();
        $sessionService->revokeSessionByRef($studentEntry['session_ref'], $adminSessionId, false);

        // File sesi siswa sudah terhapus dan diblokir di service
        $this->assertFileDoesNotExist($this->tempSessionDir.DIRECTORY_SEPARATOR.$studentSessionId);
        $this->assertTrue($sessionService->isSessionRevoked($studentSessionId));

        // Autentikasi melalui cookie sesi file nyata milik Administrator agar is_current_session terbaca
        $currentList = $this->withCredentials()
            ->withCookie(config('session.cookie'), $adminSessionId)
            ->getJson('/administrator/sessions');
        $currentList->assertOk();
        $selfEntry = collect($currentList->json('data'))->firstWhere('is_current_session', true);
        $this->assertNotNull($selfEntry);
        $selfRef = $selfEntry['session_ref'];

        $this->withCredentials()
            ->withCookie(config('session.cookie'), $adminSessionId)
            ->postJson('/administrator/sessions/revoke', [
                'session_ref' => $selfRef,
                'confirm_self_logout' => false,
            ])
            ->assertStatus(422)
            ->assertJsonPath('requires_self_confirmation', true);

        // Bersihkan cache aplikasi tidak boleh menghapus blokir sesi yang telah dicabut
        $this->actingAs($admin)
            ->postJson('/administrator/cache/clear')
            ->assertOk();
        $this->assertTrue($sessionService->isSessionRevoked($studentSessionId));

        // Simulasikan pengguna siswa mengakses halaman berikutnya dengan sesi yang telah dihentikan
        Auth::guard('web')->logout();
        $middleware = app(VerifyRevokedSession::class);
        $request = \Illuminate\Http\Request::create('/dashboard/siswa', 'GET');
        $store = $this->app['session']->driver();
        $store->setId($studentSessionId);
        $request->setLaravelSession($store);

        $revokedResp = $middleware->handle($request, fn () => response('SHOULD_NOT_PASS', 200));
        $this->assertSame(302, $revokedResp->getStatusCode());
        $this->assertSame(route('login'), $revokedResp->headers->get('Location'));
        $this->assertSame(
            'Sesi anda telah berakhir, silahkan login kembali',
            $request->session()->get('session_expired_alert')
        );
        // Session ID sudah dirotasi dan tidak sama dengan ID lama yang diblokir
        $this->assertNotSame($studentSessionId, $request->session()->getId());

        // Permintaan AJAX dengan sesi dicabut mendapat 401 + pesan yang sama
        $ajaxRequest = \Illuminate\Http\Request::create('/siswa/help-center/tickets', 'GET');
        $ajaxRequest->headers->set('Accept', 'application/json');
        $ajaxStore = $this->app['session']->driver();
        $ajaxStore->setId($studentSessionId);
        $ajaxRequest->setLaravelSession($ajaxStore);
        $ajaxResp = $middleware->handle($ajaxRequest, fn () => response('SHOULD_NOT_PASS', 200));
        $this->assertSame(401, $ajaxResp->getStatusCode());
        $this->assertStringContainsString('Sesi anda telah berakhir, silahkan login kembali', $ajaxResp->getContent());

        // Driver database juga bekerja konsisten untuk daftar & force logout
        config()->set('session.driver', 'database');
        $dbSessId = Str::random(40);
        DB::table('sessions')->insert([
            'id' => $dbSessId,
            'user_id' => $student->id,
            'ip_address' => '127.0.0.1',
            'user_agent' => 'PHPUnit-Browser',
            'payload' => base64_encode(serialize([Auth::guard('web')->getName() => $student->id])),
            'last_activity' => now()->timestamp,
        ]);

        $dbList = $sessionService->listActiveSessions('other-id');
        $this->assertCount(1, $dbList);
        $sessionService->revokeSessionByRef($dbList->first()['session_ref'], 'other-id', false);
        $this->assertDatabaseMissing('sessions', ['id' => $dbSessId]);
        $this->assertTrue($sessionService->isSessionRevoked($dbSessId));
    }

    public function test_administrator_user_management_edit_delete_protection_and_one_time_reset_link(): void
    {
        $admin = $this->createUser('administrator', 'ADM100', 'adm100@webpkl.test', 'Admin Utama');
        $kepsek = $this->createUser('kepsek', 'KSK100', 'kepsek@webpkl.test', 'Kepala Sekolah');
        $hubin = $this->createUser('hubin', 'HUB100', 'hubin100@webpkl.test', 'Koordinator Hubin');
        $alumni = $this->createUser('siswa', 'ALU100', 'alumni@webpkl.test', 'Alumni Lama', 'alumni');

        $targetStudent = $this->createUser('siswa', 'SIS101', 'sis101@webpkl.test', 'Siti Pelajar');
        $otherStudent = $this->createUser('siswa', 'SIS102', 'sis102@webpkl.test', 'Rudi Pelajar');

        // Buat tambahan user aktif untuk menguji pagination (> 15 baris)
        for ($i = 1; $i <= 14; $i++) {
            $this->createUser('siswa', 'PG'.str_pad((string) $i, 3, '0', STR_PAD_LEFT), "pg{$i}@webpkl.test", "Siswa Page {$i}");
        }

        // Tabel hanya menampilkan status aktif, mendukung pencarian & pagination
        $page1 = $this->actingAs($admin)->get('/administrator/users');
        $page1->assertOk()
            ->assertDontSee('Alumni Lama');

        $page2 = $this->actingAs($admin)->get('/administrator/users?page=2');
        $page2->assertOk();

        $searchRes = $this->actingAs($admin)->get('/administrator/users?q=SIS101');
        $searchRes->assertOk()
            ->assertSee('Siti Pelajar')
            ->assertDontSee('Rudi Pelajar');

        // Edit hanya mengubah field yang diizinkan (name, nip, email) dan tidak mengubah role/password
        $originalPasswordHash = $targetStudent->password;
        $this->actingAs($admin)
            ->putJson("/administrator/users/{$targetStudent->id}", [
                'name' => 'Siti Pelajar Baru',
                'nip' => 'SIS101-REV',
                'email' => 'siti.baru@webpkl.test',
                'role' => 'administrator', // harus diabaikan
                'password' => 'hacked123', // harus diabaikan
            ])
            ->assertOk()
            ->assertJsonPath('data.role', 'siswa')
            ->assertJsonPath('data.name', 'Siti Pelajar Baru');

        $targetStudent->refresh();
        $this->assertSame('siswa', $targetStudent->role);
        $this->assertSame($originalPasswordHash, $targetStudent->password);

        // Perlindungan hapus akun sendiri dan akun penting (administrator, kepsek, hubin)
        $this->actingAs($admin)->deleteJson("/administrator/users/{$admin->id}")->assertStatus(422);
        $this->actingAs($admin)->deleteJson("/administrator/users/{$kepsek->id}")->assertStatus(422);
        $this->actingAs($admin)->deleteJson("/administrator/users/{$hubin->id}")->assertStatus(422);

        // Akun biasa (non-proteksi) dapat dihapus
        $this->actingAs($admin)->deleteJson("/administrator/users/{$otherStudent->id}")->assertOk();
        $this->assertDatabaseMissing('users', ['id' => $otherStudent->id]);

        // Generate link reset password untuk Siti Pelajar
        $linkResp = $this->actingAs($admin)->postJson("/administrator/users/{$targetStudent->id}/reset-link");
        $linkResp->assertOk();
        $resetUrl = (string) $linkResp->json('data.reset_url');
        $this->assertNotSame('', $resetUrl);
        $this->assertStringNotContainsString('password-awal', json_encode($linkResp->json()));

        // Ambil token & uid dari link
        $parsed = parse_url($resetUrl);
        parse_str($parsed['query'] ?? '', $query);
        $token = basename((string) ($parsed['path'] ?? ''));
        $uid = (int) ($query['uid'] ?? 0);
        $this->assertSame((int) $targetStudent->id, $uid);

        // Link tidak boleh dipakai untuk akun user lain
        $this->get("/reset-password/link/{$token}?uid={$admin->id}")->assertStatus(410);

        // Target user membuka link tanpa login -> tampil form buat password baru
        auth()->logout();
        $this->flushSession();

        $this->get($resetUrl)
            ->assertOk()
            ->assertSee('Buat Password Baru')
            ->assertSee('Siti Pelajar Baru');

        // Submit password baru -> diarahkan ke login dengan konfirmasi & password berubah
        $submitRes = $this->post('/reset-password/link', [
            'uid' => $uid,
            'token' => $token,
            'password' => 'PasswordBaruAman99',
            'password_confirmation' => 'PasswordBaruAman99',
        ]);

        $submitRes->assertRedirect(route('login'))
            ->assertSessionHas('success_alert');

        $targetStudent->refresh();
        $this->assertTrue(Hash::check('PasswordBaruAman99', $targetStudent->password));

        // Link hanya berlaku satu kali -> dibuka atau dikirim ulang ditolak
        $this->get($resetUrl)->assertStatus(410);
        $this->post('/reset-password/link', [
            'uid' => $uid,
            'token' => $token,
            'password' => 'CobaUlang123',
            'password_confirmation' => 'CobaUlang123',
        ])->assertRedirect();
        $this->assertFalse(Hash::check('CobaUlang123', $targetStudent->fresh()->password));
    }

    private function createUser(
        string $role,
        string $nip,
        string $email,
        string $name,
        string $status = 'aktif'
    ): User {
        $user = new User();
        $user->name = $name;
        $user->nip = $nip;
        $user->email = $email;
        $user->role = $role;
        $user->status = $status;
        $user->password = Hash::make('password-awal');
        $user->save();

        return $user;
    }

    private function writeMockFileSession(string $sessionId, int $userId): void
    {
        $payload = serialize([
            '_token' => Str::random(40),
            Auth::guard('web')->getName() => $userId,
        ]);

        file_put_contents($this->tempSessionDir.DIRECTORY_SEPARATOR.$sessionId, $payload);
    }
}
