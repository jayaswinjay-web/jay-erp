<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AnnaAiAgentAction extends Model
{
    protected $fillable = ['id',
        'conversation_id',
        'action_type',
        'module',
        'model_class',
        'record_id',
        'payload',
        'result',
        'status',
        'error',
        'user_id',
        'company_id',
        ];

    protected $casts = [
        'payload' => 'array',
        'result' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }
}
