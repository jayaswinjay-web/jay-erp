<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bom_items', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->ulid('bom_id');
            $table->ulid('product_id');
            $table->decimal('quantity', 15, 2);
            $table->string('unit_of_measure');
            $table->timestamps();

            $table->foreign('bom_id')->references('id')->on('bills_of_materials')->onDelete('cascade');
            $table->foreign('product_id')->references('id')->on('products')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bom_items');
    }
};
