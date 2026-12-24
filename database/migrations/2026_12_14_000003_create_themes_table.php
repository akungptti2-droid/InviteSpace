<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('themes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->foreignId('package_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('code')->unique();
            $table->string('badge')->nullable();
            $table->string('artwork_style')->default('minimalist-ivory');
            $table->string('thumbnail_image')->nullable();
            $table->string('bg_color')->default('#FAF8F5');
            $table->string('surface_color')->default('#FFFFFF');
            $table->string('accent_color')->default('#B68D40');
            $table->string('text_color')->default('#1C1917');
            $table->json('color_palette');
            $table->string('font_display')->default('Cormorant Garamond');
            $table->string('couple_names');
            $table->string('event_date');
            $table->string('event_venue');
            $table->text('description');
            $table->json('features');
            $table->boolean('is_dark')->default(false);
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_new')->default(false);
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('views_count')->default(0);
            $table->unsignedInteger('likes_count')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('themes');
    }
};
