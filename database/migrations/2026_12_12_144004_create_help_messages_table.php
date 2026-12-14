<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('help_messages', function (Blueprint $table) {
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

            $table->index(['ticket_id', 'created_at'], 'help_messages_ticket_created_idx');
            $table->index(['sender_type', 'delivery_status'], 'help_messages_sender_status_idx');
            $table->index(['telegram_chat_id', 'telegram_message_id'], 'help_messages_tg_chat_msg_idx');
            $table->index('telegram_message_id', 'help_messages_tg_msg_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('help_messages');
    }
};
