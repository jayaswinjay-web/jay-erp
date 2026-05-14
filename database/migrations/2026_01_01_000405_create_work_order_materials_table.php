<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('work_order_materials', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->ulid('work_order_id');
            $table->ulid('product_id');
            $table->decimal('quantity_planned', 15, 2);
            $table->decimal('quantity_used', 15, 2)->default(0);
            $table->timestamps();

            $table->foreign('work_order_id')->references('id')->on('work_orders')->onDelete('cascade');
            $table->foreign('product_id')->references('id')->on('products')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('work_order_materials');
    }
};
