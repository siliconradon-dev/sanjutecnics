<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class WatchComponentsSeeder extends Seeder
{
    /**
     * Run the database seeds for mobile phone repair components and brands.
     */
    public function run(): void
    {
        $timestamp = now();

        // Mobile Phone Brands
        $brands = [
            'Apple',
            'Samsung',
            'Xiaomi',
            'OPPO',
            'vivo',
            'realme',
            'Huawei',
            'OnePlus',
            'Google Pixel',
            'Motorola',
            'Nokia',
            'Honor',
        ];

        // Mobile Battery Types (battery_types table)
        $batteryTypes = [
            'Li-Ion Original',
            'Li-Po OEM',
            'High Capacity Replacement',
            'Zero Cycle Genuine',
            'Built-in Non-Removable',
            'Removable Battery',
        ];

        // Display / Screen Types (movement_types table)
        $displayTypes = [
            'Original OLED',
            'Service Pack AMOLED',
            'Soft OLED',
            'Hard OLED',
            'Incell LCD',
            'TFT LCD',
            'Original LCD',
        ];

        // IC / Motherboard Component Types (circuit_types table)
        $icTypes = [
            'Charging IC',
            'Power IC (PMIC)',
            'Display / Backlight IC',
            'Audio IC',
            'Touch IC',
            'Network / Baseband IC',
            'Wi-Fi / Bluetooth IC',
        ];

        // Flex / Charging & Coil Types (coil_types table)
        $flexTypes = [
            'Charging Port Flex (Type-C)',
            'Lightning Charging Flex',
            'Main Board Flex',
            'Display / LCD Flex',
            'Power & Volume Button Flex',
            'Wireless Charging Coil',
            'Earpiece / Sensor Flex',
        ];

        // Back Glass / Housing & Frame Types (strap_types table)
        $housingTypes = [
            'Original Back Glass',
            'OEM Back Cover',
            'Middle Frame / Bezel',
            'Camera Lens Glass',
            'SIM Tray Replacement',
            'Waterproof Adhesive Seal',
        ];

        $tables = [
            'brands' => $brands,
            'battery_types' => $batteryTypes,
            'movement_types' => $displayTypes,
            'circuit_types' => $icTypes,
            'coil_types' => $flexTypes,
            'strap_types' => $housingTypes,
        ];

        foreach ($tables as $table => $names) {
            foreach ($names as $name) {
                $exists = DB::table($table)->where('name', $name)->exists();
                if (!$exists) {
                    DB::table($table)->insert([
                        'name' => $name,
                        'created_at' => $timestamp,
                        'updated_at' => $timestamp,
                    ]);
                }
            }
        }
    }
}
