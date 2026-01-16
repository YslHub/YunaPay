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
    Schema::table('messages', function (Blueprint $table) {
        $table->string('attachment')->nullable()->after('body'); // Path Gambar
        $table->boolean('is_edited')->default(false)->after('is_read'); // Penanda Edit
        $table->boolean('is_revoked')->default(false)->after('is_edited'); // Hapus utk Semua
        $table->json('deleted_for_users')->nullable()->after('is_revoked'); // Hapus utk Saya (Array ID User)
    });
}

public function down(): void
{
    Schema::table('messages', function (Blueprint $table) {
        $table->dropColumn(['attachment', 'is_edited', 'is_revoked', 'deleted_for_users']);
    });
}
};
