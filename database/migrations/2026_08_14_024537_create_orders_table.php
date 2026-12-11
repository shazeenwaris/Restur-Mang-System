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
    Schema::create('orders', function (Blueprint $table) {
        $table->id();
        $table->foreignId('restaurant_id')->constrained()->cascadeOnDelete();
        $table->foreignId('table_id')->nullable()->constrained('tables')->nullOnDelete();
        $table->foreignId('staff_id')->constrained('users')->cascadeOnDelete();
        $table->enum('order_type', ['dine_in', 'takeaway', 'delivery']);
        $table->enum('status', ['pending', 'preparing', 'ready', 'served', 'cancelled'])->default('pending');
        $table->decimal('subtotal', 10, 2)->default(0);
        $table->decimal('tax_amount', 10, 2)->default(0);
        $table->decimal('discount_amount', 10, 2)->default(0);
        $table->decimal('total', 10, 2)->default(0);
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('orders');
}
};
