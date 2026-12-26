<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('sejarah_settings')) {
            Schema::create('sejarah_settings', function (Blueprint $table) {
                $table->id();
                $table->string('page_title', 200)->default('Sejarah Tata Riksa K-One');
                $table->text('page_subtitle')->nullable();
                $table->string('seo_title', 200)->nullable();
                $table->text('meta_description')->nullable();
                $table->string('preview_image', 255)->nullable();
                $table->string('organization_name', 180)->nullable();
                $table->string('organization_url', 255)->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('sejarah_entries')) {
            Schema::create('sejarah_entries', function (Blueprint $table) {
                $table->id();
                $table->string('title', 200);
                $table->string('slug', 220)->unique();
                $table->string('category', 64)->index();
                $table->string('period_label', 120)->nullable();
                $table->date('event_date')->nullable();
                $table->text('excerpt')->nullable();
                $table->longText('content_html')->nullable();
                $table->json('team_members')->nullable();
                $table->json('photos')->nullable();
                $table->string('status', 16)->default('draft');
                $table->unsignedInteger('sort_order')->default(1);
                $table->timestamp('published_at')->nullable();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->timestamps();

                $table->index(['status', 'sort_order', 'event_date'], 'sejarah_entries_pub_order_idx');
                $table->index(['category', 'status'], 'sejarah_entries_cat_status_idx');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('sejarah_entries');
        Schema::dropIfExists('sejarah_settings');
    }
};
