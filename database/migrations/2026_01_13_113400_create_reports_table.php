<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            // Pelapor (Korban)
            $table->foreignId('reporter_id')->constrained('users')->onDelete('cascade');

            // Transaksi yang dilaporkan (PENTING: untuk hitung nominal refund)
            $table->foreignId('transaction_id')->constrained()->onDelete('cascade');

            // Alasan & Bukti
            $table->string('reason'); // Penipuan, Barang tidak sesuai, dll
            $table->text('description')->nullable();
            $table->string('proof_image')->nullable(); // Screenshot bukti

            // Status Laporan
            // open: Baru masuk
            // investigating: Sedang dicek admin (sudah chat)
            // resolved: Masalah selesai (refund/hukuman)
            // rejected: Laporan palsu/tidak terbukti
            $table->enum('status', ['open', 'investigating', 'resolved', 'rejected'])->default('open');

            // Admin yang menangani (opsional, biar tau siapa yang refund)
            $table->foreignId('handled_by')->nullable()->constrained('users');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
