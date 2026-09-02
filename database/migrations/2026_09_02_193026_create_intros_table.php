<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('intros', function (Blueprint $table) {
            $table->id();
            $table->text('image');
            $table->string('title');
            $table->text('body');
            $table->boolean('is_active');
            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('intros');
    }
};
