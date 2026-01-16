<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::table('transactions', function (Blueprint $table) {
        $table->unsignedBigInteger('user_coupon_id')->nullable(); // ID kupon user yang dipakai
        $table->decimal('discount_amount', 15, 2)->default(0); // Nominal diskon (Rp)
        $table->decimal('admin_fee', 15, 2)->default(0); // Menyimpan fee admin saat transaksi
        $table->decimal('seller_income', 15, 2)->default(0); // Uang bersih untuk seller
    });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            //
        });
    }
};
