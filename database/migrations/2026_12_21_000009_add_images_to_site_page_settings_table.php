<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('site_page_settings')) {
            Schema::table('site_page_settings', function (Blueprint $table) {
                if (!Schema::hasColumn('site_page_settings', 'about_hero_image')) {
                    $table->string('about_hero_image')->nullable()->after('about_intro');
                }
                if (!Schema::hasColumn('site_page_settings', 'about_mission_image')) {
                    $table->string('about_mission_image')->nullable()->after('about_mission_body');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('site_page_settings')) {
            Schema::table('site_page_settings', function (Blueprint $table) {
                $cols = array_filter(['about_hero_image', 'about_mission_image'], fn ($c) => Schema::hasColumn('site_page_settings', $c));
                if (!empty($cols)) $table->dropColumn($cols);
            });
        }
    }
};
