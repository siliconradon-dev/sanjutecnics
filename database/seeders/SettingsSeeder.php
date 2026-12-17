<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SettingsSeeder extends Seeder
{
    /**
     * Seed default settings and site_settings for Sanju Technics.
     */
    public function run(): void
    {
        $now = now();

        $settings = [
            ['id' => 1, 'key' => 'Login Page Image', 'value' => 'Company Logo/sanju_technics_logo.jpg'],
            ['id' => 2, 'key' => 'Login Page Background Color', 'value' => '#0f141c'],
            ['id' => 3, 'key' => 'Login Page Header Text Color', 'value' => '#f8fafc'],
            ['id' => 4, 'key' => 'Login Button Color', 'value' => '#0ea5e9'],
            ['id' => 5, 'key' => 'Login Button Text Color', 'value' => '#ffffff'],
            ['id' => 6, 'key' => 'Company Name', 'value' => 'Sanju Technics'],
            ['id' => 7, 'key' => 'Header Color', 'value' => '#141b26'],
            ['id' => 8, 'key' => 'Footer Color', 'value' => '#141b26'],
            ['id' => 9, 'key' => 'Company Address', 'value' => 'Your every mobile..'],
            ['id' => 10, 'key' => 'Company Contact No', 'value' => '0123456789'],
            ['id' => 11, 'key' => 'Company Mobile No', 'value' => '0123456789'],
            ['id' => 12, 'key' => 'Company Web site URL', 'value' => 'sanjutechnics.lk'],
            ['id' => 13, 'key' => 'Header Icon', 'value' => 'Company Logo/sanju_technics_logo.jpg'],
            ['id' => 14, 'key' => 'Header Icon And Font Color', 'value' => '#0ea5e9'],
            ['id' => 15, 'key' => 'Header Title Color', 'value' => '#f8fafc'],
            ['id' => 16, 'key' => 'Footer Text Color', 'value' => '#94a3b8'],
        ];

        foreach ($settings as $row) {
            DB::table('settings')->updateOrInsert(
                ['id' => $row['id']],
                [
                    'key' => $row['key'],
                    'value' => $row['value'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }

        if (DB::table('site_settings')->count() === 0) {
            DB::table('site_settings')->insert([
                'site_name' => 'Sanju Technics',
                'sidebar_one_name' => 'Sanju Technics',
                'sidebar_two_name' => 'Your every mobile..',
                'contact_number' => '0123456789',
                'company_logo' => 'Company Logo/sanju_technics_logo.jpg',
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }
}
