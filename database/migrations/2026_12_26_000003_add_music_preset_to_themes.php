<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('themes', function (Blueprint $table) {
            $table->string('music_preset')->nullable()->after('thumbnail_image');
            $table->index('music_preset', 'themes_music_preset_index');
        });
    }

    public function down(): void
    {
        Schema::table('themes', function (Blueprint $table) {
            $table->dropIndex('themes_music_preset_index');
            $table->dropColumn('music_preset');
        });
    }
};
