<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('stock_updates', function (Blueprint $table) {
            //
            // Drop the old foreign key
            $table->dropForeign('stock_updates_pooja_id_foreign');
            
            // Add new foreign key to items table
            $table->foreign('items_id')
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
        Schema::table('stock_updates', function (Blueprint $table) {
            //
            // Drop the new foreign key
            $table->dropForeign(['items_id']);
            
            // Restore the old foreign key
            $table->foreign('items_id', 'stock_updates_pooja_id_foreign')
                  ->references('id')
                  ->on('pooja_products')
                  ->onDelete('cascade');
        });
    }
};
