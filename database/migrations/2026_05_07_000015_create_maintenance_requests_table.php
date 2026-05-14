<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('maintenance_requests', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->ulid('equipment_id')->constrained('maintenance_equipment')->cascadeOnDelete();
            $table->ulid('requested_by')->constrained('users')->cascadeOnDelete();
            $table->ulid('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->text('description');
            $table->enum('priority', ['low', 'medium', 'high', 'urgent']);
            $table->enum('status', ['requested', 'approved', 'in_progress', 'completed', 'cancelled']);
            $table->date('scheduled_date')->nullable();
            $table->date('completed_date')->nullable();
            $table->decimal('cost', 15, 2)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('maintenance_requests');
    }
};
