<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('knowledge_articles', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->ulid('company_id')->constrained('companies')->cascadeOnDelete();
            $table->ulid('category_id')->nullable()->constrained('knowledge_articles')->nullOnDelete();
            $table->string('title');
            $table->longText('content');
            $table->json('tags')->nullable();
            $table->boolean('is_published')->default(false);
            $table->integer('views')->default(0);
            $table->ulid('author_id')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('knowledge_articles');
    }
};
