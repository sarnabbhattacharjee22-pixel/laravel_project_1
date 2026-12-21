<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('seo_metas', function (Blueprint $table) {
            $table->id();
            $table->nullableMorphs('seoable');
            $table->string('page_name');
            $table->string('slug')->unique();
            $table->boolean('auto_redirect_on_slug_change')->default(true);

            // Core Meta
            $table->string('focus_keyword')->nullable();
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->string('canonical_url')->nullable();
            $table->string('breadcrumb_title')->nullable();

            // Robots & Sitemap & Lastmod
            $table->json('robots_directives')->nullable();
            $table->boolean('include_in_sitemap')->default(true);
            $table->boolean('freeze_lastmod')->default(false);
            $table->timestamp('custom_lastmod_at')->nullable();

            // Open Graph
            $table->string('og_title')->nullable();
            $table->text('og_description')->nullable();
            $table->string('og_image')->nullable();
            $table->string('og_image_alt')->nullable();
            $table->string('og_type')->default('website');
            $table->string('og_locale')->nullable();

            // X / Twitter Card
            $table->string('twitter_card')->default('summary_large_image');
            $table->string('twitter_title')->nullable();
            $table->text('twitter_description')->nullable();
            $table->string('twitter_image')->nullable();
            $table->string('twitter_site')->nullable();
            $table->string('twitter_creator')->nullable();

            // Schema & JSON-LD
            $table->string('schema_type')->default('WebPage');
            $table->json('schema_data')->nullable();
            $table->longText('custom_json_ld')->nullable();

            // International SEO (hreflang)
            $table->string('x_default_locale')->nullable();
            $table->json('hreflang_map')->nullable();

            // Per-Page Code Injection (Technical Admin Only)
            $table->longText('head_scripts')->nullable();
            $table->longText('body_open_scripts')->nullable();
            $table->longText('body_close_scripts')->nullable();

            // Audit Metrics
            $table->unsignedInteger('incoming_links_count')->default(0);
            $table->unsignedInteger('h1_count')->default(1);
            $table->string('heading_status')->default('valid'); // valid, missing_h1, multiple_h1

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seo_metas');
    }
};
