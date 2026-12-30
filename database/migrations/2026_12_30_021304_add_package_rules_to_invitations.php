<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('invitations', function (Blueprint $table): void {
            $table->foreignId('package_id')->nullable()->constrained()->restrictOnDelete();
            $table->boolean('legacy_package')->default(false);
            $table->string('qris_path')->nullable();
        });

        DB::table('invitations')->whereNotNull('published_at')
            ->orWhereIn('status', ['active', 'expired'])
            ->update(['legacy_package' => true]);
    }

    public function down(): void
    {
        Schema::table('invitations', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('package_id');
            $table->dropColumn(['legacy_package', 'qris_path']);
        });
    }
};
