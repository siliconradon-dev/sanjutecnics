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
        Schema::create('watch_repairs', function (Blueprint $table) {
            $table->id();
            $table->string('job_no', 20)->unique();
            $table->string('customer_name', 255);
            $table->string('customer_mobile', 20);
            $table->text('item_description');
            $table->text('repair_description');
            $table->decimal('job_fee', 10, 2);
            $table->decimal('advance_fee', 10, 2)->default(0);
            $table->enum('status', ['Pending', 'Complete', 'Impossible'])->default('Pending');
            $table->date('start_date');
            $table->date('completion_date')->nullable();
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('watch_repairs');
    }
};
