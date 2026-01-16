<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up(): void
{
    Schema::table('shops', function (Blueprint $table) {
        // Status: active (resmi), pending (menunggu admin), rejected (ditolak)
        $table->enum('status', ['active', 'pending', 'rejected'])->default('pending')->after('is_active');
    });
}

public function down(): void
{
    Schema::table('shops', function (Blueprint $table) {
        $table->dropColumn('status');
    });
}
};
