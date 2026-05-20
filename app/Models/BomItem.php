<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class BomItem extends Model
{
    use HasUlids;
    use LogsActivity;

    protected $table = 'bom_items';

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = ['id',
        'bom_id',
        'product_id',
        'unit_of_measure',
        ];

    protected $casts = [
        'quantity' => 'decimal:2',
        'is_critical' => 'boolean',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logAll();
    }

    public function bom(): BelongsTo
    {
        return $this->belongsTo(BillOfMaterial::class, 'bill_of_material_id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function scopeByCompany($query, $companyId)
    {
        return $query->whereHas('bom', function ($q) use ($companyId) {
            $q->where('company_id', $companyId);
        });
    }
}
