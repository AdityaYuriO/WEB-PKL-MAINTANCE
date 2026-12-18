<?php

namespace Tests\Feature;

use App\Console\Commands\CleanupHelpCenterMediaCommand;
use App\Models\HelpCsAgent;
use App\Models\HelpMessage;
use App\Models\HelpTicket;
use App\Models\User;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class HelpCenterMediaAndMessagesTest extends TestCase
{
    private const TEST_BOT_TOKEN = '999999999:AAFakeTelegramBotTokenForMediaTest123';

    protected function setUp(): void
    {
        parent::setUp();

        config()->set('database.default', 'sqlite');
        config()->set('database.connections.sqlite.database', ':memory:');
        config()->set('database.connections.sqlite.foreign_key_constraints', true);

        DB::purge('sqlite');
        DB::reconnect('sqlite');

        foreach ([
            'notifications',
            'help_telegram_logs',
            'help_messages',
            'help_tickets',
            'help_cs_agents',
            'help_faqs',
            'users',
        ] as $table) {
            Schema::connection('sqlite')->dropIfExists($table);
        }

        Schema::connection('sqlite')->create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('nip')->nullable();
            $table->string('email')->unique();
            $table->string('password');
            $table->string('role')->default('siswa');
            $table->string('status')->default('aktif');
            $table->timestamps();
        });

        Schema::connection('sqlite')->create('help_cs_agents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('name', 120);
            $table->string('telegram_chat_id', 64)->nullable()->unique();
            $table->string('telegram_username', 100)->nullable();
            $table->boolean('is_active')->default(true);
            $table->enum('availability_status', ['online', 'busy', 'offline'])->default('offline');
            $table->string('verification_code', 32)->nullable()->unique();
            $table->timestamp('verification_expires_at')->nullable();
            $table->timestamp('telegram_verified_at')->nullable();
            $table->timestamp('last_active_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::connection('sqlite')->create('help_tickets', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_number', 40)->unique();
            $table->foreignId('student_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('student_name', 255)->nullable();
            $table->string('student_nip', 255)->nullable();
            $table->string('student_email', 255)->nullable();
            $table->foreignId('assigned_cs_id')->nullable()->constrained('help_cs_agents')->nullOnDelete();
            $table->string('subject', 180);
            $table->string('category', 80);
            $table->enum('status', ['open', 'waiting_cs', 'in_progress', 'waiting_student', 'resolved', 'closed'])->default('open');
            $table->timestamp('last_message_at')->nullable();
            $table->timestamp('resolved_at')->nullable();
            $table->timestamp('closed_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::connection('sqlite')->create('help_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ticket_id')->constrained('help_tickets')->cascadeOnDelete();
            $table->enum('sender_type', ['student', 'cs', 'system']);
            $table->foreignId('sender_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('sender_cs_id')->nullable()->constrained('help_cs_agents')->nullOnDelete();
            $table->string('sender_name', 255)->nullable();
            $table->enum('source', ['web', 'telegram', 'system'])->default('web');
            $table->text('message')->nullable();
            $table->enum('message_type', ['text', 'image', 'file', 'system'])->default('text');
            $table->string('attachment_path', 255)->nullable();
            $table->string('attachment_name', 180)->nullable();
            $table->string('attachment_mime', 100)->nullable();
            $table->unsignedBigInteger('attachment_size')->nullable();
            $table->string('telegram_chat_id', 64)->nullable();
            $table->unsignedBigInteger('telegram_message_id')->nullable();
            $table->enum('delivery_status', ['pending', 'sent', 'delivered', 'read', 'failed'])->default('sent');
            $table->timestamp('sent_at')->nullable();
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });

        // Jalankan migration media & state pesan baru pada skema pengujian
        $migration = require database_path('migrations/2026_12_16_153000_add_media_and_message_state_to_help_messages_table.php');
        $migration->up();

        Schema::connection('sqlite')->create('notifications', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('type');
            $table->morphs('notifiable');
            $table->text('data');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });

        Storage::fake('local');
        config()->set('services.telegram.bot_token', self::TEST_BOT_TOKEN);
        config()->set('services.telegram.bot_username', 'tatariksakone_bot');
        config()->set('services.telegram.api_base_url', 'https://api.telegram.org');
        config()->set('services.telegram.timeout', 5);
        config()->set('app.key', config('app.key') ?: 'base64:'.base64_encode(str_repeat('b', 32)));
    }

    private function makeUser(string $role, string $email, string $name = 'User Test'): User
    {
        return User::create([
            'name' => $name,
            'nip' => $role === 'siswa' ? '2025001' : '1988001',
            'email' => $email,
            'password' => bcrypt('password123'),
            'role' => $role,
            'status' => 'aktif',
        ]);
    }

    private function makeAgent(User $user, string $displayName, ?string $chatId = null): HelpCsAgent
    {
        return HelpCsAgent::create([
            'user_id' => $user->id,
            'name' => $displayName,
            'telegram_chat_id' => $chatId,
            'telegram_username' => $chatId ? 'agent_tg' : null,
            'is_active' => true,
            'availability_status' => 'online',
            'telegram_verified_at' => $chatId ? now() : null,
            'last_active_at' => now(),
        ]);
    }

    private function makeWebpUpload(string $filename = 'foto.webp'): UploadedFile
    {
        $tmp = tempnam(sys_get_temp_dir(), 'hc_webp_');
        $img = imagecreatetruecolor(24, 24);
        $bg = imagecolorallocate($img, 37, 99, 235);
        imagefill($img, 0, 0, $bg);
        imagewebp($img, $tmp, 80);
        imagedestroy($img);

        return new UploadedFile($tmp, $filename, 'image/webp', null, true);
    }

    public function test_siswa_cs_and_public_can_upload_valid_photos_and_enforce_media_authorization(): void
    {
        Http::fake([
            'https://api.telegram.org/*' => Http::response([
                'ok' => true,
                'result' => ['message_id' => 501],
            ], 200),
        ]);

        $student1 = $this->makeUser('siswa', 'siswa1@test.local', 'Siswa Satu');
        $student2 = $this->makeUser('siswa', 'siswa2@test.local', 'Siswa Dua');
        $csUser = $this->makeUser('guru', 'cs1@test.local', 'CS Guru');
        $csAgent = $this->makeAgent($csUser, 'Agen Pertama', '900111222');

        $ticket = HelpTicket::create([
            'ticket_number' => 'TKT-MEDIA-001',
            'student_id' => $student1->id,
            'student_name' => $student1->name,
            'student_nip' => $student1->nip,
            'student_email' => $student1->email,
            'assigned_cs_id' => $csAgent->id,
            'subject' => 'Kendala lampiran foto',
            'category' => 'Teknis',
            'status' => 'in_progress',
            'last_message_at' => now(),
        ]);

        // 1. Siswa mengirim foto WebP tanpa teks (caption opsional)
        $webp = $this->makeWebpUpload('kendala.webp');
        $stuResp = $this->actingAs($student1)->postJson(
            route('siswa.help-center.tickets.messages.store', ['id' => $ticket->id]),
            ['photo' => $webp]
        );
        $stuResp->assertCreated()
            ->assertJsonPath('ok', true)
            ->assertJsonPath('data.message.message_type', 'image')
            ->assertJsonPath('data.message.attachment.mime', 'image/webp');

        $stuMessageId = (int) $stuResp->json('data.message.id');
        $stuMessage = HelpMessage::query()->findOrFail($stuMessageId);
        Storage::disk('local')->assertExists($stuMessage->attachment_path);

        // Pastikan sendPhoto dikirim ke Telegram API untuk CS terverifikasi
        Http::assertSent(fn ($req) => str_contains($req->url(), '/sendPhoto'));

        // Pemilik & CS bertugas boleh membaca media; siswa lain ditolak (403)
        $this->actingAs($student1)
            ->get(route('siswa.help-center.messages.media', ['messageId' => $stuMessageId]))
            ->assertOk();
        $this->actingAs($csUser)
            ->get(route('cs.help-center.messages.media', ['messageId' => $stuMessageId]))
            ->assertOk();
        $this->actingAs($student2)
            ->get(route('siswa.help-center.messages.media', ['messageId' => $stuMessageId]))
            ->assertForbidden();

        // 2. Tolak berkas non-gambar meski ekstensi atau MIME dipalsukan
        $spoofed = UploadedFile::fake()->createWithContent('fake.jpg', "<?php echo 'x'; ?>");
        $this->actingAs($student1)->postJson(
            route('siswa.help-center.tickets.messages.store', ['id' => $ticket->id]),
            ['photo' => $spoofed]
        )->assertStatus(422);

        // 3. Agent CS mengirim foto JPEG + keterangan teks
        $jpg = UploadedFile::fake()->image('panduan.jpg', 40, 40);
        $csResp = $this->actingAs($csUser)->postJson(
            route('cs.help-center.tickets.messages.store', ['id' => $ticket->id]),
            ['photo' => $jpg, 'message' => 'Silakan ikuti gambar ini']
        );
        $csResp->assertCreated()
            ->assertJsonPath('data.message.message_type', 'image')
            ->assertJsonPath('data.message.message', 'Silakan ikuti gambar ini')
            ->assertJsonPath('data.message.attachment.mime', 'image/jpeg');

        // 4. Support Public (Anonim) mengirim foto PNG sebagai tamu non-login
        auth()->guard()->logout();
        $png = UploadedFile::fake()->image('error-login.png', 32, 32);
        $pubCreate = $this->postJson(route('public.help-center.tickets.store'), [
            'category' => 'Akun',
            'subject' => 'Tidak bisa masuk login',
            'message' => 'Mohon bantuan login',
            'anonymous_session_id' => 'anon_sess_media_test_0001',
        ]);
        $pubCreate->assertCreated();
        $pubTicketId = (int) $pubCreate->json('data.ticket.id');
        $pubToken = (string) $pubCreate->json('data.access_token');

        $pubUpload = $this->withHeaders([
            'X-Help-Anonymous-Session' => 'anon_sess_media_test_0001',
            'X-Help-Anonymous-Token' => $pubToken,
        ])->postJson(route('public.help-center.tickets.messages.store', ['id' => $pubTicketId]), [
            'photo' => $png,
            'message' => 'Screenshot error login',
        ]);
        $pubUpload->assertCreated()
            ->assertJsonPath('data.message.message_type', 'image')
            ->assertJsonPath('data.message.attachment.mime', 'image/png');

        $pubMediaUrl = (string) $pubUpload->json('data.message.attachment.url');
        $this->assertStringStartsWith('/', $pubMediaUrl);
        $mediaResp = $this->get($pubMediaUrl);
        $mediaResp->assertOk();
        $this->assertFalse(str_starts_with((string) file_get_contents(base_path('routes/web.php')), "\n"));
    }

    public function test_scheduled_cleanup_retains_media_before_48_hours_and_purges_at_or_after_48_hours(): void
    {
        $student = $this->makeUser('siswa', 'siswa.purge@test.local', 'Siswa Retensi');
        $ticket = HelpTicket::create([
            'ticket_number' => 'TKT-PURGE-001',
            'student_id' => $student->id,
            'student_name' => $student->name,
            'subject' => 'Retensi foto 48 jam',
            'category' => 'Teknis',
            'status' => 'in_progress',
            'last_message_at' => now(),
        ]);

        // Simpan dua foto: satu berumur 47 jam (harus dipertahankan), satu berumur 49 jam (harus dihapus)
        $freshPath = 'help_center_media/2026/12/fresh-photo.jpg';
        $expiredPath = 'help_center_media/2026/12/expired-photo.jpg';
        Storage::disk('local')->put($freshPath, 'fresh-binary');
        Storage::disk('local')->put($expiredPath, 'expired-binary');

        $freshMsg = HelpMessage::create([
            'ticket_id' => $ticket->id,
            'sender_type' => 'student',
            'sender_user_id' => $student->id,
            'sender_name' => $student->name,
            'source' => 'web',
            'message' => 'Foto belum 48 jam',
            'message_type' => 'image',
            'attachment_path' => $freshPath,
            'attachment_name' => 'fresh.jpg',
            'attachment_mime' => 'image/jpeg',
            'attachment_size' => 12,
            'attachment_expires_at' => now()->addHour(), // baru 47 jam berlalu
            'delivery_status' => 'sent',
            'sent_at' => now()->subHours(47),
        ]);

        $expiredMsg = HelpMessage::create([
            'ticket_id' => $ticket->id,
            'sender_type' => 'student',
            'sender_user_id' => $student->id,
            'sender_name' => $student->name,
            'source' => 'web',
            'message' => 'Foto lebih dari 48 jam',
            'message_type' => 'image',
            'attachment_path' => $expiredPath,
            'attachment_name' => 'expired.jpg',
            'attachment_mime' => 'image/jpeg',
            'attachment_size' => 14,
            'attachment_expires_at' => now()->subHour(), // 49 jam berlalu
            'delivery_status' => 'sent',
            'sent_at' => now()->subHours(49),
        ]);

        // Verifikasi scheduler terdaftar hourly
        $schedule = app(Schedule::class);
        $hasMediaCleanupJob = collect($schedule->events())
            ->contains(fn ($event) => str_contains((string) $event->command, 'help-center:cleanup-media'));
        $this->assertTrue($hasMediaCleanupJob);

        $exitCode = Artisan::call('help-center:cleanup-media');
        $this->assertSame(CleanupHelpCenterMediaCommand::SUCCESS, $exitCode);

        // Foto < 48 jam tetap utuh dan bisa diakses
        Storage::disk('local')->assertExists($freshPath);
        $freshMsg->refresh();
        $this->assertSame($freshPath, $freshMsg->attachment_path);

        // Foto >= 48 jam terhapus dari disk + metadata dibersihkan, namun teks percakapan tetap aman
        Storage::disk('local')->assertMissing($expiredPath);
        $expiredMsg->refresh();
        $this->assertNull($expiredMsg->attachment_path);
        $this->assertNull($expiredMsg->attachment_name);
        $this->assertNull($expiredMsg->attachment_mime);
        $this->assertNull($expiredMsg->attachment_size);
        $this->assertNull($expiredMsg->attachment_expires_at);
        $this->assertSame('Foto lebih dari 48 jam', $expiredMsg->message);
        $this->assertSame('text', $expiredMsg->message_type);

        $this->actingAs($student)
            ->get(route('siswa.help-center.messages.media', ['messageId' => $expiredMsg->id]))
            ->assertNotFound();
    }

    public function test_cs_agent_can_edit_own_message_and_authorization_blocks_others(): void
    {
        $student = $this->makeUser('siswa', 'siswa.edit@test.local', 'Siswa Edit');
        $cs1User = $this->makeUser('guru', 'cs1.edit@test.local', 'CS Satu');
        $cs2User = $this->makeUser('guru', 'cs2.edit@test.local', 'CS Dua');
        $hubinUser = $this->makeUser('hubin', 'hubin.edit@test.local', 'Hubin');

        $cs1Agent = $this->makeAgent($cs1User, 'CS Satu');
        $this->makeAgent($cs2User, 'CS Dua');

        $ticket = HelpTicket::create([
            'ticket_number' => 'TKT-EDIT-001',
            'student_id' => $student->id,
            'student_name' => $student->name,
            'assigned_cs_id' => $cs1Agent->id,
            'subject' => 'Uji edit pesan',
            'category' => 'Akun',
            'status' => 'waiting_student',
            'last_message_at' => now(),
        ]);

        $stuMsg = HelpMessage::create([
            'ticket_id' => $ticket->id,
            'sender_type' => 'student',
            'sender_user_id' => $student->id,
            'sender_name' => $student->name,
            'source' => 'web',
            'message' => 'Pesan asli siswa',
            'message_type' => 'text',
            'delivery_status' => 'sent',
            'sent_at' => now()->subMinute(),
        ]);

        $csMsg = HelpMessage::create([
            'ticket_id' => $ticket->id,
            'sender_type' => 'cs',
            'sender_user_id' => $cs1User->id,
            'sender_cs_id' => $cs1Agent->id,
            'sender_name' => $cs1Agent->name,
            'source' => 'web',
            'message' => 'Balasan awal CS',
            'message_type' => 'text',
            'delivery_status' => 'sent',
            'sent_at' => now(),
        ]);

        // CS pemilik dapat mengedit pesannya
        $editResp = $this->actingAs($cs1User)->patchJson(
            route('cs.help-center.tickets.messages.update', ['id' => $ticket->id, 'messageId' => $csMsg->id]),
            ['message' => 'Balasan CS yang diperbaiki']
        );
        $editResp->assertOk()
            ->assertJsonPath('data.message.message', 'Balasan CS yang diperbaiki')
            ->assertJsonPath('data.message.is_edited', true);
        $this->assertNotNull($csMsg->fresh()->edited_at);

        // Penanda Diedit dan isi terbaru terlihat saat siswa membaca detail tiket
        $this->actingAs($student)
            ->getJson(route('siswa.help-center.tickets.show', ['id' => $ticket->id]))
            ->assertOk()
            ->assertJsonPath('data.messages.1.message', 'Balasan CS yang diperbaiki')
            ->assertJsonPath('data.messages.1.is_edited', true);

        // CS tidak boleh mengedit pesan milik siswa
        $this->actingAs($cs1User)->patchJson(
            route('cs.help-center.tickets.messages.update', ['id' => $ticket->id, 'messageId' => $stuMsg->id]),
            ['message' => 'Coba ubah pesan siswa']
        )->assertForbidden();

        // CS lain & Hubin non-owner tidak boleh mengedit pesan CS Satu
        $this->actingAs($cs2User)->patchJson(
            route('cs.help-center.tickets.messages.update', ['id' => $ticket->id, 'messageId' => $csMsg->id]),
            ['message' => 'Edit lintas agen']
        )->assertForbidden();
        $this->actingAs($hubinUser)->patchJson(
            route('cs.help-center.tickets.messages.update', ['id' => $ticket->id, 'messageId' => $csMsg->id]),
            ['message' => 'Edit dari hubin']
        )->assertForbidden();
    }

    public function test_actors_can_delete_only_own_messages_and_unread_count_excludes_deleted_messages(): void
    {
        $student1 = $this->makeUser('siswa', 'siswa1.del@test.local', 'Siswa Hapus 1');
        $student2 = $this->makeUser('siswa', 'siswa2.del@test.local', 'Siswa Hapus 2');
        $cs1User = $this->makeUser('guru', 'cs1.del@test.local', 'CS Hapus 1');
        $cs2User = $this->makeUser('guru', 'cs2.del@test.local', 'CS Hapus 2');
        $cs1Agent = $this->makeAgent($cs1User, 'Agen Hapus 1');
        $this->makeAgent($cs2User, 'Agen Hapus 2');

        $ticket = HelpTicket::create([
            'ticket_number' => 'TKT-DEL-001',
            'student_id' => $student1->id,
            'student_name' => $student1->name,
            'assigned_cs_id' => $cs1Agent->id,
            'subject' => 'Uji hapus pesan',
            'category' => 'Teknis',
            'status' => 'waiting_student',
            'last_message_at' => now(),
        ]);

        Storage::disk('local')->put('help_center_media/2026/12/to-delete.jpg', 'image-bytes');

        $stuMsg = HelpMessage::create([
            'ticket_id' => $ticket->id,
            'sender_type' => 'student',
            'sender_user_id' => $student1->id,
            'sender_name' => $student1->name,
            'source' => 'web',
            'message' => 'Pesan siswa yang akan dihapus',
            'message_type' => 'image',
            'attachment_path' => 'help_center_media/2026/12/to-delete.jpg',
            'attachment_name' => 'hapus.jpg',
            'attachment_mime' => 'image/jpeg',
            'attachment_size' => 11,
            'attachment_expires_at' => now()->addHours(48),
            'delivery_status' => 'sent',
            'sent_at' => now()->subMinute(),
        ]);

        $csMsg = HelpMessage::create([
            'ticket_id' => $ticket->id,
            'sender_type' => 'cs',
            'sender_user_id' => $cs1User->id,
            'sender_cs_id' => $cs1Agent->id,
            'sender_name' => $cs1Agent->name,
            'source' => 'web',
            'message' => 'Balasan CS yang akan dibatalkan',
            'message_type' => 'text',
            'delivery_status' => 'sent',
            'sent_at' => now(),
            'read_at' => null,
        ]);

        // Siswa lain & CS lain ditolak saat mencoba menghapus pesan
        $this->actingAs($student2)->deleteJson(
            route('siswa.help-center.tickets.messages.destroy', ['id' => $ticket->id, 'messageId' => $stuMsg->id])
        )->assertForbidden();
        $this->actingAs($cs2User)->deleteJson(
            route('cs.help-center.tickets.messages.destroy', ['id' => $ticket->id, 'messageId' => $csMsg->id])
        )->assertForbidden();
        $this->actingAs($student1)->deleteJson(
            route('siswa.help-center.tickets.messages.destroy', ['id' => $ticket->id, 'messageId' => $csMsg->id])
        )->assertForbidden();
        $this->actingAs($cs1User)->deleteJson(
            route('cs.help-center.tickets.messages.destroy', ['id' => $ticket->id, 'messageId' => $stuMsg->id])
        )->assertForbidden();

        // Siswa menghapus pesannya sendiri -> file fisik langsung bersih & status is_deleted = true
        $this->actingAs($student1)->deleteJson(
            route('siswa.help-center.tickets.messages.destroy', ['id' => $ticket->id, 'messageId' => $stuMsg->id])
        )->assertOk()
            ->assertJsonPath('data.message.is_deleted', true)
            ->assertJsonPath('data.message.message', null);
        Storage::disk('local')->assertMissing('help_center_media/2026/12/to-delete.jpg');

        // Sebelum pesan CS dihapus, siswa memiliki 1 pesan belum dibaca
        $this->actingAs($student1)->getJson(route('help-center.notifications.poll'))
            ->assertOk()
            ->assertJsonPath('data.help_center.unread_messages_count', 1);

        // CS membatalkan/menghapus pesannya sendiri (yang belum dibaca siswa) -> unread siswa harus kembali 0
        $this->actingAs($cs1User)->deleteJson(
            route('cs.help-center.tickets.messages.destroy', ['id' => $ticket->id, 'messageId' => $csMsg->id])
        )->assertOk()
            ->assertJsonPath('data.message.is_deleted', true)
            ->assertJsonPath('data.message.message', null);

        $pollUnread = $this->actingAs($student1)->getJson(route('help-center.notifications.poll'));
        $pollUnread->assertOk()
            ->assertJsonPath('data.help_center.unread_messages_count', 0);

        // Dukungan hapus pesan milik sendiri oleh Support Public (anonim) dengan validasi token
        auth()->guard()->logout();
        $pubCreate = $this->postJson(route('public.help-center.tickets.store'), [
            'category' => 'Umum',
            'subject' => 'Tiket publik hapus pesan',
            'message' => 'Pesan awal anonim',
            'anonymous_session_id' => 'anon_sess_delete_test_002',
        ]);
        $pubCreate->assertCreated();
        $pubTicketId = (int) $pubCreate->json('data.ticket.id');
        $pubToken = (string) $pubCreate->json('data.access_token');

        $pubDetail = $this->withHeaders([
            'X-Help-Anonymous-Session' => 'anon_sess_delete_test_002',
            'X-Help-Anonymous-Token' => $pubToken,
        ])->getJson(route('public.help-center.tickets.show', ['id' => $pubTicketId]));
        $pubDetail->assertOk();
        $pubFirstMsgId = (int) $pubDetail->json('data.messages.0.id');

        // Token salah -> 403
        $this->withHeaders([
            'X-Help-Anonymous-Session' => 'anon_sess_delete_test_002',
            'X-Help-Anonymous-Token' => str_repeat('0', 64),
        ])->deleteJson(route('public.help-center.tickets.messages.destroy', [
            'id' => $pubTicketId,
            'messageId' => $pubFirstMsgId,
        ]))->assertForbidden();

        // Token valid -> 200 & summary tiket menampilkan 'Pesan telah dihapus'
        $this->withHeaders([
            'X-Help-Anonymous-Session' => 'anon_sess_delete_test_002',
            'X-Help-Anonymous-Token' => $pubToken,
        ])->deleteJson(route('public.help-center.tickets.messages.destroy', [
            'id' => $pubTicketId,
            'messageId' => $pubFirstMsgId,
        ]))->assertOk()
            ->assertJsonPath('data.message.is_deleted', true)
            ->assertJsonPath('data.ticket.last_message.message', 'Pesan telah dihapus');
    }
}
