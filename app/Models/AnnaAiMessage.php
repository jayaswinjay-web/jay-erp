<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class AnnaAiMessage extends Model
{
    use LogsActivity, HasUlids;

    const UPDATED_AT = null;

    protected $table = 'anna_ai_messages';

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = ['id',
        'conversation_id',
        'content',
        'chart_data',
        'action_executed',
        'action_result',
        'metadata',
        ];

    protected $casts = [
        'chart_data' => 'array',
        'action_result' => 'array',
        'metadata' => 'array',
        'created_at' => 'datetime',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logAll();
    }

    public function conversation(): BelongsTo
    {
        return $this->belongsTo(AnnaAiConversation::class, 'conversation_id');
    }

    public function isUser(): bool
    {
        return $this->role === 'user';
    }

    public function isAssistant(): bool
    {
        return $this->role === 'assistant';
    }

    public function isSystem(): bool
    {
        return $this->role === 'system';
    }

    public function hasChart(): bool
    {
        return !empty($this->chart_data);
    }

    public function hasAction(): bool
    {
        return !empty($this->action_executed);
    }
}
