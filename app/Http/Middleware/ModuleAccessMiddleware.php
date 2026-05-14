<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class ModuleAccessMiddleware
{
    public function handle(Request $request, Closure $next, $module)
    {
        $company = app('active_company');

        if (!$company) {
            return redirect()->route('settings.index')
                ->with('error', 'Please complete company setup first.');
        }

        $moduleSetting = \App\Models\ModuleSetting::where('company_id', $company->id)
            ->where('module', $module)
            ->first();

        if (!$moduleSetting || !$moduleSetting->is_enabled) {
            return redirect()->route('settings.index')
                ->with('error', 'This module is not enabled. Please enable it in settings.');
        }

        return $next($request);
    }
}
