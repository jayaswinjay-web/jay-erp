<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quality_checks', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->ulid('work_order_id');
            $table->ulid('checklist_id');
            $table->string('item_description');
            $table->enum('result', ['pass', 'fail']);
            $table->text('notes')->nullable();
            $table->ulid('checked_by')->nullable();
            $table->timestamp('checked_at');
            $table->timestamps();

            $table->foreign('work_order_id')->references('id')->on('work_orders')->onDelete('cascade');
            $table->foreign('checklist_id')->references('id')->on('quality_checklists')->onDelete('cascade');
            $table->foreign('checked_by')->references('id')->on('users')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quality_checks');
    }
};
