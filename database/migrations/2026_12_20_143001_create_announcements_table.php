<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('announcements', function (Blueprint $table) {
            $table->id();
            $table->string('title', 160);
            $table->text('description');
            $table->string('type', 16)->default('popup');
            $table->string('image_path', 255)->nullable();
            $table->string('image_mime', 64)->nullable();
            $table->unsignedInteger('image_size')->nullable();
            $table->boolean('target_all_roles')->default(false);
            $table->json('target_roles')->nullable();
            $table->dateTime('starts_at');
            $table->dateTime('ends_at');
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('period_version')->default(1);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['is_active', 'type', 'starts_at', 'ends_at'], 'announcements_active_window_idx');
            $table->index(['target_all_roles', 'is_active'], 'announcements_target_all_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('announcements');
    }
};
