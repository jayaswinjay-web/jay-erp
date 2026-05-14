<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('two_factor_enabled')->default(false)->after('last_login_ip');
            $table->string('two_factor_secret')->nullable()->after('two_factor_enabled');
            $table->json('backup_codes')->nullable()->after('two_factor_secret');
            $table->timestamp('password_changed_at')->nullable()->after('backup_codes');
            $table->json('password_history')->nullable()->after('password_changed_at');
            $table->boolean('force_password_change')->default(false)->after('password_history');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'two_factor_enabled',
                'two_factor_secret', 
                'backup_codes',
                'password_changed_at',
                'password_history',
                'force_password_change',
            ]);
        });
    }
};