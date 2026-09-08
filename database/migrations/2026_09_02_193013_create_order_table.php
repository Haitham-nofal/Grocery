<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained();
            $table->foreignId('address_id')
                ->nullable()
                ->constrained('addresses')
                ->nullOnDelete(); // Set address_id to null if the associated address is deleted
            $table->foreignId('coupon_id')->nullable()
                ->constrained('coupons')
                ->nullOnDelete();
            $table->decimal('subtotal', 10, 2);
            $table->decimal('tax', 10, 2)->nullable();
            $table->decimal('delivery_fee', 10, 2)->default(0);
            $table->decimal('total', 10, 2);
            $table->enum('status', ['shipped', 'canceled', 'pending', 'returned'])->default('pending');
            $table->enum('fulfillment_type', ['Pick-Up', 'delivery'])->default('delivery');
            $table->enum('schedule_delivery', ['deliver_now', 'deliver_later'])->default('deliver_now');
            $table->enum('delivery_speed', ['standerd', 'priority'])->default('standerd');
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order');
    }
};
