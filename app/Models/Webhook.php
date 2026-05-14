<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Concerns\HasUlids;

class Webhook extends Model
{
    use HasUlids;

    protected $table = 'webhooks';

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = ['id',
        'company_id',
        'url',
        'name',
        'events',
        'secret',
        'last_triggered_at',
        'last_event',
        'last_status',
        'trigger_count',
        ];

    protected $casts = [
        'last_triggered_at' => 'datetime',
    ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function getEvents(): array
    {
        return $this->events ?? [];
    }

    public function hasEvent(string $event): bool
    {
        return in_array($event, $this->getEvents()) || in_array('*', $this->getEvents());
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function recordTrigger(string $event, bool $success, ?string $error = null): void
    {
        $this->update([
            'last_triggered_at' => now(),
            'last_event' => $event,
            'last_status' => $success ? 'success' : 'failed',
            'trigger_count' => ($this->trigger_count ?? 0) + 1,
        ]);
    }

    public function disable(): void
    {
        $this->update(['status' => 'disabled']);
    }

    public function enable(): void
    {
        $this->update(['status' => 'active']);
    }

    public function test(): array
    {
        $payload = [
            'event' => 'webhook.test',
            'timestamp' => now()->toIso8601String(),
            'data' => ['message' => 'Test webhook from JAY ERP'],
        ];

        try {
            $response = \Http::timeout(30)->post($this->url, $payload);
            
            $this->recordTrigger('test', $response->successful());
            
            return [
                'success' => $response->successful(),
                'status_code' => $response->status(),
            ];
        } catch (\Exception $e) {
            $this->recordTrigger('test', false, $e->getMessage());
            
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }
}