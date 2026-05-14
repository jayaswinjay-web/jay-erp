<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fixed_assets', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->ulid('company_id')->constrained('companies')->cascadeOnDelete();
            $table->string('name');
            $table->string('category');
            $table->string('asset_code')->unique();
            $table->date('purchase_date');
            $table->decimal('purchase_cost', 15, 2);
            $table->integer('useful_life_years');
            $table->enum('depreciation_method', ['straight_line', 'declining_balance', 'units_of_production']);
            $table->decimal('salvage_value', 15, 2);
            $table->decimal('current_value', 15, 2);
            $table->enum('status', ['active', 'disposed', 'sold', 'maintenance']);
            $table->ulid('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->string('location')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fixed_assets');
    }
};
