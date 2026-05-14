<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DashboardWidget extends Model
{
    use HasUlids;

    protected $table = 'dashboard_widgets';

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = ['id',
        'custom_dashboard_id',
        'widget_type',
        'title',
        'data_source',
        'chart_type',
        'position_x',
        'position_y',
        'width',
        'height',
        'settings',
        ];

    protected $casts = [
        'settings' => 'array',
    ];

    public function dashboard(): BelongsTo
    {
        return $this->belongsTo(CustomDashboard::class, 'custom_dashboard_id');
    }
}
