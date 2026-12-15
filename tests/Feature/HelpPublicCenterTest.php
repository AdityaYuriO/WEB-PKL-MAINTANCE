<?php

namespace Tests\Feature;

use App\Models\HelpCsAgent;
use App\Models\HelpFaq;
use App\Models\HelpMessage;
use App\Models\HelpTicket;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Client\Request as HttpClientRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class HelpPublicCenterTest extends TestCase
{
    private const TEST_WEBHOOK_SECRET = 'test-public-webhook-secret-123456';

    private const TEST_BOT_TOKEN = '999999999:AAFakeTelegramBotTokenForPublicTest123';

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

        Schema::connection('sqlite')->create('help_faqs', function (Blueprint $table) {
            $table->id();
            $table->string('question', 255);
            $table->text('answer');
            $table->string('category', 80);
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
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

        Schema::connection('sqlite')->create('help_telegram_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('telegram_update_id')->unique();
            $table->string('telegram_chat_id', 64)->nullable();
            $table->unsignedBigInteger('telegram_message_id')->nullable();
            $table->string('event_type', 50)->nullable();
            $table->longText('payload')->nullable();
            $table->foreignId('ticket_id')->nullable()->constrained('help_tickets')->nullOnDelete();
            $table->enum('processing_status', ['received', 'processed', 'ignored', 'failed'])->default('received');
            $table->text('error_message')->nullable();
            $table->timestamp('received_at')->useCurrent();
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();
        });

        Schema::connection('sqlite')->create('notifications', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('type');
            $table->morphs('notifiable');
            $table->text('data');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });

        config()->set('services.telegram.bot_token', self::TEST_BOT_TOKEN);
        config()->set('services.telegram.bot_username', 'tatariksakone_bot');
        config()->set('services.telegram.webhook_secret', self::TEST_WEBHOOK_SECRET);
        config()->set('services.telegram.api_base_url', 'https://api.telegram.org');
        config()->set('services.telegram.timeout', 5);
    }

    public function test_landing_and_login_pages_render_public_help_center_fab_without_auth(): void
    {
        $landing = $this->get('/PKL%20SMKN%201%20Kawali');
        $landing->assertOk()
            ->assertSee('id="hc-fab-root"', false)
            ->assertSee('hc-fab-public', false)
            ->assertSee('/bantuan?from=landing', false);

        $login = $this->get('/login');
        $login->assertOk()
            ->assertSee('id="hc-fab-root"', false)
            ->assertSee('hc-fab-public', false)
            ->assertSee('/bantuan?from=login', false);
    }

    public function test_guest_can_view_faqs_create_anonymous_ticket_and_chat_with_cs_and_telegram(): void
    {
        Http::fake([
            'https://api.telegram.org/*' => Http::sequence()
                ->push(['ok' => true, 'result' => ['message_id' => 9001]], 200)
                ->push(['ok' => true, 'result' => ['message_id' => 9002]], 200)
                ->push(['ok' => true, 'result' => ['message_id' => 9003]], 200),
        ]);

        HelpFaq::create([
            'question' => 'Bagaimana cara login?',
            'answer' => 'Gunakan NIS dan password dari sekolah.',
            'category' => 'Akun',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $csUser = User::create([
            'name' => 'Bu Siti CS',
            'email' => 'cs@webpkl.test',
            'password' => bcrypt('secret'),
            'role' => 'hubin',
            'status' => 'aktif',
        ]);

        $agent = HelpCsAgent::create([
            'user_id' => $csUser->id,
            'name' => 'CS Siti',
            'telegram_chat_id' => '55443322',
            'telegram_username' => 'cs_siti',
            'is_active' => true,
            'availability_status' => 'online',
            'telegram_verified_at' => now(),
        ]);

        // 1. Halaman publik & FAQ dapat diakses tanpa login
        $this->get('/bantuan?from=login')
            ->assertOk()
            ->assertSee('id="hc-stu-app"', false);

        $this->getJson('/bantuan/faqs')
            ->assertOk()
            ->assertJsonPath('data.0.question', 'Bagaimana cara login?');

        // 2. Pengunjung membuat tiket anonim tanpa identitas akun
        $createRes = $this->postJson('/bantuan/tickets', [
            'subject' => 'Lupa password akun PKL',
            'category' => 'Akun',
            'message' => 'Saya tidak bisa masuk di halaman login.',
        ]);

        $createRes->assertStatus(201)
            ->assertJsonPath('data.ticket.student_name', 'Anonim')
            ->assertJsonPath('data.ticket.student_nip', null)
            ->assertJsonPath('data.ticket.student_email', null)
            ->assertJsonPath('data.initial_message.sender_name', 'Anonim');

        $ticketId = (int) $createRes->json('data.ticket.id');
        $ticket = HelpTicket::findOrFail($ticketId);
        $this->assertNull($ticket->student_id);
        $this->assertSame('Anonim', $ticket->student_name);
        $this->assertSame($agent->id, $ticket->assigned_cs_id);

        // Telegram CS menerima notifikasi dengan label Siswa: Anonim
        Http::assertSent(function (HttpClientRequest $req) {
            return $req['chat_id'] === '55443322'
                && str_contains($req['text'], 'Siswa: Anonim')
                && str_contains($req['text'], 'Lupa password akun PKL');
        });

        // 3. CS dapat melihat dan membalas tiket anonim melalui Panel CS WebPKL
        $csPanelRes = $this->actingAs($csUser)->getJson("/hubin/help-center/tickets/{$ticketId}");
        $csPanelRes->assertOk()
            ->assertJsonPath('data.ticket.student_name', 'Anonim');

        $csReplyRes = $this->actingAs($csUser)->postJson("/cs/help-center/tickets/{$ticketId}/messages", [
            'message' => 'Silakan hubungi wali kelas untuk reset kata sandi.',
        ]);
        $csReplyRes->assertStatus(201);

        // 4. CS juga dapat membalas via Reply Telegram ke tiket anonim
        $this->withHeaders([
            'X-Telegram-Bot-Api-Secret-Token' => self::TEST_WEBHOOK_SECRET,
        ])->postJson('/api/help-center/telegram/webhook', [
            'update_id' => 88101,
            'message' => [
                'message_id' => 88201,
                'date' => time(),
                'chat' => ['id' => 55443322, 'type' => 'private'],
                'from' => ['id' => 55443322, 'is_bot' => false, 'first_name' => 'Siti'],
                'reply_to_message' => [
                    'message_id' => 9001,
                    'text' => 'Ticket notification',
                ],
                'text' => 'Atau datang ke ruang Hubin jam kerja.',
            ],
        ])->assertOk()->assertJsonPath('status', 'ticket_reply_recorded');

        // 5. Polling daftar tiket anonim menampilkan jumlah pesan CS belum dibaca = 2
        $this->getJson('/bantuan/tickets')
            ->assertOk()
            ->assertJsonPath('data.0.unread_messages_count', 2)
            ->assertJsonPath('meta.unread_messages_count', 2);

        // Halaman detail tiket publik juga dapat dibuka langsung oleh sesi yang sama
        $this->get("/bantuan/tiket/{$ticketId}")
            ->assertOk()
            ->assertSee('id="hc-stu-app"', false);

        // Membuka percakapan menampilkan seluruh balasan & menandai telah dibaca
        $showRes = $this->getJson("/bantuan/tickets/{$ticketId}");
        $showRes->assertOk()
            ->assertJsonPath('data.ticket.unread_messages_count', 0)
            ->assertJsonPath('meta.unread_messages_count', 0)
            ->assertJsonCount(3, 'data.messages');

        // 6. Pengunjung anonim dapat mengirim balasan lanjutan sebagai "Anonim"
        $replyRes = $this->postJson("/bantuan/tickets/{$ticketId}/messages", [
            'message' => 'Baik, terima kasih informasinya.',
        ]);
        $replyRes->assertStatus(201)
            ->assertJsonPath('data.message.sender_name', 'Anonim');

        $latestMessage = HelpMessage::query()->where('ticket_id', $ticketId)->latest('id')->firstOrFail();
        $this->assertNull($latestMessage->sender_user_id);
        $this->assertSame('Anonim', $latestMessage->sender_name);

        // 7. CS menutup tiket anonim -> ditolak untuk balasan baru & tampil di filter status closed
        $this->actingAs($csUser)
            ->patchJson("/cs/help-center/tickets/{$ticketId}/status", ['status' => 'closed'])
            ->assertOk()
            ->assertJsonPath('data.ticket.status', 'closed');

        $this->postJson("/bantuan/tickets/{$ticketId}/messages", ['message' => 'Masih bisa?'])
            ->assertStatus(422);

        $this->getJson('/bantuan/tickets?status=closed')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $ticketId);
    }

    public function test_authenticated_student_endpoints_remain_protected_and_isolated(): void
    {
        $this->getJson('/siswa/help-center/faqs')->assertStatus(401);
        $this->getJson('/siswa/help-center/tickets')->assertStatus(401);

        HelpFaq::create([
            'question' => 'Pertanyaan Siswa',
            'answer' => 'Jawaban Siswa',
            'category' => 'Umum',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $student = User::create([
            'name' => 'Budi Siswa',
            'nip' => '987654',
            'email' => 'budi@webpkl.test',
            'password' => bcrypt('secret'),
            'role' => 'siswa',
            'status' => 'aktif',
        ]);

        HelpTicket::create([
            'ticket_number' => 'TKT-ANON-0099',
            'student_id' => null,
            'student_name' => 'Anonim',
            'subject' => 'Tiket Publik Anonim',
            'category' => 'Umum',
            'status' => 'waiting_cs',
            'last_message_at' => now(),
        ]);

        $this->actingAs($student)->getJson('/siswa/help-center/faqs')->assertOk()->assertJsonCount(1, 'data');
        $this->actingAs($student)->getJson('/siswa/help-center/tickets')->assertOk()->assertJsonCount(0, 'data');
    }

    public function test_guest_cannot_access_student_tickets_or_other_guest_tickets(): void
    {
        $student = User::create([
            'name' => 'Siswa Asli',
            'nip' => '123456',
            'email' => 'siswa@webpkl.test',
            'password' => bcrypt('secret'),
            'role' => 'siswa',
            'status' => 'aktif',
        ]);

        $studentTicket = HelpTicket::create([
            'ticket_number' => 'TKT-STD-0001',
            'student_id' => $student->id,
            'student_name' => $student->name,
            'student_nip' => $student->nip,
            'student_email' => $student->email,
            'subject' => 'Tiket Pribadi Siswa',
            'category' => 'Jurnal',
            'status' => 'waiting_cs',
            'last_message_at' => now(),
        ]);

        $otherAnonymousTicket = HelpTicket::create([
            'ticket_number' => 'TKT-ANON-0002',
            'student_id' => null,
            'student_name' => 'Anonim',
            'subject' => 'Tiket Anonim Orang Lain',
            'category' => 'Umum',
            'status' => 'waiting_cs',
            'last_message_at' => now(),
        ]);

        $this->getJson("/bantuan/tickets/{$studentTicket->id}")->assertStatus(403);
        $this->postJson("/bantuan/tickets/{$studentTicket->id}/messages", ['message' => 'Coba baca'])->assertStatus(403);

        $this->getJson("/bantuan/tickets/{$otherAnonymousTicket->id}")->assertStatus(403);
        $this->postJson("/bantuan/tickets/{$otherAnonymousTicket->id}/messages", ['message' => 'Coba susupi'])->assertStatus(403);
        $this->get("/bantuan/tiket/{$otherAnonymousTicket->id}")->assertStatus(403);
    }
}
