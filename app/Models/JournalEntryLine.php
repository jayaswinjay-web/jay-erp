<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class JournalEntryLine extends Model
{
    use HasUlids;
    use LogsActivity;

    protected $table = 'journal_entry_lines';

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = ['id',
        'journal_entry_id',
        'account_id',
        'description',
        ];

    protected $casts = [
        'debit' => 'decimal:2',
        'credit' => 'decimal:2',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logAll();
    }

    public function journalEntry(): BelongsTo
    {
        return $this->belongsTo(JournalEntry::class);
    }

    public function account(): BelongsTo
    {
        return $this->belongsTo(ChartOfAccount::class, 'account_id');
    }

    public function scopeByCompany($query, $companyId)
    {
        return $query->whereHas('journalEntry', function ($q) use ($companyId) {
            $q->where('company_id', $companyId);
        });
    }
}
