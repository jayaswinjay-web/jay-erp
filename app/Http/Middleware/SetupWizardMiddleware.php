<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class SetupWizardMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if (!$user) {
            return $next($request);
        }

        $company = app('active_company');

        if (!$company) {
            return redirect()->route('setup.wizard');
        }

        return $next($request);
    }
}
