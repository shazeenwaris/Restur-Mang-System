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
    Schema::create('tables', function (Blueprint $table) {
        $table->id();
        $table->foreignId('restaurant_id')->constrained()->cascadeOnDelete();
        $table->string('table_number');
        $table->enum('status', ['free', 'occupied', 'reserved'])->default('free');
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('tables');
}
};
