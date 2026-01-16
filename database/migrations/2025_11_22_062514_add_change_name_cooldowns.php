<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->timestamp('username_last_changed_at')->nullable()->after('phone');
        });

        Schema::table('shops', function (Blueprint $table) {
            $table->timestamp('name_last_changed_at')->nullable()->after('slug');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('username_last_changed_at');
        });

        Schema::table('shops', function (Blueprint $table) {
            $table->dropColumn('name_last_changed_at');
        });
    }
};
