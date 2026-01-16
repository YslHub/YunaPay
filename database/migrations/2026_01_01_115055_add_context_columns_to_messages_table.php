<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('messages', function (Blueprint $table) {
            // Menambahkan kolom product_id dan transaction_id
            $table->unsignedBigInteger('product_id')->nullable()->after('is_read');
            $table->unsignedBigInteger('transaction_id')->nullable()->after('product_id');

            // Opsional: Tambahkan Foreign Key agar lebih aman (hapus baris ini jika sering error constraint)
            // $table->foreign('product_id')->references('id')->on('products')->nullOnDelete();
            // $table->foreign('transaction_id')->references('id')->on('transactions')->nullOnDelete();
        });
    }

    public function down()
    {
        Schema::table('messages', function (Blueprint $table) {
            $table->dropColumn(['product_id', 'transaction_id']);
        });
    }
};
