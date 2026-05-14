<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('promo_codes', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('description')->nullable();
            $table->string('company_id')->nullable()->index();
            $table->string('company_name')->nullable();
            $table->string('email')->nullable();
            $table->enum('type', ['trial', 'enterprise', 'professional'])->default('trial');
            $table->integer('max_uses')->default(1);
            $table->integer('uses_count')->default(0);
            $table->enum('status', ['active', 'used', 'expired', 'suspended'])->default('active');
            $table->timestamp('expires_at')->nullable();
            $table->timestamp('used_at')->nullable();
            $table->string('created_by')->nullable()->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('promo_codes');
    }
};