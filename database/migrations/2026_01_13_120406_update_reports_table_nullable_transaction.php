<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reports', function (Blueprint $table) {
            // Ubah transaction_id jadi nullable (agar bisa report user tanpa transaksi)
            $table->foreignId('transaction_id')->nullable()->change();

            // Tambah kolom reported_user_id
            $table->foreignId('reported_user_id')->nullable()->after('reporter_id')->constrained('users')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('reports', function (Blueprint $table) {
            $table->foreignId('transaction_id')->nullable(false)->change();
            $table->dropForeign(['reported_user_id']);
            $table->dropColumn('reported_user_id');
        });
    }
};
