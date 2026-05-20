<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PromoCode extends Model
{
    protected $fillable = [
        'code',
        'description',
        'company_id',
        'company_name',
        'email',
        'type',
        'max_uses',
        'uses_count',
        'status',
        'expires_at',
        'used_at',
        'created_by',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'used_at' => 'datetime',
    ];

    public static function generateCode(): string
    {
        return strtoupper(bin2hex(random_bytes(6)));
    }

    public static function validateCode(string $code): array
    {
        $promo = self::where('code', strtoupper($code))->first();

        if (!$promo) {
            return ['valid' => false, 'message' => 'Invalid promo code'];
        }

        if ($promo->status !== 'active') {
            return ['valid' => false, 'message' => 'Promo code is ' . $promo->status];
        }

        if ($promo->expires_at && $promo->expires_at->isPast()) {
            return ['valid' => false, 'message' => 'Promo code has expired'];
        }

        if ($promo->uses_count >= $promo->max_uses) {
            return ['valid' => false, 'message' => 'Promo code has reached maximum uses'];
        }

        return ['valid' => true, 'promo' => $promo];
    }

    public function markAsUsed(): void
    {
        $this->update([
            'uses_count' => $this->uses_count + 1,
            'used_at' => now(),
            'status' => $this->uses_count + 1 >= $this->max_uses ? 'used' : 'active',
        ]);
    }
}