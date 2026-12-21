<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('seo_settings', function (Blueprint $table) {
            $table->id();
            $table->string('site_name')->default(config('app.name', 'My Store'));
            $table->string('title_separator', 10)->default('|');
            $table->string('default_title_template')->default('{{page_title}} {{separator}} {{site_name}}');
            $table->text('default_meta_description')->nullable();
            $table->string('default_og_image')->nullable();
            $table->string('default_og_image_alt')->nullable();

            // Indexing & URL Normalization
            $table->boolean('site_wide_indexing')->default(true);
            $table->string('trailing_slash_rule')->default('none'); // none, force_slash, strip_slash
            $table->boolean('force_lowercase_urls')->default(true);
            $table->string('www_rule')->default('none'); // none, force_www, force_non_www
            $table->boolean('force_https')->default(true);

            // Pagination & Search/Faceted Rules
            $table->boolean('pagination_noindex_deep')->default(true);
            $table->string('pagination_canonical_rule')->default('self'); // self, page_1
            $table->boolean('noindex_internal_search')->default(true);
            $table->boolean('noindex_faceted_filters')->default(true);

            // Social Defaults
            $table->string('twitter_site')->nullable();
            $table->string('twitter_creator')->nullable();
            $table->string('default_og_locale')->default('en_US');

            // Global Schema (Organization / LocalBusiness / Person + WebSite)
            $table->string('global_schema_type')->default('Organization'); // Organization, LocalBusiness, Person
            $table->json('global_schema_data')->nullable();
            $table->boolean('website_schema_enabled')->default(true);
            $table->boolean('sitelinks_searchbox_enabled')->default(true);
            $table->string('sitelinks_search_url')->default('/search?q={search_term_string}');

            // Sitemap & Robots
            $table->json('sitemap_config')->nullable();
            $table->longText('robots_txt')->nullable();

            // Image Auto-Alt Fallback
            $table->string('auto_alt_fallback_rule')->default('filename'); // none, filename, page_title, site_name

            // Verification & Analytics
            $table->json('verification_tags')->nullable();
            $table->string('ga4_measurement_id')->nullable();
            $table->string('gtm_container_id')->nullable();

            // Global Code Injection
            $table->longText('head_scripts')->nullable();
            $table->longText('body_open_scripts')->nullable();
            $table->longText('body_close_scripts')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seo_settings');
    }
};
