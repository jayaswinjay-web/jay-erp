@extends('layouts.app')

@section('title', 'Super Admin - JAY ERP')

@section('content')
<div class="p-6">
    <div class="mb-6">
        <h2 class="text-xl font-bold text-slate-900">Super Admin Dashboard</h2>
        <p class="text-sm text-slate-500">Manage JAY ERP</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white border border-slate-200 rounded-lg p-5">
            <p class="text-sm text-slate-500">Total Companies</p>
            <p class="text-2xl font-bold text-slate-900">{{ $stats['total_companies'] }}</p>
        </div>
        <div class="bg-white border border-slate-200 rounded-lg p-5">
            <p class="text-sm text-slate-500">Active Companies</p>
            <p class="text-2xl font-bold text-green-600">{{ $stats['active_companies'] }}</p>
        </div>
        <div class="bg-white border border-slate-200 rounded-lg p-5">
            <p class="text-sm text-slate-500">Total Users</p>
            <p class="text-2xl font-bold text-slate-900">{{ $stats['total_users'] }}</p>
        </div>
        <div class="bg-white border border-slate-200 rounded-lg p-5">
            <p class="text-sm text-slate-500">Promo Codes</p>
            <p class="text-2xl font-bold text-slate-900">{{ $stats['total_promo_codes'] }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white border border-slate-200 rounded-lg p-5">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-sm font-semibold text-slate-900">Recent Companies</h3>
                <a href="{{ route('super-admin.companies') }}" class="text-xs text-[#0F4C81]">View All</a>
            </div>
            @forelse($recentCompanies as $company)
            <div class="flex items-center justify-between py-2 border-b border-slate-100">
                <div>
                    <p class="text-sm text-slate-900">{{ $company->name }}</p>
                    <p class="text-xs text-slate-500">{{ $company->email }}</p>
                </div>
                <span class="px-2 py-1 rounded-full text-xs font-medium {{ $company->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-slate-100 text-slate-800' }}">
                    {{ $company->status }}
                </span>
            </div>
            @empty
            <p class="text-sm text-slate-500">No companies yet</p>
            @endforelse
        </div>

        <div class="bg-white border border-slate-200 rounded-lg p-5">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-sm font-semibold text-slate-900">Recent Promo Codes</h3>
                <a href="{{ route('super-admin.promo-codes') }}" class="text-xs text-[#0F4C81]">View All</a>
            </div>
            @forelse($recentPromoCodes as $promo)
            <div class="flex items-center justify-between py-2 border-b border-slate-100">
                <div>
                    <p class="text-sm font-mono text-slate-900">{{ $promo->code }}</p>
                    <p class="text-xs text-slate-500">{{ $promo->company_name ?? 'No company' }}</p>
                </div>
                <span class="px-2 py-1 rounded-full text-xs font-medium {{ $promo->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-slate-100 text-slate-800' }}">
                    {{ $promo->type }}
                </span>
            </div>
            @empty
            <p class="text-sm text-slate-500">No promo codes yet</p>
            @endforelse
        </div>
    </div>
</div>
@endsection