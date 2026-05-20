<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUlids;

class PaymentGateway extends Model
{
    use HasUlids;

    protected $table = 'payment_gateways';

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = ['id',
        'name',
        'provider',
        'configuration',
        'is_active',
        ];

    protected $casts = [
        'configuration' => 'array',
        'is_active' => 'boolean',
    ];

    public function isActive(): bool
    {
        return $this->is_active;
    }

    public function getProviderName(): string
    {
        return $this->provider;
    }
}
