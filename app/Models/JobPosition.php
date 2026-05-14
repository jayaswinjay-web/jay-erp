<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class JobPosition extends Model
{
    use HasUlids;
    use LogsActivity;

    protected $table = 'job_positions';

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = ['id',
        'company_id',
        'department_id',
        'title',
        'headcount_required',
        'headcount_filled',
        'job_description',
        'requirements',
        'publish_on_careers_page',
        ];

    protected $casts = [
        'publish_on_careers_page' => 'boolean',
        'salary_min' => 'decimal:2',
        'salary_max' => 'decimal:2',
    ];

    public function getNameAttribute()
    {
        return $this->title;
    }

    public function getIsPublishedAttribute()
    {
        return $this->publish_on_careers_page ?? false;
    }

    public function getIsActiveAttribute()
    {
        return in_array($this->status, ['open', 'published']);
    }

    public function getVacanciesAttribute()
    {
        return $this->headcount_required ?? 0;
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logAll();
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function applicants(): HasMany
    {
        return $this->hasMany(Applicant::class);
    }

    public function scopeByCompany($query, $companyId)
    {
        return $query->where('company_id', $companyId);
    }

    public function scopeByDepartment($query, $departmentId)
    {
        return $query->where('department_id', $departmentId);
    }
}
