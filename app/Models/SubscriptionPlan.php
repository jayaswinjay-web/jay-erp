<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Concerns\HasUlids;

class SubscriptionPlan extends Model
{
    use HasUlids;

    protected $table = 'subscription_plans';

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = ['id',
        'name',
        'description',
        'is_active',
        'is_default',
        'features',
        'pricing',
        'limits',
        'stripe_price_id_monthly',
        'stripe_price_id_yearly',
        ];

    protected $casts = [
        'features' => 'array',
        'pricing' => 'array',
        'limits' => 'array',
    ];

    public function getMonthlyPrice(): float
    {
        return $this->pricing['monthly'] ?? 0;
    }

    public function getYearlyPrice(): float
    {
        return $this->pricing['yearly'] ?? 0;
    }

    public function getYearlySavings(): float
    {
        $monthlyTotal = ($this->getMonthlyPrice() * 12);
        $yearlyPrice = $this->getYearlyPrice();
        return $monthlyTotal > 0 ? (($monthlyTotal - $yearlyPrice) / $monthlyTotal) * 100 : 0;
    }

    public function getFeatureList(): array
    {
        return $this->features ?? [];
    }

    public function hasFeature(string $feature): bool
    {
        return in_array($feature, $this->getFeatureList());
    }

    public function getUserLimit(): int
    {
        return $this->limits['users'] ?? PHP_INT_MAX;
    }

    public function getStorageLimitMB(): int
    {
        return $this->limits['storage_mb'] ?? PHP_INT_MAX;
    }

    public static function getDefault(): ?SubscriptionPlan
    {
        return static::where('is_default', true)->first();
    }
}