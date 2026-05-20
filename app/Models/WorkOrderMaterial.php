<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class WorkOrderMaterial extends Model
{
    use HasUlids;
    use LogsActivity;

    protected $table = 'work_order_materials';

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = ['id',
        'work_order_id',
        'product_id',
        ];

    protected $casts = [
        'required_quantity' => 'decimal:2',
        'consumed_quantity' => 'decimal:2',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logAll();
    }

    public function workOrder(): BelongsTo
    {
        return $this->belongsTo(WorkOrder::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function scopeByCompany($query, $companyId)
    {
        return $query->whereHas('workOrder', function ($q) use ($companyId) {
            $q->where('company_id', $companyId);
        });
    }
}
