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
        Schema::table('order', function (Blueprint $table) {
            $table->enum('status', ['pending', 'processing', 'shipped', 'delivered', 'cancelled', 'canceled', 'returned'])->default('pending')->change();
            $table->enum('delivery_speed', ['standard', 'standerd', 'priority'])->default('standard')->change();
        });

        DB::table('order')->where('status', 'canceled')->update(['status' => 'cancelled']);
        DB::table('order')->where('delivery_speed', 'standerd')->update(['delivery_speed' => 'standard']);

        Schema::table('order', function (Blueprint $table) {
            $table->enum('status', ['pending', 'processing', 'shipped', 'delivered', 'cancelled', 'returned'])->default('pending')->change();
            $table->enum('delivery_speed', ['standard', 'priority'])->default('standard')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('order', function (Blueprint $table) {
            $table->enum('status', ['shipped', 'canceled', 'pending', 'returned'])->default('pending')->change();
            $table->enum('delivery_speed', ['standerd', 'priority'])->default('standerd')->change();
        });
    }
};
