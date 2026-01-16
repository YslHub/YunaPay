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
    Schema::create('site_settings', function (Blueprint $table) {
        $table->id();
        $table->decimal('buyer_tax_percent', 5, 2)->default(5.00);
        $table->decimal('seller_tax_percent', 5, 2)->default(2.00);
        $table->decimal('total_tax_collected', 15, 2)->default(0);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('site_settings');
    }
};
