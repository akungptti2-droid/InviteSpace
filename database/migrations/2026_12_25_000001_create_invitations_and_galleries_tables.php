<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invitations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('theme_id')->constrained()->restrictOnDelete();
            $table->string('slug')->unique();
            $table->string('groom_name');
            $table->string('groom_full_name')->nullable();
            $table->string('groom_parents')->nullable();
            $table->string('groom_instagram')->nullable();
            $table->string('bride_name');
            $table->string('bride_full_name')->nullable();
            $table->string('bride_parents')->nullable();
            $table->string('bride_instagram')->nullable();
            $table->text('opening_quote')->nullable();
            $table->string('quote_source')->nullable();
            $table->dateTime('akad_at')->nullable();
            $table->dateTime('reception_at')->nullable();
            $table->string('timezone', 40)->default('Asia/Jakarta');
            $table->json('locations_json')->nullable();
            $table->json('love_story_json')->nullable();
            $table->json('bank_accounts_json')->nullable();
            $table->string('music_preset')->nullable();
            $table->boolean('allow_youtube_music')->default(false);
            $table->boolean('moderate_wishes')->default(false);
            $table->string('status', 20)->default('draft')->index();
            $table->dateTime('published_at')->nullable();
            $table->dateTime('active_until')->nullable()->index();
            $table->unsignedInteger('views_count')->default(0);
            $table->timestamps();
        });

        Schema::create('invitation_galleries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invitation_id')->constrained()->cascadeOnDelete();
            $table->string('file_path_webp');
            $table->string('caption')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invitation_galleries');
        Schema::dropIfExists('invitations');
    }
};

