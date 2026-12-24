<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('whatsapp', 30)->nullable()->after('email');
            $table->string('role', 20)->default('client')->index()->after('password');
        });

        Schema::table('packages', function (Blueprint $table) {
            $table->unsignedInteger('photo_limit')->default(6)->after('features');
            $table->unsignedInteger('location_limit')->default(1)->after('photo_limit');
            $table->unsignedInteger('active_days')->default(90)->after('location_limit');
            $table->unsignedInteger('revision_limit')->default(1)->after('active_days');
            $table->boolean('allow_love_story')->default(false)->after('revision_limit');
            $table->boolean('allow_music')->default(false)->after('allow_love_story');
            $table->boolean('allow_gift_envelope')->default(false)->after('allow_music');
            $table->boolean('allow_rsvp')->default(false)->after('allow_gift_envelope');
            $table->boolean('allow_client_dashboard')->default(false)->after('allow_rsvp');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->after('order_code')->constrained()->nullOnDelete();
            $table->string('referral_code', 40)->nullable()->after('order_type');
            $table->unsignedInteger('total_amount')->default(0)->after('referral_code');
            $table->string('payment_status', 20)->default('unpaid')->after('total_amount');
            $table->unsignedTinyInteger('revision_used')->default(0)->after('status');
        });

        Schema::table('rsvp_wishes', function (Blueprint $table) {
            $table->foreignId('theme_id')->nullable()->change();
            $table->foreignId('invitation_id')->nullable()->after('theme_id')->constrained()->cascadeOnDelete();
            $table->boolean('is_approved')->default(true)->index()->after('message');
            $table->string('ip_hash', 64)->nullable()->after('is_approved');
        });
    }

    public function down(): void
    {
        Schema::table('rsvp_wishes', function (Blueprint $table) {
            $table->dropConstrainedForeignId('invitation_id');
            $table->dropColumn(['is_approved', 'ip_hash']);
            $table->foreignId('theme_id')->nullable(false)->change();
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->dropConstrainedForeignId('user_id');
            $table->dropColumn(['referral_code', 'total_amount', 'payment_status', 'revision_used']);
        });

        Schema::table('packages', function (Blueprint $table) {
            $table->dropColumn([
                'photo_limit',
                'location_limit',
                'active_days',
                'revision_limit',
                'allow_love_story',
                'allow_music',
                'allow_gift_envelope',
                'allow_rsvp',
                'allow_client_dashboard',
            ]);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['whatsapp', 'role']);
        });
    }
};

