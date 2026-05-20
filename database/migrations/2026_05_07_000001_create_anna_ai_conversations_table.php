<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('anna_ai_conversations', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->ulid('user_id')->constrained('users')->cascadeOnDelete();
            $table->ulid('company_id')->constrained('companies')->cascadeOnDelete();
            $table->string('title');
            $table->json('context')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('anna_ai_conversations');
    }
};
