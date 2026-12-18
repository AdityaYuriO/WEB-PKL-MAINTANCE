<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('help_messages')) {
            return;
        }

        Schema::table('help_messages', function (Blueprint $table) {
            if (! Schema::hasColumn('help_messages', 'attachment_expires_at')) {
                $table->timestamp('attachment_expires_at')->nullable()->after('attachment_size');
            }
            if (! Schema::hasColumn('help_messages', 'edited_at')) {
                $table->timestamp('edited_at')->nullable()->after('read_at');
            }
            if (! Schema::hasColumn('help_messages', 'deleted_at')) {
                $table->timestamp('deleted_at')->nullable()->after('edited_at');
            }

            $table->index('attachment_expires_at', 'help_messages_attach_exp_idx');
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('help_messages')) {
            return;
        }

        Schema::table('help_messages', function (Blueprint $table) {
            if (Schema::hasColumn('help_messages', 'attachment_expires_at')) {
                $table->dropIndex('help_messages_attach_exp_idx');
                $table->dropColumn('attachment_expires_at');
            }
            if (Schema::hasColumn('help_messages', 'edited_at')) {
                $table->dropColumn('edited_at');
            }
            if (Schema::hasColumn('help_messages', 'deleted_at')) {
                $table->dropColumn('deleted_at');
            }
        });
    }
};
