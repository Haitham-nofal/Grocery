<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('preferred_delivery_time', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained();
            $table->enum('preferred_time', ['morning', 'afternoon', 'evening']);
            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('preferred_delivery_time');
    }
};
