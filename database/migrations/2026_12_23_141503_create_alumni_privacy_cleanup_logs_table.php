<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alumni_privacy_cleanup_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->unique('apcl_user_uq');
            $table->unsignedBigInteger('batch_id')->nullable()->index();
            $table->unsignedBigInteger('cleaned_by')->nullable()->index();
            $table->string('actor_role', 32);
            $table->json('categories_cleaned');
            $table->json('counts_summary');
            $table->timestamp('cleaned_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alumni_privacy_cleanup_logs');
    }
};
