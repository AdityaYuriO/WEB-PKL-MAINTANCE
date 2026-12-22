<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_two_factor_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique('utfs_user_uq')->constrained('users')->cascadeOnDelete();
            $table->text('secret_encrypted')->nullable();
            $table->text('pending_secret_encrypted')->nullable();
            $table->longText('recovery_codes')->nullable();
            $table->boolean('is_enabled')->default(false);
            $table->dateTime('enabled_at')->nullable();
            $table->unsignedBigInteger('last_totp_timestamp')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_two_factor_settings');
    }
};
