<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('help_tickets', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_number', 40);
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

            $table->unique('ticket_number', 'help_tickets_number_unique');
            $table->index(['student_id', 'status'], 'help_tickets_student_status_idx');
            $table->index('student_nip', 'help_tickets_student_nip_idx');
            $table->index(['assigned_cs_id', 'status'], 'help_tickets_cs_status_idx');
            $table->index(['status', 'last_message_at'], 'help_tickets_status_last_msg_idx');
            $table->index('category', 'help_tickets_category_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('help_tickets');
    }
};
