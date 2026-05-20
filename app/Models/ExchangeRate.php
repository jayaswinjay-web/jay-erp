<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class ExchangeRate extends Model
{
    use HasUlids;
    use LogsActivity;

    protected $table = 'exchange_rates';

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = ['id',
        'company_id',
        'effective_date',
        ];

    protected $casts = [
        'rate' => 'decimal:4',
        'date' => 'date',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logAll();
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function scopeByCompany($query, $companyId)
    {
        return $query->where('company_id', $companyId);
    }

    public function scopeByDate($query, $date)
    {
        return $query->whereDate('date', $date);
    }
}
