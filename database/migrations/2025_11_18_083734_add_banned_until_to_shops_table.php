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
        $table->timestamp('banned_until')->nullable()->after('is_active');
    });
}

public function down(): void
{
    Schema::table('shops', function (Blueprint $table) {
        $table->dropColumn('banned_until');
    });
}
};
