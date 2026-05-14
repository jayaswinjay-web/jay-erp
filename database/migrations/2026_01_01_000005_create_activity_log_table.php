<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activity_log', function (Blueprint $table) {
            $table->id();
            $table->ulid('company_id')->nullable();
            $table->string('log_name')->nullable();
            $table->string('description');
            $table->string('subject_id')->nullable();
            $table->string('subject_type')->nullable();
            $table->string('causer_id')->nullable();
            $table->string('causer_type')->nullable();
            $table->json('properties')->nullable();
            $table->uuid('batch_uuid')->nullable();
            $table->string('event')->nullable();
            $table->timestampsTz();

            $table->index('company_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_log');
    }
};
