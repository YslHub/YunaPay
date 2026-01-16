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
    Schema::create('transactions', function (Blueprint $table) {
        $table->id();
        $table->string('invoice_code')->unique(); // YNP-20251118-001

        // Siapa yang beli
        $table->foreignId('user_id')->constrained()->onDelete('cascade');

        // Produk apa (Kita sederhanakan 1 Transaksi = 1 Jenis Produk biar mudah logicnya)
        $table->foreignId('product_id')->constrained();

        // Info Pembayaran
        $table->decimal('amount', 15, 2); // Harga * qty
        $table->integer('quantity')->default(1);
        $table->decimal('fee_admin', 10, 2)->default(0); // Keuntungan kita

        // Data Game Pembeli (Penting untuk Joki/Topup)
        $table->text('note_for_seller')->nullable(); // Isi ID Game/Server di sini

        // Status Utama (Logic Itemku)
        // pending: Belum bayar
        // paid: Sudah bayar, menunggu penjual proses
        // processing: Penjual sedang mengirim/joki
        // sent: Penjual sudah kirim (menunggu konfirmasi pembeli)
        // done: Selesai (uang cair)
        // cancelled: Batal
        $table->enum('status', ['pending', 'paid', 'processing', 'sent', 'done', 'cancelled'])->default('pending');

        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('transactions');
}
};
