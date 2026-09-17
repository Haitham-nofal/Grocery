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
        Schema::create('support_agent_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->string('department')->default('general');
            $table->unsignedTinyInteger('max_concurrent_chats')->default(3);
            $table->enum('status', ['available', 'busy', 'away', 'offline'])->default('offline');
            $table->time('shift_start')->nullable();
            $table->time('shift_end')->nullable();
            $table->string('internal_extension')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('support_agent_profiles');
    }
};
