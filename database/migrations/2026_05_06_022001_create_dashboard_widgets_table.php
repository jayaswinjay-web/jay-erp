<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('dashboard_widgets', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->ulid('custom_dashboard_id');
            $table->string('widget_type'); // kpi, chart, table, summary
            $table->string('title');
            $table->string('data_source'); // revenue, expenses, leads, etc.
            $table->string('chart_type')->nullable(); // bar, line, pie, doughnut
            $table->integer('position_x')->default(0);
            $table->integer('position_y')->default(0);
            $table->integer('width')->default(1);
            $table->integer('height')->default(1);
            $table->json('settings')->nullable();
            $table->timestamps();
            
            $table->foreign('custom_dashboard_id')->references('id')->on('custom_dashboards')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dashboard_widgets');
    }
};
