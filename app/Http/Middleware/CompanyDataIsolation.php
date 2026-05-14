<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CompanyDataIsolation
{
    public function handle(Request $request, Closure $next): Response
    {
        $companyId = session('active_company_id');
        
        if (!$companyId && $request->user()) {
            $companyId = $request->user()->companies()->first()?->id;
        }
        
        if (!$companyId) {
            return response()->json(['error' => 'No company selected'], 403);
        }
        
        // Inject company_id into request for all queries
        $request->attributes->set('company_id', $companyId);
        $request->attributes->set('company_scope', true);
        
        return $next($request);
    }
}