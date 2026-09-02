<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_methods', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained();
            $table->string('type');
            $table->string('stripe_token');
            $table->string('last_four');
            $table->boolean('is_default');
            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_methods');
    }
};
