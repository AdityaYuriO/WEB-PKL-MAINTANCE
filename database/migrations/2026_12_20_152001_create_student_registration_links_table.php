<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_registration_links', function (Blueprint $table) {
            $table->id();
            $table->string('label', 120);
            $table->string('slug', 64)->unique('srl_slug_uq');
            $table->string('token_hash', 255);
            $table->text('token_encrypted')->nullable();
            $table->unsignedInteger('max_uses');
            $table->unsignedInteger('used_count')->default(0);
            $table->dateTime('expires_at');
            $table->boolean('is_active')->default(true);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['is_active', 'expires_at'], 'srl_active_exp_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_registration_links');
    }
};
