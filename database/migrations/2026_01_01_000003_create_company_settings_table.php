<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('company_settings', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->ulid('company_id')->unique();
            $table->string('logo')->nullable();
            $table->string('favicon')->nullable();
            $table->string('primary_color')->default('#0F4C81');
            $table->string('secondary_color')->default('#1a6b9c');
            $table->text('custom_css')->nullable();
            $table->text('custom_js')->nullable();
            $table->json('whitelabel_settings')->nullable();
            $table->string('custom_domain')->nullable()->unique();
            $table->string('custom_email_from')->nullable();
            $table->string('custom_email_name')->nullable();
            $table->json('email_settings')->nullable();
            $table->json('features')->nullable();
            $table->integer('user_limit')->default(10);
            $table->integer('storage_limit_mb')->default(1024);
            $table->integer('api_calls_limit')->default(1000);
            $table->string('timezone')->default('UTC');
            $table->string('locale')->default('en');
            $table->string('currency')->default('USD');
            $table->string('date_format')->default('Y-m-d');
            $table->string('time_format')->default('H:i');
            $table->timestamps();

            $table->foreign('company_id')->references('id')->on('companies')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('company_settings');
    }
};