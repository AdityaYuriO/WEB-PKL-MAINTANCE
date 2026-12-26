<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alumni_privacy_cleanup_batches', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('initiated_by')->nullable()->index();
            $table->string('actor_role', 32);
            $table->enum('scope', ['single', 'bulk'])->default('bulk');
            $table->enum('status', ['queued', 'processing', 'completed', 'completed_with_errors', 'failed'])->default('queued')->index();
            $table->unsignedInteger('total_target')->default(0);
            $table->unsignedInteger('processed_count')->default(0);
            $table->unsignedInteger('succeeded_count')->default(0);
            $table->unsignedInteger('failed_count')->default(0);
            $table->unsignedInteger('skipped_count')->default(0);
            $table->json('cleaned_categories');
            $table->string('last_error_summary', 255)->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('finished_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alumni_privacy_cleanup_batches');
    }
};
