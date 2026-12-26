<?php

namespace Database\Seeders;

use App\Support\LegalDocumentDefaults;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LegalDocumentSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        foreach (LegalDocumentDefaults::all() as $doc) {
            $exists = DB::table('legal_documents')
                ->where('slug', $doc['slug'])
                ->exists();

            if (! $exists) {
                DB::table('legal_documents')->insert([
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
    }
}
