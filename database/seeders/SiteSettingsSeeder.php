<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SiteSettingsSeeder extends Seeder {
    public function run(): void {
        DB::table('site_settings')->updateOrInsert(
            ['id' => 1],
            [
                'buyer_tax_percent' => 5.00,
                'seller_tax_percent' => 2.00,
                'total_tax_collected' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }
}
