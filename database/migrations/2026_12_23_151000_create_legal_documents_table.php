<?php

use App\Support\LegalDocumentDefaults;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('legal_documents')) {
            Schema::create('legal_documents', function (Blueprint $table): void {
                $table->id();
                $table->string('slug', 64)->unique();
                $table->string('title', 180);
                $table->longText('content_markdown');
                $table->timestamp('published_at')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable()->index();
                $table->timestamps();
            });
        }

        $now = now();
        foreach (LegalDocumentDefaults::all() as $doc) {
            DB::table('legal_documents')->insertOrIgnore([
                'slug' => $doc['slug'],
                'title' => $doc['title'],
                'content_markdown' => $doc['content_markdown'],
                'published_at' => $now,
                'updated_by' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('legal_documents');
    }
};
