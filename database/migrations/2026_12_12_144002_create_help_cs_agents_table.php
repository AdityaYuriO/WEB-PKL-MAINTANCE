<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('help_cs_agents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('name', 120);
            $table->string('telegram_chat_id', 64)->nullable();
            $table->string('telegram_username', 100)->nullable();
            $table->boolean('is_active')->default(true);
            $table->enum('availability_status', ['online', 'busy', 'offline'])->default('offline');
            $table->string('verification_code', 32)->nullable();
            $table->timestamp('verification_expires_at')->nullable();
            $table->timestamp('telegram_verified_at')->nullable();
            $table->timestamp('last_active_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique('user_id', 'help_cs_agents_user_unique');
            $table->unique('telegram_chat_id', 'help_cs_agents_tg_chat_unique');
            $table->unique('verification_code', 'help_cs_agents_verify_code_unique');
            $table->index(['is_active', 'availability_status'], 'help_cs_agents_active_avail_idx');
            $table->index('last_active_at', 'help_cs_agents_last_active_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('help_cs_agents');
    }
};
