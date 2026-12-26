<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('student_recap_ai_results')) {
            return;
        }

        Schema::create('student_recap_ai_results', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedSmallInteger('period_year')->default(2026);
            $table->string('status', 20)->default('pending')->index();
            $table->string('source', 20)->default('fallback');
            $table->string('provider', 32)->nullable();
            $table->string('model', 80)->nullable();
            $table->string('stats_fingerprint', 64)->nullable();
            $table->string('predicate', 80)->nullable();
            $table->string('reason', 255)->nullable();
            $table->text('appreciation')->nullable();
            $table->boolean('has_specific_predicate')->default(false);
            $table->unsignedInteger('prompt_tokens')->default(0);
            $table->unsignedInteger('completion_tokens')->default(0);
            $table->unsignedInteger('total_tokens')->default(0);
            $table->unsignedTinyInteger('attempts')->default(0);
            $table->string('error_code', 64)->nullable();
            $table->timestamp('locked_at')->nullable();
            $table->timestamp('processed_at')->nullable();
            $table->unsignedBigInteger('regenerated_by')->nullable();
            $table->timestamp('regenerated_at')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'period_year'], 'srar_user_year_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_recap_ai_results');
    }
};
