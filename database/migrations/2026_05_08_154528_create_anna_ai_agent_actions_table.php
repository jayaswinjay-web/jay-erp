<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('anna_ai_agent_actions', function (Blueprint $table) {
            $table->id();
            $table->string('conversation_id')->nullable();
            $table->string('action_type');
            $table->string('module')->nullable();
            $table->string('model_class')->nullable();
            $table->string('record_id')->nullable();
            $table->json('payload')->nullable();
            $table->json('result')->nullable();
            $table->string('status')->default('pending');
            $table->text('error')->nullable();
            $table->ulid('user_id')->nullable();
            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
            $table->ulid('company_id')->nullable();
            $table->foreign('company_id')->references('id')->on('companies')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('anna_ai_agent_actions');
    }
};
