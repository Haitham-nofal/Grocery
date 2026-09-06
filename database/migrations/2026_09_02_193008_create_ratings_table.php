<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ratings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained();
            $table->foreignId('user_id')->constrained();
            $table->text('comment');
            $table->enum('stars', [1, 2, 3, 4, 5]);
            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ratings');
    }
};
