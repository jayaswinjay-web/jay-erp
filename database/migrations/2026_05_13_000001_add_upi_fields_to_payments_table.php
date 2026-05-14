<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            if (!Schema::hasColumn('payments', 'status')) {
                $table->string('status')->default('pending')->after('payment_method');
            }
            if (!Schema::hasColumn('payments', 'gateway_id')) {
                $table->ulid('gateway_id')->nullable()->after('status');
                $table->foreign('gateway_id')->references('id')->on('payment_gateways')->onDelete('set null');
            }
            if (!Schema::hasColumn('payments', 'paid_at')) {
                $table->timestamp('paid_at')->nullable()->after('gateway_id');
            }
            if (!Schema::hasColumn('payments', 'is_reconciled')) {
                $table->boolean('is_reconciled')->default(false)->after('paid_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropForeign(['gateway_id']);
            $table->dropColumn(['status', 'gateway_id', 'paid_at', 'is_reconciled']);
        });
    }
};
