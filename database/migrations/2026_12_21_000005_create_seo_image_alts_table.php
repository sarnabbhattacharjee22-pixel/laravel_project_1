<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('seo_image_alts', function (Blueprint $table) {
            $table->id();
            $table->string('image_path')->unique();
            $table->string('alt_text')->nullable();
            $table->string('context_label')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seo_image_alts');
    }
};
