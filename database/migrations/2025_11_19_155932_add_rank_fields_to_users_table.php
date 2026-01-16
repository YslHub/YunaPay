<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->integer('level')->default(1)->after('balance');
            $table->integer('xp')->default(0)->after('level');
        });

        // Ubah kolom ROLE agar mendukung 'moderator'
        // Kita gunakan Raw Query agar aman mengubah ENUM
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'member', 'moderator') DEFAULT 'member'");
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['level', 'xp']);
        });

        // Kembalikan role ke semula (hati-hati jika ada data moderator)
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'member') DEFAULT 'member'");
    }
};
