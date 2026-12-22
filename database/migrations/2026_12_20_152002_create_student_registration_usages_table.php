<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_registration_usages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('registration_link_id')->constrained('student_registration_links')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->dateTime('registered_at');
            $table->string('ip_address', 45)->nullable();

            $table->unique('user_id', 'sru_user_uq');
            $table->index(['registration_link_id', 'registered_at'], 'sru_link_reg_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_registration_usages');
    }
};
