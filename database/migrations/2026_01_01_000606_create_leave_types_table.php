<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('leave_types', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->ulid('company_id');
            $table->string('name');
            $table->string('code')->unique();
            $table->string('color')->comment('Hex color');
            $table->boolean('is_paid')->default(true);
            $table->decimal('accrual_rate', 8, 2)->nullable();
            $table->integer('max_carry_forward')->nullable();
            $table->boolean('requires_approval')->default(true);
            $table->timestamps();

            $table->foreign('company_id')->references('id')->on('companies')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('leave_types');
    }
};
