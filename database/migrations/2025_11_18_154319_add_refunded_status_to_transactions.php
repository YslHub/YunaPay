<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB; // Wajib di-import untuk Raw Query

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Menambah nilai 'refunded' ke dalam kolom ENUM 'status' yang sudah ada.
        $sql = "ALTER TABLE `transactions`
                CHANGE COLUMN `status` `status`
                ENUM('pending','paid','processing','sent','done','cancelled','refunded')
                NOT NULL DEFAULT 'pending'";

        DB::statement($sql);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Menghapus nilai 'refunded' jika migration di-rollback.
        $sql = "ALTER TABLE `transactions`
                CHANGE COLUMN `status` `status`
                ENUM('pending','paid','processing','sent','done','cancelled')
                NOT NULL DEFAULT 'pending'";

        DB::statement($sql);
    }
};

