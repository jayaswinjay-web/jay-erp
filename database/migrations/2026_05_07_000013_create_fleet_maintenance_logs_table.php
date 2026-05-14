<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fleet_maintenance_logs', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->ulid('vehicle_id')->constrained('fleet_vehicles')->cascadeOnDelete();
            $table->string('maintenance_type');
            $table->text('description');
            $table->string('service_provider')->nullable();
            $table->decimal('cost', 15, 2);
            $table->integer('odometer_at_service');
            $table->date('service_date');
            $table->date('next_service_date')->nullable();
            $table->enum('status', ['scheduled', 'in_progress', 'completed']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fleet_maintenance_logs');
    }
};
