<?php

namespace App\Http\Controllers\Concerns;

use App\Models\Company;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

trait ScopesCompany
{
    protected function currentCompany(): ?Company
    {
        $companyId = session('active_company_id');
        
        if ($companyId) {
            return Company::find($companyId);
        }
        
        if (Auth::check()) {
            $userId = Auth::id();
            $companyId = DB::table('company_user')
                ->where('user_id', $userId)
                ->value('company_id');
            
            if ($companyId) {
                return Company::find($companyId);
            }
        }
        
        return null;
    }
}