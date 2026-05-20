<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class CompanyScopeMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if (!$user) {
            return $next($request);
        }

        $company = null;
        $companyId = Session::get('active_company_id');

        if (!$companyId) {
            // Use DB query if no session
            $companyId = \Illuminate\Support\Facades\DB::table('company_user')
                ->where('user_id', $user->id)
                ->value('company_id');
            
            if ($companyId) {
                Session::put('active_company_id', $companyId);
            }
        }

        if ($companyId) {
            $company = \App\Models\Company::find($companyId);
        }

        if ($company) {
            app()->instance('active_company', $company);
        }

        return $next($request);
    }
}
