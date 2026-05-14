<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class QualityCheck extends Model
{
    use HasUlids;
    use LogsActivity;

    protected $table = 'quality_checks';

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = ['id',
        'work_order_id',
        'checklist_id',
        'item_description',
        'notes',
        'checked_by',
        'checked_at',
        ];

    protected $casts = [
        'check_date' => 'datetime',
        'is_passed' => 'boolean',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logAll();
    }

    public function workOrder(): BelongsTo
    {
        return $this->belongsTo(WorkOrder::class);
    }

    public function checklist(): BelongsTo
    {
        return $this->belongsTo(QualityChecklist::class, 'quality_checklist_id');
    }

    public function checkedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'checked_by');
    }

    public function scopeByCompany($query, $companyId)
    {
        return $query->whereHas('workOrder', function ($q) use ($companyId) {
            $q->where('company_id', $companyId);
        });
    }
}
