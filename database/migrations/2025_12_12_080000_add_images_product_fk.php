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
        if (Schema::hasTable('images') && Schema::hasTable('products')) {
            try {
                Schema::table('images', function (Blueprint $table) {
                    $table->foreign('product_id')->references('id')->on('products')->onDelete('cascade');
                });
            } catch (\Exception $e) {
                // ignore errors (e.g., FK already exists or platform limitations)
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('images')) {
            Schema::table('images', function (Blueprint $table) {
                $table->dropForeign(['product_id']);
            });
        }
    }
};
