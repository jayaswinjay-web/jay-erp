<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ScopesCompany;
use App\Models\Company;
use App\Models\PromoCode;
use App\Models\User;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Lead;
use App\Models\Customer;
use Illuminate\Http\Request;

class CompanySettingsController extends Controller
{
    use ScopesCompany;

    public function edit()
    {
        $company = $this->currentCompany();
        
        return view('settings.company', compact('company'));
    }

    public function update(Request $request)
    {
        $company = $this->currentCompany();
        
        $company->update($request->validated());
        return redirect()->route('settings.company.edit')->with('success', 'Settings updated successfully');
    }

    public function superAdminDashboard()
    {
        if (!auth()->user()->hasRole('Super Admin')) {
            abort(403, 'Super admin access required');
        }

        $stats = [
            'total_companies' => Company::count(),
            'active_companies' => Company::where('status', 'active')->count(),
            'total_users' => User::count(),
            'total_promo_codes' => PromoCode::count(),
            'promo_codes_used' => PromoCode::where('uses_count', '>', 0)->count(),
        ];

        $recentCompanies = Company::orderBy('created_at', 'desc')->limit(5)->get();
        $recentPromoCodes = PromoCode::orderBy('created_at', 'desc')->limit(5)->get();

        return view('super-admin.dashboard', compact('stats', 'recentCompanies', 'recentPromoCodes'));
    }

    public function superAdmin()
    {
        if (!auth()->user()->hasRole('Super Admin')) {
            abort(403, 'Super admin access required');
        }

        $companies = Company::withCount('users')->orderBy('created_at', 'desc')->paginate(20);
        return view('super-admin.companies', compact('companies'));
    }

    public function companyDetail($id)
    {
        if (!auth()->user()->hasRole('Super Admin')) {
            abort(403, 'Super admin access required');
        }

        $company = Company::withCount('users')->findOrFail($id);
        $users = $company->users()->limit(10)->get();
        
        $stats = [
            'total_invoices' => Invoice::where('company_id', $company->id)->count(),
            'total_payments' => Payment::where('company_id', $company->id)->sum('amount') ?? 0,
            'total_leads' => Lead::where('company_id', $company->id)->count(),
            'total_customers' => Customer::where('company_id', $company->id)->count(),
        ];

        return view('super-admin.company-detail', compact('company', 'users', 'stats'));
    }

    public function companyUpdateStatus(Request $request, $id)
    {
        if (!auth()->user()->hasRole('Super Admin')) {
            abort(403, 'Super admin access required');
        }

        $company = Company::findOrFail($id);
        $company->update(['status' => $request->status]);

        return back()->with('success', 'Company status updated');
    }

    public function companyDelete($id)
    {
        if (!auth()->user()->hasRole('Super Admin')) {
            abort(403, 'Super admin access required');
        }

        $company = Company::findOrFail($id);
        $company->delete();

        return redirect()->route('super-admin.companies')->with('success', 'Company deleted');
    }

    public function promoCodes(Request $request)
    {
        return app()->call([$this, 'promoCodesList']);
    }

    public function promoCodesList()
    {
        if (!auth()->user()->hasRole('Super Admin')) {
            abort(403, 'Super admin access required');
        }

        $promoCodes = PromoCode::orderBy('created_at', 'desc')->paginate(20);
        return view('super-admin.promo-codes', compact('promoCodes'));
    }

    public function promoCodesCreate(Request $request)
    {
        if (!auth()->user()->hasRole('Super Admin')) {
            abort(403, 'Super admin access required');
        }

        $data = $request->validate([
            'code' => 'required|string|max:255|unique:promo_codes,code',
            'type' => 'required|in:trial,enterprise,professional',
            'max_uses' => 'required|integer|min:1',
            'company_name' => 'nullable|string|max:255',
            'email' => 'nullable|email',
            'expires_at' => 'nullable|date',
        ]);

        PromoCode::create([
            'code' => strtoupper($data['code']),
            'type' => $data['type'],
            'max_uses' => $data['max_uses'],
            'company_name' => $data['company_name'] ?? null,
            'email' => $data['email'] ?? null,
            'expires_at' => $data['expires_at'] ?? null,
            'created_by' => auth()->id(),
            'status' => 'active',
        ]);

        return redirect()->route('super-admin.promo-codes')->with('success', 'Promo code created');
    }

    public function promoCodeDelete($id)
    {
        if (!auth()->user()->hasRole('Super Admin')) {
            abort(403, 'Super admin access required');
        }

        PromoCode::findOrFail($id)->delete();
        return back()->with('success', 'Promo code deleted');
    }
}