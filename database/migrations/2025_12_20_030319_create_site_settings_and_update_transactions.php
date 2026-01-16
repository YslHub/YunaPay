<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void {
        // 1. Tabel Pengaturan Pajak Global
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->decimal('buyer_tax_percent', 5, 2)->default(5.00);
            $table->decimal('seller_tax_percent', 5, 2)->default(2.00);
            $table->decimal('total_tax_collected', 15, 2)->default(0);
            $table->timestamps();
        });

        // 2. Tambah Kolom Pajak di Tabel Transactions
        Schema::table('transactions', function (Blueprint $table) {
            $table->decimal('buyer_tax_amount', 15, 2)->default(0)->after('amount');
            $table->decimal('seller_tax_amount', 15, 2)->default(0)->after('buyer_tax_amount');
        });

        // 3. Update Enum Role di Tabel Users secara manual agar mendukung Moderator
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'moderator', 'member') DEFAULT 'member'");
    }

    public function down(): void {
        Schema::dropIfExists('site_settings');
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumn(['buyer_tax_amount', 'seller_tax_amount']);
        });
    }
};
