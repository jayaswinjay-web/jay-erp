<?php

use Illuminate\Support\Facades\Schedule;

Schedule::call(function () {
    app(\App\Services\InvoiceService::class)->markOverdue(app(\App\Services\CompanyContext::class)->current());
})->daily()->name('mark-overdue-invoices');

Schedule::call(function () {
    app(\App\Services\InvoiceService::class)->processRecurring(app(\App\Services\CompanyContext::class)->current());
})->daily()->name('process-recurring-invoices');

Schedule::call(function () {
    app(\App\Services\ReportService::class)->sendScheduledReports(app(\App\Services\CompanyContext::class)->current());
})->daily()->name('send-scheduled-reports');

Schedule::command('anna-ai:audit --type=full')->weekly()->sundays()->at('02:00')->name('anna-ai-weekly-audit');
Schedule::command('anna-ai:audit --type=quick')->daily()->at('03:00')->name('anna-ai-daily-audit');
