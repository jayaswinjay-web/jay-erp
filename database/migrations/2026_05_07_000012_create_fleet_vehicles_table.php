<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fleet_vehicles', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->ulid('company_id')->constrained('companies')->cascadeOnDelete();
            $table->string('vehicle_number')->unique();
            $table->string('make');
            $table->string('model');
            $table->integer('year');
            $table->string('color')->nullable();
            $table->string('vin')->nullable();
            $table->date('registration_date');
            $table->date('registration_expiry');
            $table->string('insurance_provider')->nullable();
            $table->string('insurance_policy')->nullable();
            $table->date('insurance_expiry')->nullable();
            $table->integer('current_odometer')->default(0);
            $table->enum('status', ['active', 'maintenance', 'retired']);
            $table->ulid('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fleet_vehicles');
    }
};
