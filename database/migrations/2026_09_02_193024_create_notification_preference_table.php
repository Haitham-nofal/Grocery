<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notification_preference', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained();
            $table->boolean('order_confirmation')->default(true);
            $table->boolean('order_shipped')->default(true);
            $table->boolean('delivery_updates')->default(true);
            $table->boolean('push_notifications')->default(true);
            $table->boolean('account_security_alerts')->default(true);
            $table->boolean('payment_billing_notifications')->default(true);
            $table->boolean('cart_reminders')->default(true);
            $table->boolean('out_of_stock_alerts')->default(true);
            $table->boolean('sms_notifications')->default(true);
            $table->boolean('email_notifications')->default(true);
            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notification_preference');
    }
};
