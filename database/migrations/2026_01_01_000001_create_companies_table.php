<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('companies', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->string('name');
            $table->string('logo')->nullable();
            $table->string('address_line1');
            $table->string('address_line2')->nullable();
            $table->string('city');
            $table->string('state');
            $table->string('postal_code');
            $table->string('country');
            $table->string('phone');
            $table->string('email');
            $table->string('website')->nullable();
            $table->string('tax_id')->nullable();
            $table->integer('fiscal_year_start_month')->default(1);
            $table->string('currency')->default('USD');
            $table->string('currency_symbol')->default('$');
            $table->string('date_format')->default('Y-m-d');
            $table->string('number_format')->default('dot_comma');
            $table->string('timezone')->default('UTC');
            $table->string('industry')->nullable();
            $table->string('company_size')->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->json('custom_fields')->nullable();
            $table->ulid('created_by')->nullable();
            $table->ulid('updated_by')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('companies');
    }
};
