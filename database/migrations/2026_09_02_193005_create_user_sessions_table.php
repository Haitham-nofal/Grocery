<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained();
            $table->string('device_name');
            $table->string('ip_address');
            $table->boolean('is_current');
            $table->timestamp('last_active');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_sessions');
    }
};
