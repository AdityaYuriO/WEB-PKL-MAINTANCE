<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('help_telegram_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('telegram_update_id');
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

            $table->unique('telegram_update_id', 'help_tg_logs_update_id_unique');
            $table->index(['processing_status', 'received_at'], 'help_tg_logs_status_received_idx');
            $table->index('telegram_chat_id', 'help_tg_logs_chat_id_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('help_telegram_logs');
    }
};
