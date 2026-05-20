<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Concerns\HasUlids;

class CompanySetting extends Model
{
    use HasUlids;

    protected $table = 'company_settings';

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = ['id',
        'company_id',
        'logo',
        'favicon',
        'primary_color',
        'secondary_color',
        'custom_css',
        'custom_js',
        'whitelabel_settings',
        'custom_domain',
        'custom_email_from',
        'custom_email_name',
        'email_settings',
        'features',
        'user_limit',
        'storage_limit_mb',
        'api_calls_limit',
        'timezone',
        'locale',
        'currency',
        'date_format',
        'time_format',
        ];

    protected $casts = [
        'settings' => 'array',
        'whitelabel_settings' => 'array',
        'features' => 'array',
        'limits' => 'array',
    ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function getLogoUrl(): ?string
    {
        return $this->logo ? asset('storage/companies/' . $this->company_id . '/logos/' . $this->logo) : null;
    }

    public function getFaviconUrl(): ?string
    {
        return $this->favicon ? asset('storage/companies/' . $this->company_id . '/favicons/' . $this->favicon) : null;
    }

    public function getPrimaryColor(): string
    {
        return $this->whitelabel_settings['primary_color'] ?? '#0F4C81';
    }

    public function getSecondaryColor(): string
    {
        return $this->whitelabel_settings['secondary_color'] ?? '#1a6b9c';
    }

    public function isFeatureEnabled(string $feature): bool
    {
        $features = $this->features ?? [];
        return in_array($feature, $features);
    }

    public function getUserLimit(): int
    {
        return $this->limits['users'] ?? 10;
    }

    public function getStorageLimit(): int
    {
        return $this->limits['storage'] ?? 1024; // MB
    }

    public function getApiCallsLimit(): int
    {
        return $this->limits['api_calls'] ?? 1000;
    }

    public function isOnTrial(): bool
    {
        if (!$this->subscription_ends_at) {
            return true;
        }
        return now()->lt($this->subscription_starts_at);
    }

    public function getDaysRemaining(): int
    {
        if (!$this->subscription_ends_at) {
            return 30; // Default trial days
        }
        return max(0, now()->diffInDays($this->subscription_ends_at));
    }
}