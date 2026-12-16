<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MobileItemsSeeder extends Seeder
{
    /**
     * Run the database seeds for mobile repair parts and accessories.
     */
    public function run(): void
    {
        $timestamp = now();

        $categories = [
            ['categories' => 'Displays & Screens', 'description' => 'Mobile OLED, AMOLED, and LCD replacement screens'],
            ['categories' => 'Batteries', 'description' => 'Internal mobile phone replacement batteries'],
            ['categories' => 'Charging Ports & Flex', 'description' => 'Type-C, Lightning, and main board flex cables'],
            ['categories' => 'Chargers & Cables', 'description' => 'Fast adapters, USB-C, and Lightning cables'],
            ['categories' => 'Tempered Glass & Cases', 'description' => 'Screen protectors and protective phone cases'],
            ['categories' => 'ICs & Board Parts', 'description' => 'Charging ICs, PMICs, and motherboard components'],
        ];

        $categoryIds = [];
        foreach ($categories as $cat) {
            $existing = DB::table('item_categories')->where('categories', $cat['categories'])->first();
            if ($existing) {
                $categoryIds[$cat['categories']] = $existing->id;
            } else {
                $categoryIds[$cat['categories']] = DB::table('item_categories')->insertGetId([
                    'categories' => $cat['categories'],
                    'description' => $cat['description'],
                    'created_at' => $timestamp,
                    'updated_at' => $timestamp,
                ]);
            }
        }

        $supplierId = DB::table('suppliers')->value('id');

        $items = [
            [
                'item_code' => 'ST-DSP-001',
                'item_name' => 'iPhone 13 Original OLED Display',
                'category' => 'Displays & Screens',
                'quantity' => 12,
                'minimum_qty' => 3,
                'purchase_price' => 24500.00,
                'retail_price' => 32000.00,
                'wholesale_price' => 28500.00,
                'description' => 'Original pull / soft OLED display assembly for iPhone 13',
            ],
            [
                'item_code' => 'ST-DSP-002',
                'item_name' => 'Samsung A54 Service Pack AMOLED',
                'category' => 'Displays & Screens',
                'quantity' => 8,
                'minimum_qty' => 3,
                'purchase_price' => 18500.00,
                'retail_price' => 24500.00,
                'wholesale_price' => 21500.00,
                'description' => 'Original Samsung Galaxy A54 5G AMOLED screen with frame',
            ],
            [
                'item_code' => 'ST-DSP-003',
                'item_name' => 'Redmi Note 12 Incell LCD',
                'category' => 'Displays & Screens',
                'quantity' => 15,
                'minimum_qty' => 4,
                'purchase_price' => 5200.00,
                'retail_price' => 7800.00,
                'wholesale_price' => 6500.00,
                'description' => 'High brightness Incell replacement display for Redmi Note 12',
            ],
            [
                'item_code' => 'ST-BAT-001',
                'item_name' => 'iPhone 11 Zero-Cycle Battery',
                'category' => 'Batteries',
                'quantity' => 20,
                'minimum_qty' => 5,
                'purchase_price' => 3800.00,
                'retail_price' => 5800.00,
                'wholesale_price' => 4800.00,
                'description' => '3110mAh genuine-grade internal battery with adhesive',
            ],
            [
                'item_code' => 'ST-BAT-002',
                'item_name' => 'Samsung A32 OEM Battery (5000mAh)',
                'category' => 'Batteries',
                'quantity' => 14,
                'minimum_qty' => 4,
                'purchase_price' => 2900.00,
                'retail_price' => 4500.00,
                'wholesale_price' => 3700.00,
                'description' => 'OEM 5000mAh Li-Ion battery for Galaxy A32',
            ],
            [
                'item_code' => 'ST-BAT-003',
                'item_name' => 'Vivo Y20 / Y12s B-O5 Battery',
                'category' => 'Batteries',
                'quantity' => 18,
                'minimum_qty' => 5,
                'purchase_price' => 2400.00,
                'retail_price' => 3800.00,
                'wholesale_price' => 3100.00,
                'description' => '5000mAh replacement battery for Vivo Y series',
            ],
            [
                'item_code' => 'ST-FLX-001',
                'item_name' => 'Samsung Type-C Charging Sub-Board',
                'category' => 'Charging Ports & Flex',
                'quantity' => 25,
                'minimum_qty' => 6,
                'purchase_price' => 950.00,
                'retail_price' => 1850.00,
                'wholesale_price' => 1400.00,
                'description' => 'Fast-charge compatible USB-C charging board',
            ],
            [
                'item_code' => 'ST-FLX-002',
                'item_name' => 'iPhone 12 Charging Port Flex',
                'category' => 'Charging Ports & Flex',
                'quantity' => 10,
                'minimum_qty' => 3,
                'purchase_price' => 2200.00,
                'retail_price' => 3900.00,
                'wholesale_price' => 3000.00,
                'description' => 'OEM Lightning charging connector flex with mic',
            ],
            [
                'item_code' => 'ST-CHG-001',
                'item_name' => 'Samsung 25W Super Fast Type-C Adapter',
                'category' => 'Chargers & Cables',
                'quantity' => 30,
                'minimum_qty' => 8,
                'purchase_price' => 2100.00,
                'retail_price' => 3400.00,
                'wholesale_price' => 2800.00,
                'description' => '25W PD USB-C wall charger',
            ],
            [
                'item_code' => 'ST-CHG-002',
                'item_name' => 'Apple 20W USB-C Power Adapter',
                'category' => 'Chargers & Cables',
                'quantity' => 22,
                'minimum_qty' => 6,
                'purchase_price' => 2600.00,
                'retail_price' => 4200.00,
                'wholesale_price' => 3400.00,
                'description' => '20W USB-C fast charging adapter for iPhone/iPad',
            ],
            [
                'item_code' => 'ST-CHG-003',
                'item_name' => 'Braided Type-C to Type-C 60W Cable',
                'category' => 'Chargers & Cables',
                'quantity' => 40,
                'minimum_qty' => 10,
                'purchase_price' => 550.00,
                'retail_price' => 1100.00,
                'wholesale_price' => 800.00,
                'description' => '1.2m durable braided fast-charging data cable',
            ],
            [
                'item_code' => 'ST-ACC-001',
                'item_name' => '9D Full-Glue Tempered Glass (Universal)',
                'category' => 'Tempered Glass & Cases',
                'quantity' => 60,
                'minimum_qty' => 15,
                'purchase_price' => 180.00,
                'retail_price' => 600.00,
                'wholesale_price' => 350.00,
                'description' => 'Edge-to-edge 9H tempered glass screen protector',
            ],
            [
                'item_code' => 'ST-ACC-002',
                'item_name' => 'MagSafe Clear Shockproof Case (iPhone)',
                'category' => 'Tempered Glass & Cases',
                'quantity' => 28,
                'minimum_qty' => 8,
                'purchase_price' => 650.00,
                'retail_price' => 1450.00,
                'wholesale_price' => 1000.00,
                'description' => 'Anti-yellowing magnetic clear protective case',
            ],
            [
                'item_code' => 'ST-IC-001',
                'item_name' => 'iPhone Hydra / Tristar Charging IC (1612A1)',
                'category' => 'ICs & Board Parts',
                'quantity' => 16,
                'minimum_qty' => 4,
                'purchase_price' => 1100.00,
                'retail_price' => 2200.00,
                'wholesale_price' => 1650.00,
                'description' => 'USB charging management IC for iPhone logic boards',
            ],
            [
                'item_code' => 'ST-IC-002',
                'item_name' => 'Qualcomm PM6150 Power IC (PMIC)',
                'category' => 'ICs & Board Parts',
                'quantity' => 3,
                'minimum_qty' => 5,
                'purchase_price' => 1350.00,
                'retail_price' => 2600.00,
                'wholesale_price' => 1950.00,
                'description' => 'Power management IC for Android Snapdragon boards',
            ],
        ];

        foreach ($items as $item) {
            $exists = DB::table('items')->where('item_code', $item['item_code'])->exists();
            if (!$exists) {
                DB::table('items')->insert([
                    'item_code' => $item['item_code'],
                    'item_name' => $item['item_name'],
                    'suppliers_id' => $supplierId,
                    'category_id' => $categoryIds[$item['category']] ?? null,
                    'quantity' => $item['quantity'],
                    'minimum_qty' => $item['minimum_qty'],
                    'purchase_price' => $item['purchase_price'],
                    'retail_price' => $item['retail_price'],
                    'wholesale_price' => $item['wholesale_price'],
                    'start_qty' => $item['quantity'],
                    'image_path' => null,
                    'status_id' => 1,
                    'description' => $item['description'],
                    'created_at' => $timestamp,
                    'updated_at' => $timestamp,
                ]);
            }
        }
    }
}
