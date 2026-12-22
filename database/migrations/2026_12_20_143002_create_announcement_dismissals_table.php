<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('announcement_dismissals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('announcement_id')->constrained('announcements')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->unsignedInteger('period_version')->default(1);
            $table->dateTime('dismissed_at');

            $table->unique(['announcement_id', 'user_id', 'period_version'], 'ann_dismiss_user_period_uq');
            $table->index(['user_id', 'announcement_id'], 'ann_dismiss_user_ann_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('announcement_dismissals');
    }
};
