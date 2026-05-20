<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('maintenance_equipment', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->ulid('company_id')->constrained('companies')->cascadeOnDelete();
            $table->string('equipment_code')->unique();
            $table->string('name');
            $table->string('category')->nullable();
            $table->string('location')->nullable();
            $table->enum('status', ['operational', 'maintenance', 'broken', 'retired']);
            $table->date('purchase_date')->nullable();
            $table->date('warranty_expiry')->nullable();
            $table->ulid('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->date('last_maintenance_date')->nullable();
            $table->date('next_maintenance_date')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('maintenance_equipment');
    }
};
