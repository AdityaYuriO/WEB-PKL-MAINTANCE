<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_pwa_installations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->char('device_key_hash', 64);
            $table->dateTime('first_pwa_login_at');
            $table->dateTime('last_pwa_login_at');

            $table->unique(['user_id', 'device_key_hash'], 'upi_user_device_uq');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_pwa_installations');
    }
};
