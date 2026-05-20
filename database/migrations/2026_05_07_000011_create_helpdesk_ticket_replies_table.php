<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('helpdesk_ticket_replies', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->ulid('ticket_id')->constrained('helpdesk_tickets')->cascadeOnDelete();
            $table->ulid('user_id')->constrained('users')->cascadeOnDelete();
            $table->text('message');
            $table->boolean('is_internal')->default(false);
            $table->json('attachments')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('helpdesk_ticket_replies');
    }
};
