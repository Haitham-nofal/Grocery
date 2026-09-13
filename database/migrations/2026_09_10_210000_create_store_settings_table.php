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
        Schema::create('store_settings', function (Blueprint $table) {
            $table->id();

            // Store Identity & Localization
            $table->string('store_name')->nullable();
            $table->string('store_tagline')->nullable();
            $table->string('store_email')->nullable();
            $table->string('store_phone')->nullable();
            $table->text('store_address')->nullable();
            $table->string('currency')->nullable()->default('EGP');
            $table->string('timezone')->nullable()->default('Africa/Cairo');

            // Operational Thresholds
            $table->string('operating_hours')->nullable();

            // Delivery Tariffs & SLA Targets
            $table->decimal('standard_delivery_fee', 8, 2)->nullable()->default(0.00);
            $table->decimal('priority_delivery_fee', 8, 2)->nullable()->default(0.00);
            $table->decimal('free_delivery_threshold', 8, 2)->nullable()->default(0.00);
            $table->unsignedInteger('priority_max_minutes')->nullable();
    
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('store_settings');
    }
};
