<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('anna_ai_messages', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->ulid('conversation_id')->constrained('anna_ai_conversations')->cascadeOnDelete();
            $table->enum('role', ['user', 'assistant', 'system']);
            $table->text('content');
            $table->json('chart_data')->nullable();
            $table->string('action_executed')->nullable();
            $table->json('action_result')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('anna_ai_messages');
    }
};
