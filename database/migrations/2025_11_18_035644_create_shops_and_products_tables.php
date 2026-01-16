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
    // Tabel Toko
    Schema::create('shops', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Pemilik toko
        $table->string('name');
        $table->string('slug')->unique();
        $table->text('description')->nullable();
        $table->string('logo')->nullable();
        $table->boolean('is_verified')->default(false); // Fitur toko verified
        $table->timestamps();
    });

    // Tabel Produk
    Schema::create('products', function (Blueprint $table) {
        $table->id();
        $table->foreignId('shop_id')->constrained()->onDelete('cascade');
        $table->foreignId('game_id')->constrained()->onDelete('cascade');
        $table->foreignId('category_id')->constrained()->onDelete('cascade'); // Jenis: Topup/Akun
        $table->string('name'); // Misal: 100 Diamonds
        $table->string('slug');
        $table->decimal('price', 12, 2);
        $table->text('description');
        $table->integer('stock')->default(0);
        $table->boolean('is_active')->default(true);
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('products');
    Schema::dropIfExists('shops');
}
};
