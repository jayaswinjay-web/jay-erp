<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('leads', function (Blueprint $table) {
            $table->index(['company_id', 'status', 'priority']);
            $table->index(['company_id', 'assigned_to']);
            $table->index(['company_id', 'source']);
            $table->index(['company_id', 'created_at']);
        });

        Schema::table('customers', function (Blueprint $table) {
            $table->index(['company_id', 'status']);
            $table->index(['company_id', 'category']);
            $table->index(['company_id', 'outstanding_balance']);
        });

        Schema::table('invoices', function (Blueprint $table) {
            $table->index(['company_id', 'invoice_date']);
            $table->index(['company_id', 'recurring']);
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->index(['company_id', 'payment_date']);
            $table->index(['company_id', 'payment_method']);
        });

        Schema::table('products', function (Blueprint $table) {
            $table->index(['company_id', 'name']);
            $table->index(['company_id', 'has_batch_tracking']);
            $table->index(['company_id', 'has_expiry_tracking']);
        });

        Schema::table('stock_movements', function (Blueprint $table) {
            $table->index(['company_id', 'reference_type', 'reference_id']);
        });

        Schema::table('purchase_orders', function (Blueprint $table) {
            $table->index(['company_id', 'po_date']);
        });

        Schema::table('bills', function (Blueprint $table) {
            $table->index(['company_id', 'bill_date']);
        });

        Schema::table('expenses', function (Blueprint $table) {
            $table->index(['company_id', 'expense_date']);
            $table->index(['company_id', 'status']);
        });

        Schema::table('employees', function (Blueprint $table) {
            $table->index(['company_id', 'status']);
            $table->index(['company_id', 'employment_type']);
            $table->index(['company_id', 'department_id']);
        });

        Schema::table('projects', function (Blueprint $table) {
            $table->index(['company_id', 'status']);
            $table->index(['company_id', 'start_date']);
        });

        Schema::table('tasks', function (Blueprint $table) {
            $table->index(['company_id', 'milestone_id']);
            $table->index(['company_id', 'priority']);
            $table->index(['company_id', 'due_date']);
        });

        Schema::table('journal_entries', function (Blueprint $table) {
            $table->index(['company_id', 'reference_type', 'reference_id']);
        });

        Schema::table('attendance', function (Blueprint $table) {
            $table->index(['company_id', 'status']);
        });

        Schema::table('leave_applications', function (Blueprint $table) {
            $table->index(['company_id', 'status']);
            $table->index(['company_id', 'start_date']);
        });

        Schema::table('payroll_entries', function (Blueprint $table) {
            $table->index(['company_id', 'status']);
        });

        Schema::table('applicants', function (Blueprint $table) {
            $table->index(['company_id', 'status']);
            $table->index(['company_id', 'job_position_id']);
        });

        Schema::table('work_orders', function (Blueprint $table) {
            $table->index(['company_id', 'status']);
            $table->index(['company_id', 'start_date']);
        });
    }

    public function down(): void
    {
        Schema::table('leads', function (Blueprint $table) {
            $table->dropIndex(['company_id', 'status', 'priority']);
            $table->dropIndex(['company_id', 'assigned_to']);
            $table->dropIndex(['company_id', 'source']);
            $table->dropIndex(['company_id', 'created_at']);
        });

        Schema::table('customers', function (Blueprint $table) {
            $table->dropIndex(['company_id', 'status']);
            $table->dropIndex(['company_id', 'category']);
            $table->dropIndex(['company_id', 'outstanding_balance']);
        });

        Schema::table('invoices', function (Blueprint $table) {
            $table->dropIndex(['company_id', 'invoice_date']);
            $table->dropIndex(['company_id', 'recurring']);
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->dropIndex(['company_id', 'payment_date']);
            $table->dropIndex(['company_id', 'payment_method']);
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex(['company_id', 'name']);
            $table->dropIndex(['company_id', 'has_batch_tracking']);
            $table->dropIndex(['company_id', 'has_expiry_tracking']);
        });

        Schema::table('stock_movements', function (Blueprint $table) {
            $table->dropIndex(['company_id', 'reference_type', 'reference_id']);
        });

        Schema::table('purchase_orders', function (Blueprint $table) {
            $table->dropIndex(['company_id', 'po_date']);
        });

        Schema::table('bills', function (Blueprint $table) {
            $table->dropIndex(['company_id', 'bill_date']);
        });

        Schema::table('expenses', function (Blueprint $table) {
            $table->dropIndex(['company_id', 'expense_date']);
            $table->dropIndex(['company_id', 'status']);
        });

        Schema::table('employees', function (Blueprint $table) {
            $table->dropIndex(['company_id', 'status']);
            $table->dropIndex(['company_id', 'employment_type']);
            $table->dropIndex(['company_id', 'department_id']);
        });

        Schema::table('projects', function (Blueprint $table) {
            $table->dropIndex(['company_id', 'status']);
            $table->dropIndex(['company_id', 'start_date']);
        });

        Schema::table('tasks', function (Blueprint $table) {
            $table->dropIndex(['company_id', 'milestone_id']);
            $table->dropIndex(['company_id', 'priority']);
            $table->dropIndex(['company_id', 'due_date']);
        });

        Schema::table('journal_entries', function (Blueprint $table) {
            $table->dropIndex(['company_id', 'reference_type', 'reference_id']);
        });

        Schema::table('attendance', function (Blueprint $table) {
            $table->dropIndex(['company_id', 'status']);
        });

        Schema::table('leave_applications', function (Blueprint $table) {
            $table->dropIndex(['company_id', 'status']);
            $table->dropIndex(['company_id', 'start_date']);
        });

        Schema::table('payroll_entries', function (Blueprint $table) {
            $table->dropIndex(['company_id', 'status']);
        });

        Schema::table('applicants', function (Blueprint $table) {
            $table->dropIndex(['company_id', 'status']);
            $table->dropIndex(['company_id', 'job_position_id']);
        });

        Schema::table('work_orders', function (Blueprint $table) {
            $table->dropIndex(['company_id', 'status']);
            $table->dropIndex(['company_id', 'start_date']);
        });
    }
};
