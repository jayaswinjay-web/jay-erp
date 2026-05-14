<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AnnaAiProvider extends Model
{
    protected $fillable = ['id',
        'name',
        'key',
        'type',
        'api_key',
        'api_url',
        'model',
        'config',
        'is_active',
        'is_default',
        'priority',
        'company_id',
        ];

    protected $casts = [
        'config' => 'array',
        'is_active' => 'boolean',
        'is_default' => 'boolean',
    ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public static function default(): ?self
    {
        return static::where('is_default', true)
            ->where('is_active', true)
            ->first() ?? static::where('is_active', true)->orderBy('priority')->first();
    }

    public function getEndpoint(): string
    {
        return match($this->type) {
            'openai' => $this->api_url ?: 'https://api.openai.com/v1/chat/completions',
            'anthropic' => $this->api_url ?: 'https://api.anthropic.com/v1/messages',
            'google' => $this->api_url ?: 'https://generativelanguage.googleapis.com/v1beta/models',
            'openrouter' => $this->api_url ?: 'https://openrouter.ai/api/v1/chat/completions',
            'ollama' => $this->api_url ?: 'http://localhost:11434/api/chat',
            'deepseek' => $this->api_url ?: 'https://api.deepseek.com/v1/chat/completions',
            'groq' => $this->api_url ?: 'https://api.groq.com/openai/v1/chat/completions',
            'azure' => $this->api_url ?: '',
            'opencodezen' => $this->api_url ?: 'https://api.openai.com/v1/chat/completions',
            default => $this->api_url ?: '',
        };
    }

    public function getAuthHeaders(): array
    {
        return match($this->type) {
            'anthropic' => [
                'x-api-key' => $this->api_key,
                'anthropic-version' => ($this->config['version'] ?? '2023-06-01'),
                'content-type' => 'application/json',
            ],
            'google' => [],
            'openrouter' => [
                'Authorization' => 'Bearer ' . $this->api_key,
                'HTTP-Referer' => config('app.url'),
                'X-Title' => 'Jay ERP',
                'content-type' => 'application/json',
            ],
            default => [
                'Authorization' => 'Bearer ' . $this->api_key,
                'content-type' => 'application/json',
            ],
        };
    }

    public function getAuthQueryParams(): array
    {
        return match($this->type) {
            'google' => ['key' => $this->api_key],
            default => [],
        };
    }
}
