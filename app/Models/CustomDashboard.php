<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CustomDashboard extends Model
{
    use HasUlids;

    protected $table = 'custom_dashboards';

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = ['id',
        'company_id',
        'user_id',
        'name',
        'description',
        'is_default',
        'is_favorite',
        'layout',
        ];

    protected $casts = [
        'is_default' => 'boolean',
        'is_favorite' => 'boolean',
        'layout' => 'array',
    ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function widgets(): HasMany
    {
        return $this->hasMany(DashboardWidget::class, 'custom_dashboard_id');
    }

    public function sharedWith()
    {
        return $this->belongsToMany(User::class, 'dashboard_shares', 'dashboard_id', 'user_id')
            ->withPivot('can_edit');
    }

    public function scopeForUser($query, $userId, $companyId = null)
    {
        return $query->where(function ($q) use ($userId, $companyId) {
            $q->where('user_id', $userId);
            if ($companyId) {
                $q->orWhere(function ($q2) use ($companyId) {
                    $q2->where('company_id', $companyId)
                        ->orWhereNull('company_id');
                });
            }
        });
    }

    public function markAsFavorite()
    {
        $this->update(['is_favorite' => true]);
    }

    public function unmarkAsFavorite()
    {
        $this->update(['is_favorite' => false]);
    }
}
