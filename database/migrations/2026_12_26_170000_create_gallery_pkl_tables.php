<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('gallery_albums')) {
            Schema::create('gallery_albums', function (Blueprint $table) {
                $table->id();
                $table->string('legacy_key', 64)->nullable()->unique();
                $table->string('title', 180);
                $table->string('slug', 200)->unique();
                $table->text('description')->nullable();
                $table->string('period_label', 120)->nullable();
                $table->date('event_date')->nullable();
                $table->string('cover_source', 16)->default('upload');
                $table->string('cover_path', 255)->nullable();
                $table->string('status', 16)->default('draft');
                $table->unsignedInteger('sort_order')->default(1);
                $table->boolean('is_legacy')->default(false);
                $table->timestamp('published_at')->nullable();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->timestamps();

                $table->index(['status', 'sort_order', 'event_date'], 'gallery_albums_pub_order_idx');
            });
        }

        if (! Schema::hasTable('gallery_album_photos')) {
            Schema::create('gallery_album_photos', function (Blueprint $table) {
                $table->id();
                $table->foreignId('album_id')
                    ->constrained('gallery_albums')
                    ->cascadeOnDelete();
                $table->string('source', 16)->default('upload');
                $table->string('file_path', 255);
                $table->string('caption', 255)->nullable();
                $table->string('alt_text', 200)->nullable();
                $table->unsignedInteger('sort_order')->default(1);
                $table->timestamps();

                $table->index(['album_id', 'sort_order'], 'gallery_album_photos_order_idx');
            });
        }

        if (! Schema::hasTable('gallery_submissions')) {
            Schema::create('gallery_submissions', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')
                    ->constrained('users')
                    ->cascadeOnDelete();
                $table->string('student_name', 180);
                $table->string('student_class', 120)->nullable();
                $table->string('title', 180);
                $table->text('description');
                $table->date('activity_date');
                $table->string('photo_filename', 255);
                $table->string('status', 16)->default('pending');
                $table->text('rejection_reason')->nullable();
                $table->unsignedBigInteger('moderated_by')->nullable();
                $table->timestamp('moderated_at')->nullable();
                $table->timestamp('approved_at')->nullable();
                $table->timestamps();

                $table->index(['status', 'approved_at', 'activity_date'], 'gallery_submissions_pub_idx');
                $table->index(['user_id', 'status', 'created_at'], 'gallery_submissions_owner_idx');
            });
        }

        if (! Schema::hasTable('gallery_moderation_logs')) {
            Schema::create('gallery_moderation_logs', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('submission_id')->nullable();
                $table->string('submission_title', 180);
                $table->string('student_name', 180)->nullable();
                $table->unsignedBigInteger('actor_id')->nullable();
                $table->string('actor_name', 180)->nullable();
                $table->string('action', 32);
                $table->text('reason')->nullable();
                $table->timestamp('created_at')->nullable();

                $table->index(['submission_id', 'created_at'], 'gallery_mod_logs_sub_idx');
                $table->index(['action', 'created_at'], 'gallery_mod_logs_act_idx');
            });
        }

        // Pertahankan 5 Album Kegiatan lama di landing page secara idempoten tanpa memodifikasi file aslinya.
        $legacyItems = [
            [
                'legacy_key' => 'legacy_pkl1',
                'title' => 'Jurusan PPLG',
                'slug' => 'jurusan-pplg',
                'path' => 'images/pkl1.jpg',
                'alt' => 'Kegiatan PKL Jurusan PPLG',
                'sort_order' => 1,
            ],
            [
                'legacy_key' => 'legacy_pkl2',
                'title' => 'Seni Karawitan',
                'slug' => 'seni-karawitan',
                'path' => 'images/pkl2.jpg',
                'alt' => 'Kegiatan PKL Seni Karawitan',
                'sort_order' => 2,
            ],
            [
                'legacy_key' => 'legacy_pkl3',
                'title' => 'DPIB',
                'slug' => 'dpib',
                'path' => 'images/pkl3.jpg',
                'alt' => 'Kegiatan PKL DPIB',
                'sort_order' => 3,
            ],
            [
                'legacy_key' => 'legacy_pkl4',
                'title' => 'Manajemen',
                'slug' => 'manajemen',
                'path' => 'images/pkl4.jpg',
                'alt' => 'Kegiatan PKL Manajemen',
                'sort_order' => 4,
            ],
            [
                'legacy_key' => 'legacy_pkl5',
                'title' => 'TJKT',
                'slug' => 'tjkt',
                'path' => 'images/pkl5.jpg',
                'alt' => 'Kegiatan PKL TJKT',
                'sort_order' => 5,
            ],
        ];

        $now = now();
        foreach ($legacyItems as $item) {
            if (! is_file(public_path($item['path']))) {
                continue;
            }

            $exists = DB::table('gallery_albums')
                ->where('legacy_key', $item['legacy_key'])
                ->exists();

            if ($exists) {
                continue;
            }

            $slug = $item['slug'];
            $suffix = 2;
            while (DB::table('gallery_albums')->where('slug', $slug)->exists()) {
                $slug = $item['slug'].'-'.$suffix;
                $suffix++;
            }

            $albumId = DB::table('gallery_albums')->insertGetId([
                'legacy_key' => $item['legacy_key'],
                'title' => $item['title'],
                'slug' => $slug,
                'description' => null,
                'period_label' => null,
                'event_date' => null,
                'cover_source' => 'legacy',
                'cover_path' => $item['path'],
                'status' => 'published',
                'sort_order' => $item['sort_order'],
                'is_legacy' => true,
                'published_at' => $now,
                'created_by' => null,
                'updated_by' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            DB::table('gallery_album_photos')->insert([
                'album_id' => $albumId,
                'source' => 'legacy',
                'file_path' => $item['path'],
                'caption' => $item['title'],
                'alt_text' => $item['alt'],
                'sort_order' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('gallery_moderation_logs');
        Schema::dropIfExists('gallery_submissions');
        Schema::dropIfExists('gallery_album_photos');
        Schema::dropIfExists('gallery_albums');
    }
};
