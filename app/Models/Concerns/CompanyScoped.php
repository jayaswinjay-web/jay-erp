<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

trait CompanyScoped
{
    public static function bootCompanyScoped(): void
    {
        static::creating(function ($model) {
            $companyId = session('active_company_id');
            if (!$companyId && auth()->check()) {
                $companyId = auth()->user()->companies()->first()?->id;
            }
            if ($companyId && !$model->company_id) {
                $model->company_id = $companyId;
            }
        });
        
        static::addGlobalScope('company', function (Builder $builder) {
            $companyId = session('active_company_id');
            if (!$companyId && auth()->check()) {
                $companyId = auth()->user()->companies()->first()?->id;
            }
            if ($companyId) {
                $builder->where('company_id', $companyId);
            }
        });
    }
    
    public function company(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Company::class);
    }
    
    public function scopeCompany(Builder $query, string $companyId): Builder
    {
        return $query->where('company_id', $companyId);
    }
    
    public function scopeInCompany(Builder $query, array $companyIds): Builder
    {
        return $query->whereIn('company_id', $companyIds);
    }
}