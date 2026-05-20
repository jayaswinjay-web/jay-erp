<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->ulid('company_id');
            $table->ulid('product_id');
            $table->ulid('warehouse_id');
            $table->ulid('location_id')->nullable();
            $table->decimal('quantity_on_hand', 15, 2)->default(0);
            $table->decimal('quantity_available', 15, 2)->default(0);
            $table->decimal('quantity_reserved', 15, 2)->default(0);
            $table->timestamps();

            $table->unique(['company_id', 'product_id', 'warehouse_id']);

            $table->foreign('company_id')->references('id')->on('companies')->onDelete('cascade');
            $table->foreign('product_id')->references('id')->on('products')->onDelete('cascade');
            $table->foreign('warehouse_id')->references('id')->on('warehouses')->onDelete('cascade');
            $table->foreign('location_id')->references('id')->on('warehouse_locations')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock');
    }
};
