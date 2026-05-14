<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Concerns\HasUlids;

class ApiKey extends Model
{
    use HasUlids;

    protected $table = 'api_keys';

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = ['id',
        'company_id',
        'user_id',
        'key',
        'name',
        'permissions',
        'expires_at',
        'last_used_at',
        'requests_count',
        ];

    protected $casts = [
        'last_used_at' => 'datetime',
        'expires_at' => 'datetime',
    ];

    protected $hidden = ['key'];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function isActive(): bool
    {
        if ($this->status !== 'active') {
            return false;
        }
        
        if ($this->expires_at && $this->expires_at->isPast()) {
            return false;
        }
        
        return true;
    }

    public function getPermissions(): array
    {
        return $this->permissions ?? [];
    }

    public function hasPermission(string $permission): bool
    {
        // Grant super access for wildcard
        if (in_array('*', $this->getPermissions())) {
            return true;
        }
        
        return in_array($permission, $this->getPermissions());
    }

    public function recordUsage(): void
    {
        $this->update([
            'last_used_at' => now(),
            'requests_count' => ($this->requests_count ?? 0) + 1,
        ]);
    }

    public function getMaskedKey(): string
    {
        if (strlen($this->key) <= 8) {
            return str_repeat('*', strlen($this->key));
        }
        
        return substr($this->key, 0, 4) . str_repeat('*', strlen($this->key) - 8) . substr($this->key, -4);
    }

    public function revoke(): void
    {
        $this->update(['status' => 'revoked']);
    }

    public function regenerate(): string
    {
        $newKey = 'jap_' . bin2hex(random_bytes(32));
        $this->update(['key' => $newKey]);
        
        return $newKey;
    }
}