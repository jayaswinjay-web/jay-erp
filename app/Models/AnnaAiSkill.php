<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class AnnaAiSkill extends Model
{
    use LogsActivity, HasUlids;

    protected $table = 'anna_ai_skills';

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = ['id',
        'name',
        'description',
        'category',
        'triggers',
        'parameters',
        'is_active',
        ];

    protected $casts = [
        'triggers' => 'array',
        'parameters' => 'array',
        'is_active' => 'boolean',
        'created_at' => 'datetime',
    ];

    public $timestamps = false;

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logAll();
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    public function matchesTrigger(string $input): bool
    {
        $input = strtolower($input);
        foreach ($this->triggers as $trigger) {
            if (str_contains($input, strtolower($trigger))) {
                return true;
            }
        }
        return false;
    }
}
