<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('subscriptions')) {
            Schema::create('subscriptions', function (Blueprint $table) {
                $table->ulid('id')->primary();
                $table->ulid('company_id')->constrained('companies')->cascadeOnDelete();
                $table->ulid('customer_id')->constrained('customers')->cascadeOnDelete();
                $table->ulid('product_id')->nullable()->constrained('products')->cascadeOnDelete();
                $table->string('plan_name');
                $table->enum('billing_cycle', ['daily', 'weekly', 'monthly', 'quarterly', 'yearly', 'custom']);
                $table->decimal('amount', 15, 2);
                $table->string('currency', 3);
                $table->date('start_date');
                $table->date('end_date')->nullable();
                $table->date('next_billing_date');
                $table->enum('status', ['draft', 'active', 'paused', 'cancelled', 'expired']);
                $table->boolean('auto_renew')->default(false);
                $table->timestamps();
                $table->softDeletes();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('subscriptions');
    }
};
