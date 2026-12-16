<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Nullify orphaned references before re-pointing FKs from pooja_products to items
        DB::statement('UPDATE sales_items SET items_id = NULL WHERE items_id IS NOT NULL AND items_id NOT IN (SELECT id FROM items)');
        DB::statement('UPDATE hold_order_items SET items_id = NULL WHERE items_id IS NOT NULL AND items_id NOT IN (SELECT id FROM items)');
        DB::statement('DELETE FROM sales_return_items WHERE item_id NOT IN (SELECT id FROM items)');

        Schema::table('sales_items', function (Blueprint $table) {
            $table->dropForeign('sales_items_items_id_foreign');
            $table->foreign('items_id')
                ->references('id')
                ->on('items')
                ->onDelete('cascade');
        });

        Schema::table('hold_order_items', function (Blueprint $table) {
            $table->dropForeign('hold_order_items_items_id_foreign');
            $table->foreign('items_id')
                ->references('id')
                ->on('items')
                ->onDelete('cascade');
        });

        Schema::table('sales_return_items', function (Blueprint $table) {
            $table->dropForeign('sales_return_items_item_id_foreign');
            $table->foreign('item_id')
                ->references('id')
                ->on('items')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sales_items', function (Blueprint $table) {
            $table->dropForeign(['items_id']);
            $table->foreign('items_id', 'sales_items_items_id_foreign')
                ->references('id')
                ->on('pooja_products')
                ->onDelete('cascade');
        });

        Schema::table('hold_order_items', function (Blueprint $table) {
            $table->dropForeign(['items_id']);
            $table->foreign('items_id', 'hold_order_items_items_id_foreign')
                ->references('id')
                ->on('pooja_products')
                ->onDelete('cascade');
        });

        Schema::table('sales_return_items', function (Blueprint $table) {
            $table->dropForeign(['item_id']);
            $table->foreign('item_id', 'sales_return_items_item_id_foreign')
                ->references('id')
                ->on('pooja_products')
                ->onDelete('cascade');
        });
    }
};
