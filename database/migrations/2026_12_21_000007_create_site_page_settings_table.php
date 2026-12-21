<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('site_page_settings', function (Blueprint $table) {
            $table->id();
            // About Us Fields
            $table->string('about_badge')->default('100% Trusted Organic Food Store');
            $table->string('about_title')->default('100% Trusted Organic Food Store');
            $table->text('about_intro')->nullable();
            $table->string('about_mission_title')->default('We Deliver Fresh Organic Groceries Straight From Local Farms');
            $table->text('about_mission_body')->nullable();
            $table->json('about_features')->nullable();
            $table->json('about_stats')->nullable();
            $table->json('about_team')->nullable();

            // Contact Fields
            $table->string('contact_title')->default('Just Say Hello!');
            $table->text('contact_subtitle')->nullable();
            $table->string('contact_address')->default('2715 Ash Dr. San Jose, South Dakota 83475');
            $table->string('contact_email')->default('support@ecobazar.com');
            $table->string('contact_phone')->default('(219) 555-0114');
            $table->string('contact_hours')->default('Mon - Sat: 09:00 AM - 08:00 PM');
            $table->text('contact_map_embed')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('site_page_settings');
    }
};
