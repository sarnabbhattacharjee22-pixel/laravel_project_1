<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('users') && !Schema::hasColumn('users', 'seo_role')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('seo_role')->default('technical_admin')->after('email');
                // technical_admin (full + scripts), metadata_editor (meta/content only), viewer (read-only)
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('users') && Schema::hasColumn('users', 'seo_role')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('seo_role');
            });
        }
    }
};
