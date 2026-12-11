<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('restaurants', function (Blueprint $table) {
            $table->string('slug')->nullable()->unique()->after('name');
        });

        // Pehle se maujood restaurants ko slug do (naam se, jaise "demo-restaurant")
        DB::table('restaurants')->orderBy('id')->get()->each(function ($r) {
            $base = Str::slug($r->name) ?: 'restaurant';
            $slug = $base;
            $i = 2;
            while (DB::table('restaurants')->where('slug', $slug)->where('id', '!=', $r->id)->exists()) {
                $slug = $base . '-' . $i++;
            }
            DB::table('restaurants')->where('id', $r->id)->update(['slug' => $slug]);
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->string('code', 12)->nullable()->unique()->after('id');
            $table->string('customer_name')->nullable();
            $table->string('customer_phone', 20)->nullable();
            $table->string('table_label', 20)->nullable();
            $table->string('note', 300)->nullable();
            $table->string('source', 20)->default('staff');
        });

        // Online order ka koi staff nahi hota, isliye staff_id khali ho sakta hai
        Schema::table('orders', function (Blueprint $table) {
            $table->unsignedBigInteger('staff_id')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropUnique(['code']);
            $table->dropColumn(['code', 'customer_name', 'customer_phone', 'table_label', 'note', 'source']);
        });

        Schema::table('restaurants', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->dropColumn('slug');
        });
    }
};