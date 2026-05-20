<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('budgets', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->ulid('company_id');
            $table->ulid('account_id')->nullable();
            $table->ulid('department_id')->nullable();
            $table->integer('fiscal_year');
            $table->integer('period')->comment('Month 1-12');
            $table->decimal('budgeted_amount', 15, 2);
            $table->timestamps();

            $table->unique(['company_id', 'account_id', 'department_id', 'fiscal_year', 'period'], 'uq_budgets_comp_acct_dept_fy_period');

            $table->foreign('company_id')->references('id')->on('companies')->onDelete('cascade');
            $table->foreign('account_id')->references('id')->on('chart_of_accounts')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('budgets');
    }
};
