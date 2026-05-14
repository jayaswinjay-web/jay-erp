<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class GoodsReceiptItem extends Model
{
    use HasUlids;
    use LogsActivity;

    protected $table = 'goods_receipt_items';

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = ['id',
        'goods_receipt_id',
        'product_id',
        ];

    protected $casts = [
        'quantity_ordered' => 'decimal:2',
        'quantity_received' => 'decimal:2',
        'unit_price' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logAll();
    }

    public function goodsReceipt(): BelongsTo
    {
        return $this->belongsTo(GoodsReceipt::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function scopeByCompany($query, $companyId)
    {
        return $query->whereHas('goodsReceipt', function ($q) use ($companyId) {
            $q->where('company_id', $companyId);
        });
    }
}
