<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SiteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('site')->insert([
            [
                'site_code' => 'SITE-001',
                'name' => 'Campus – A',
                'city' => 'Breda',
                'country' => 'UK',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'site_code' => 'SITE-002',
                'name' => 'Residential Block – E',
                'city' => 'Den Haag',
                'country' => 'IT',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'site_code' => 'SITE-003',
                'name' => 'Industrial Lot – F',
                'city' => 'Utrecht',
                'country' => 'NL',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'site_code' => 'SITE-004',
                'name' => 'Residential Block – B',
                'city' => 'Groningen',
                'country' => 'BE',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'site_code' => 'SITE-005',
                'name' => 'Industrial Lot – A',
                'city' => 'Zwolle',
                'country' => 'UK',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'site_code' => 'SITE-006',
                'name' => 'Campus – F',
                'city' => 'Den Haag',
                'country' => 'DE',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'site_code' => 'SITE-007',
                'name' => 'Office Tower – C',
                'city' => 'Eindhoven',
                'country' => 'UK',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'site_code' => 'SITE-008',
                'name' => 'Residential Block – F',
                'city' => 'Utrecht',
                'country' => 'IT',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'site_code' => 'SITE-009',
                'name' => 'Residential Block – B',
                'city' => 'Breda',
                'country' => 'FR',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'site_code' => 'SITE-010',
                'name' => 'Industrial Lot – D',
                'city' => 'Zwolle',
                'country' => 'UK',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}