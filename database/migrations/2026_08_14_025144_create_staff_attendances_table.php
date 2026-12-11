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
    Schema::create('staff_attendances', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->cascadeOnDelete();
        $table->foreignId('shift_id')->constrained()->cascadeOnDelete();
        $table->dateTime('clock_in')->nullable();
        $table->dateTime('clock_out')->nullable();
        $table->date('date');
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('staff_attendances');
}
};
