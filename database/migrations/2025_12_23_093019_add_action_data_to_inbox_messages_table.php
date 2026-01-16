// database/migrations/xxxx_xx_xx_xxxxxx_add_action_data_to_inbox_messages_table.php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('inbox_messages', function (Blueprint $table) {
            // Kolom untuk menyimpan data JSON (detail kupon)
            $table->json('action_data')->nullable()->after('message');
            // Menambah tipe pesan baru 'gift_coupon'
            $table->enum('type', ['system', 'warning', 'appeal', 'gift_coupon'])->default('system')->change();
        });
    }

    public function down(): void
    {
        Schema::table('inbox_messages', function (Blueprint $table) {
            $table->dropColumn('action_data');
            // Revert enum jika perlu (opsional karena kompleks di beberapa DB)
        });
    }
};
