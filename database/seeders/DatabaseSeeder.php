<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat Akun ADMIN (Wajib ada untuk kelola web)
        User::create([
            'name' => 'Admin Yuna',
            'email' => 'admin@yunapay.com', // Email Login Admin
            'password' => bcrypt('password'), // Password: password
            'role' => 'admin',
        ]);

        // 2. Buat Akun MEMBER (Opsional, buat ngetes belanja)
        User::create([
            'name' => 'Member Test',
            'email' => 'member@gmail.com',
            'password' => bcrypt('password'),
            'role' => 'member',
            'balance' => 0
        ]);

        // 3. Buat Kategori Utama (JANGAN DIHAPUS karena sistem butuh slug ini)
        Category::create(['name' => 'Top Up Game', 'slug' => 'top-up']);
        Category::create(['name' => 'Item & Skin', 'slug' => 'item']);

        // --- DATA GAME, TOKO, PRODUK KITA HAPUS ---
        // Sekarang database akan bersih, Admin input sendiri lewat Dashboard.
    }
}
