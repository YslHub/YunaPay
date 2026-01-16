<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // 1. Tabel Log Claim Reward (Mencatat apakah user sudah claim 'First Time' reward)
        Schema::create('rank_reward_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('rank_name'); // Bronze, Silver, Gold, Diamond
            $table->string('reward_type'); // 'first_time', 'daily'
            $table->timestamp('claimed_at');
            $table->timestamps();
        });

        // 2. Tabel User Coupons (Inventaris Kupon User)
        Schema::create('user_coupons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name'); // e.g., "Silver Daily Discount"
            $table->string('type'); // 'discount_percent', 'free_tax'
            $table->integer('value'); // e.g., 5, 10, 20 (percent) or 100 (for free tax)
            $table->string('duration_type'); // 'limited', 'permanent'
            $table->timestamp('expires_at')->nullable(); // Null if permanent
            $table->enum('status', ['active', 'used', 'expired'])->default('active');
            $table->timestamps();
        });

        // 3. Update Users table untuk tracking Daily Claim terakhir
        Schema::table('users', function (Blueprint $table) {
            $table->timestamp('last_daily_claim')->nullable();
            $table->string('profile_frame_gif')->nullable(); // Untuk reward Diamond Custom Profile
        });
    }

    public function down()
    {
        Schema::dropIfExists('rank_reward_logs');
        Schema::dropIfExists('user_coupons');
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['last_daily_claim', 'profile_frame_gif']);
        });
    }
};
