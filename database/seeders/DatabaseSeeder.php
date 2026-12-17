<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        // update sales_items_items_id_foreign foreign key to reference items table
        // \Illuminate\Support\Facades\DB::statement('ALTER TABLE sales_items DROP FOREIGN KEY sales_items_items_id_foreign');
        // \Illuminate\Support\Facades\DB::statement('ALTER TABLE sales_items ADD CONSTRAINT sales_items_items_id_foreign FOREIGN KEY (items_id) REFERENCES items (id)');

        $this->call([
            SettingsSeeder::class,
            WatchComponentsSeeder::class,
            MobileItemsSeeder::class,
        ]);
    }
}
