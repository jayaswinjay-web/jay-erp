<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Concerns\HasUlids;

class Subscription extends Model
{
    use HasUlids;

    protected $table = 'subscriptions';

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = ['id',
        'company_id',
        'plan_id',
        'status',
        'billing_cycle',
        'stripe_customer_id',
        'stripe_subscription_id',
        'starts_at',
        'ends_at',
        'canceled_at',
        'pause_starts_at',
        'pause_ends_at',
        ];

    protected $casts = [
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'canceled_at' => 'datetime',
        'pause_starts_at' => 'datetime',
        'pause_ends_at' => 'datetime',
    ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(SubscriptionPlan::class, 'plan_id');
    }

    public function isActive(): bool
    {
        return $this->status === 'active' && 
               (!$this->ends_at || $this->ends_at->gt(now()));
    }

    public function isOnTrial(): bool
    {
        return $this->status === 'trial';
    }

    public function isCanceled(): bool
    {
        return $this->status === 'canceled';
    }

    public function isPaused(): bool
    {
        return $this->status === 'paused';
    }

    public function isPastDue(): bool
    {
        return $this->status === 'past_due';
    }

    public function getDaysRemaining(): int
    {
        if (!$this->ends_at) {
            return PHP_INT_MAX;
        }
        return max(0, now()->diffInDays($this->ends_at));
    }

    public function getPlanName(): string
    {
        return $this->plan->name ?? 'Unknown';
    }

    public function cancel(bool $immediately = false): void
    {
        if ($immediately) {
            $this->update(['status' => 'canceled', 'canceled_at' => now()]);
        } else {
            $this->update(['status' => 'canceled', 'canceled_at' => now()]);
        }
    }

    public function resume(): void
    {
        $this->update(['status' => 'active', 'canceled_at' => null]);
    }

    public function pause(int $days = 30): void
    {
        $this->update([
            'status' => 'paused',
            'pause_starts_at' => now(),
            'pause_ends_at' => now()->addDays($days),
        ]);
    }

    public function changePlan(string $planId): void
    {
        $this->update(['plan_id' => $planId]);
    }

    public function hasFeature(string $feature): bool
    {
        return $this->plan && $this->plan->hasFeature($feature);
    }

    public function getUserLimit(): int
    {
        return $this->plan?->getUserLimit() ?? PHP_INT_MAX;
    }

    public function getStorageLimitMB(): int
    {
        return $this->plan?->getStorageLimitMB() ?? PHP_INT_MAX;
    }
}