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
    Schema::table('users', function (Blueprint $table) {
        $table->foreignId('restaurant_id')->nullable()->after('id')->constrained()->nullOnDelete();
        $table->string('role')->default('staff')->after('email');
        $table->string('phone')->nullable()->after('role');
        $table->string('profile_image')->nullable()->after('phone');
        $table->softDeletes();
    });
}

    /**
     * Reverse the migrations.
     */public function down(): void
{
    Schema::table('users', function (Blueprint $table) {
        $table->dropForeign(['restaurant_id']);
        $table->dropColumn(['restaurant_id', 'role', 'phone', 'profile_image', 'deleted_at']);
    });
}
 
};
