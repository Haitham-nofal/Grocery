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
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->enum('language', ['en', 'ar'])->default('en');
            $table->enum('mode', ['light', 'dark'])->default('light');
            $table->boolean('order_updated')->default(false);
            $table->boolean('promotional_email')->default(true);
            $table->boolean('nutrition_insights')->default(true);
            $table->boolean('price_alerts')->default(true);
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
