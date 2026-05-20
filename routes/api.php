<?php

use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
    Route::get('dashboard/kpis', function () {
        return response()->json([]);
    });
});
