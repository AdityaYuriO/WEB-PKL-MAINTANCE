<?php

namespace Tests\Feature;

use App\Models\HelpCsAgent;
use App\Models\HelpTelegramLog;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Client\Request as HttpClientRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class HelpCsTelegramActivationResponseTest extends TestCase
{
    private const TEST_WEBHOOK_SECRET = 'test-webhook-secret-token-for-unit-check-123456';

    private const TEST_BOT_TOKEN = '999999999:AAFakeTelegramBotTokenForTestingOnly12345';

    protected function setUp(): void
    {
        parent::setUp();

        config()->set('database.default', 'sqlite');
        config()->set('database.connections.sqlite.database', ':memory:');
        config()->set('database.connections.sqlite.foreign_key_constraints', true);

        DB::purge('sqlite');
        DB::reconnect('sqlite');

        $this->assertSame('sqlite', DB::connection()->getDriverName());

        Schema::connection('sqlite')->dropIfExists('help_telegram_logs');
        Schema::connection('sqlite')->dropIfExists('help_cs_agents');
        Schema::connection('sqlite')->dropIfExists('users');

        Schema::connection('sqlite')->create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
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

        Schema::connection('sqlite')->create('help_telegram_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('telegram_update_id')->unique();
            $table->string('telegram_chat_id', 64)->nullable();
            $table->unsignedBigInteger('telegram_message_id')->nullable();
            $table->string('event_type', 50)->nullable();
            $table->longText('payload')->nullable();
            $table->unsignedBigInteger('ticket_id')->nullable();
            $table->enum('processing_status', ['received', 'processed', 'ignored', 'failed'])->default('received');
            $table->text('error_message')->nullable();
            $table->timestamp('received_at')->useCurrent();
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();
        });

        config()->set('services.telegram.bot_token', self::TEST_BOT_TOKEN);
        config()->set('services.telegram.bot_username', 'tatariksakone_bot');
        config()->set('services.telegram.webhook_secret', self::TEST_WEBHOOK_SECRET);
        config()->set('services.telegram.api_base_url', 'https://api.telegram.org');
        config()->set('services.telegram.timeout', 5);
    }

    public function test_valid_activation_code_links_agent_and_sends_confirmation_reply(): void
    {
        Http::fake([
            'https://api.telegram.org/*' => Http::response([
                'ok' => true,
                'result' => ['message_id' => 101],
            ], 200),
        ]);

        $user = $this->createStaffUser('guru', 'cs1@webpkl.test', 'Agen Satu');
        $agent = HelpCsAgent::create([
            'user_id' => $user->id,
            'name' => 'CS Satu',
            'is_active' => true,
            'availability_status' => 'offline',
            'verification_code' => 'VALIDCODE1',
            'verification_expires_at' => now()->addMinutes(15),
        ]);

        $response = $this->postTelegramStartUpdate(10001, '778899001', 'cs_satu_tg', '/start VALIDCODE1');

        $response->assertOk()->assertJson([
            'ok' => true,
            'status' => 'verified',
        ]);

        $agent->refresh();
        $this->assertSame('778899001', $agent->telegram_chat_id);
        $this->assertSame('cs_satu_tg', $agent->telegram_username);
        $this->assertNotNull($agent->telegram_verified_at);
        $this->assertNotNull($agent->last_active_at);
        $this->assertNull($agent->verification_code);
        $this->assertNull($agent->verification_expires_at);

        $expectedReply = "Berhasil! Akun Telegram Anda telah terhubung dengan WebPKL sebagai Agent Customer Service.\n\nSekarang Anda dapat menerima notifikasi tiket dan membalas pesan siswa melalui bot Telegram TATA RIKSA K-ONE.";

        Http::assertSentCount(1);
        Http::assertSent(function (HttpClientRequest $request) use ($expectedReply) {
            return $request['chat_id'] === '778899001'
                && $request['text'] === $expectedReply;
        });

        // Pastikan kode sekali pakai tidak dapat digunakan ulang
        $replayCodeResponse = $this->postTelegramStartUpdate(10002, '778899002', 'cs_lain', '/start VALIDCODE1');
        $replayCodeResponse->assertOk()->assertJson([
            'ok' => true,
            'status' => 'invalid_code',
        ]);

        // Pastikan update_id duplikat diabaikan dan tidak memicu balasan ulang
        $duplicateUpdateResponse = $this->postTelegramStartUpdate(10001, '778899001', 'cs_satu_tg', '/start VALIDCODE1');
        $duplicateUpdateResponse->assertOk()->assertJson([
            'ok' => true,
            'status' => 'duplicate_ignored',
        ]);

        Http::assertSentCount(2);

        $log = HelpTelegramLog::where('telegram_update_id', 10001)->firstOrFail();
        $this->assertSame('processed', $log->processing_status);
        $this->assertStringNotContainsString('VALIDCODE1', json_encode($log->payload));
    }

    public function test_missing_or_wrong_activation_code_sends_invalid_code_reply(): void
    {
        Http::fake([
            'https://api.telegram.org/*' => Http::response([
                'ok' => true,
                'result' => ['message_id' => 102],
            ], 200),
        ]);

        $expectedInvalidReply = 'Kode aktivasi tidak valid. Silakan periksa kembali kode yang Anda masukkan dan coba lagi menggunakan perintah /start [CODE].';

        $missingResponse = $this->postTelegramStartUpdate(20001, '5550001', 'user_tanpa_kode', '/start');
        $missingResponse->assertOk()->assertJson([
            'ok' => true,
            'status' => 'missing_code',
        ]);

        $wrongResponse = $this->postTelegramStartUpdate(20002, '5550002', 'user_salah_kode', '/start TIDAKCOCOK99');
        $wrongResponse->assertOk()->assertJson([
            'ok' => true,
            'status' => 'invalid_code',
        ]);

        $tooLongCode = str_repeat('A', 33);
        $tooLongResponse = $this->postTelegramStartUpdate(20003, '5550003', 'user_kode_panjang', '/start ' . $tooLongCode);
        $tooLongResponse->assertOk()->assertJson([
            'ok' => true,
            'status' => 'invalid_code',
        ]);

        $extraArgResponse = $this->postTelegramStartUpdate(20004, '5550004', 'user_extra_arg', '/start ABC extra');
        $extraArgResponse->assertOk()->assertJson([
            'ok' => true,
            'status' => 'unsupported_command',
        ]);

        Http::assertSentCount(4);
        Http::assertSent(fn (HttpClientRequest $req) => $req['chat_id'] === '5550001' && $req['text'] === $expectedInvalidReply);
        Http::assertSent(fn (HttpClientRequest $req) => $req['chat_id'] === '5550002' && $req['text'] === $expectedInvalidReply);
        Http::assertSent(fn (HttpClientRequest $req) => $req['chat_id'] === '5550003' && $req['text'] === $expectedInvalidReply);
        Http::assertSent(fn (HttpClientRequest $req) => $req['chat_id'] === '5550004' && $req['text'] === $expectedInvalidReply);
    }

    public function test_invalid_webhook_secret_is_rejected_without_calling_telegram(): void
    {
        Http::fake();

        $response = $this->withHeaders([
            'X-Telegram-Bot-Api-Secret-Token' => 'secret-salah',
        ])->postJson('/api/help-center/telegram/webhook', [
            'update_id' => 60001,
            'message' => [
                'message_id' => 60101,
                'date' => time(),
                'chat' => ['id' => 1110001, 'type' => 'private'],
                'from' => ['id' => 1110001, 'is_bot' => false, 'first_name' => 'Test'],
                'text' => '/start TEST1234',
            ],
        ]);

        $response->assertStatus(401);
        Http::assertNothingSent();
    }

    public function test_expired_activation_code_sends_expired_reply_and_does_not_link(): void
    {
        Http::fake([
            'https://api.telegram.org/*' => Http::response([
                'ok' => true,
                'result' => ['message_id' => 103],
            ], 200),
        ]);

        $user = $this->createStaffUser('hubin', 'cs2@webpkl.test', 'Agen Dua');
        $agent = HelpCsAgent::create([
            'user_id' => $user->id,
            'name' => 'CS Dua',
            'is_active' => true,
            'availability_status' => 'offline',
            'verification_code' => 'EXPIREDCODE1',
            'verification_expires_at' => now()->subMinute(),
        ]);

        $response = $this->postTelegramStartUpdate(30001, '6660001', 'cs_dua_tg', '/start EXPIREDCODE1');

        $response->assertOk()->assertJson([
            'ok' => true,
            'status' => 'code_expired',
        ]);

        $agent->refresh();
        $this->assertNull($agent->telegram_chat_id);
        $this->assertNull($agent->telegram_verified_at);

        Http::assertSentCount(1);
        Http::assertSent(function (HttpClientRequest $req) {
            return $req['chat_id'] === '6660001'
                && $req['text'] === 'Kode aktivasi sudah kedaluwarsa. Silakan buat kode aktivasi baru melalui Panel CS WebPKL.';
        });
    }

    public function test_telegram_already_linked_to_another_account_rejects_and_informs_user(): void
    {
        Http::fake([
            'https://api.telegram.org/*' => Http::response([
                'ok' => true,
                'result' => ['message_id' => 104],
            ], 200),
        ]);

        $userOne = $this->createStaffUser('hubin', 'cs_a@webpkl.test', 'Agen A');
        HelpCsAgent::create([
            'user_id' => $userOne->id,
            'name' => 'CS A',
            'telegram_chat_id' => '8880001',
            'telegram_username' => 'cs_a_tg',
            'is_active' => true,
            'availability_status' => 'online',
            'telegram_verified_at' => now()->subHour(),
        ]);

        $userTwo = $this->createStaffUser('guru', 'cs_b@webpkl.test', 'Agen B');
        $agentTwo = HelpCsAgent::create([
            'user_id' => $userTwo->id,
            'name' => 'CS B',
            'is_active' => true,
            'availability_status' => 'offline',
            'verification_code' => 'VALIDFORCSB1',
            'verification_expires_at' => now()->addMinutes(15),
        ]);

        $response = $this->postTelegramStartUpdate(40001, '8880001', 'cs_a_tg', '/start VALIDFORCSB1');

        $response->assertOk()->assertJson([
            'ok' => true,
            'status' => 'chat_id_conflict',
        ]);

        $agentTwo->refresh();
        $this->assertNull($agentTwo->telegram_chat_id);
        $this->assertNull($agentTwo->telegram_verified_at);
        $this->assertSame('VALIDFORCSB1', $agentTwo->verification_code);

        Http::assertSentCount(1);
        Http::assertSent(function (HttpClientRequest $req) {
            return $req['chat_id'] === '8880001'
                && str_contains($req['text'], 'sudah terhubung dengan akun WebPKL lain');
        });
    }

    public function test_inactive_cs_agent_is_rejected_with_reply(): void
    {
        Http::fake([
            'https://api.telegram.org/*' => Http::response([
                'ok' => true,
                'result' => ['message_id' => 105],
            ], 200),
        ]);

        $user = $this->createStaffUser('guru', 'cs_nonaktif@webpkl.test', 'Agen Nonaktif');
        $agent = HelpCsAgent::create([
            'user_id' => $user->id,
            'name' => 'CS Nonaktif',
            'is_active' => false,
            'availability_status' => 'offline',
            'verification_code' => 'INACTIVECODE',
            'verification_expires_at' => now()->addMinutes(15),
        ]);

        $response = $this->postTelegramStartUpdate(50001, '9990001', 'cs_nonaktif_tg', '/start INACTIVECODE');

        $response->assertOk()->assertJson([
            'ok' => true,
            'status' => 'agent_inactive',
        ]);

        $agent->refresh();
        $this->assertNull($agent->telegram_chat_id);

        Http::assertSentCount(1);
    }

    private function createStaffUser(string $role, string $email, string $name): User
    {
        return User::create([
            'name' => $name,
            'email' => $email,
            'password' => bcrypt('password-test'),
            'role' => $role,
            'status' => 'aktif',
        ]);
    }

    private function postTelegramStartUpdate(int $updateId, string $chatId, string $username, string $text)
    {
        return $this->withHeaders([
            'X-Telegram-Bot-Api-Secret-Token' => self::TEST_WEBHOOK_SECRET,
        ])->postJson('/api/help-center/telegram/webhook', [
            'update_id' => $updateId,
            'message' => [
                'message_id' => $updateId + 100,
                'date' => time(),
                'chat' => [
                    'id' => (int) $chatId,
                    'type' => 'private',
                ],
                'from' => [
                    'id' => (int) $chatId,
                    'is_bot' => false,
                    'first_name' => 'Agen',
                    'username' => $username,
                ],
                'text' => $text,
            ],
        ]);
    }
}
