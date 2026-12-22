<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_webauthn_credentials', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->char('credential_id_hash', 64)->unique('uwc_cred_hash_uq');
            $table->string('credential_id', 512);
            $table->text('public_key');
            $table->unsignedBigInteger('sign_count')->default(0);
            $table->string('aaguid', 64)->nullable();
            $table->json('transports')->nullable();
            $table->string('device_label', 120);
            $table->dateTime('last_used_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'created_at'], 'uwc_user_created_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_webauthn_credentials');
    }
};
