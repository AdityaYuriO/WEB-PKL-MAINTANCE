<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alumni_privacy_cleanup_batch_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('batch_id')
                ->constrained('alumni_privacy_cleanup_batches')
                ->cascadeOnDelete();
            $table->unsignedBigInteger('user_id')->index();
            $table->string('user_nip', 255)->nullable();
            $table->enum('status', ['pending', 'processing', 'succeeded', 'failed', 'skipped'])->default('pending')->index();
            $table->unsignedTinyInteger('attempts')->default(0);
            $table->json('summary')->nullable();
            $table->string('error_message', 255)->nullable();
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();

            $table->unique(['batch_id', 'user_id'], 'apcbi_batch_user_uq');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alumni_privacy_cleanup_batch_items');
    }
};
