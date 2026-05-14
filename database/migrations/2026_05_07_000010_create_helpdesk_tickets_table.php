<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('helpdesk_tickets', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->ulid('company_id')->constrained('companies')->cascadeOnDelete();
            $table->string('ticket_number')->unique();
            $table->ulid('customer_id')->nullable()->constrained('customers')->nullOnDelete();
            $table->string('subject');
            $table->text('description');
            $table->string('category');
            $table->enum('priority', ['low', 'medium', 'high', 'urgent']);
            $table->enum('status', ['new', 'open', 'in_progress', 'resolved', 'closed', 'cancelled']);
            $table->ulid('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->ulid('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->date('due_date')->nullable();
            $table->timestamp('resolved_at')->nullable();
            $table->integer('satisfaction_rating')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('helpdesk_tickets');
    }
};
