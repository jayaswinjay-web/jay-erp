<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $tables = ['invoices', 'bills', 'payments', 'quotes', 'sales_orders', 'purchase_orders', 'expenses'];

        foreach ($tables as $tableName) {
            Schema::table($tableName, function (Blueprint $table) {
                $table->ulid('currency_id')->nullable()->constrained('currencies')->nullOnDelete();
                $table->decimal('exchange_rate', 15, 6)->nullable();
                $table->decimal('amount_in_base_currency', 15, 2)->nullable();
            });
        }
    }

    public function down(): void
    {
        $tables = ['invoices', 'bills', 'payments', 'quotes', 'sales_orders', 'purchase_orders', 'expenses'];

        foreach ($tables as $tableName) {
            Schema::table($tableName, function (Blueprint $table) {
                $table->dropForeign(['currency_id']);
                $table->dropColumn(['currency_id', 'exchange_rate', 'amount_in_base_currency']);
            });
        }
    }
};
