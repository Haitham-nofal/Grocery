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
        if (! Schema::hasColumn('support_tickets', 'priority')) {
            Schema::table('support_tickets', function (Blueprint $table) {
                $table->string('priority')->default('medium');
                $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('sla_due_at')->nullable();
                $table->timestamp('escalated_at')->nullable();
                $table->timestamp('resolved_at')->nullable();
                $table->timestamp('updated_at')->nullable();
            });
        }

        if (! Schema::hasTable('support_ticket_messages')) {
            Schema::create('support_ticket_messages', function (Blueprint $table) {
                $table->id();
                $table->foreignId('support_ticket_id')->constrained('support_tickets')->cascadeOnDelete();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->string('sender_type')->default('customer');
                $table->text('message');
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('support_ticket_messages');

        if (Schema::hasColumn('support_tickets', 'priority')) {
            Schema::table('support_tickets', function (Blueprint $table) {
                $table->dropForeign(['assigned_to']);
                $table->dropColumn([
                    'priority',
                    'assigned_to',
                    'sla_due_at',
                    'escalated_at',
                    'resolved_at',
                    'updated_at',
                ]);
            });
        }
    }
};
