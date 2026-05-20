<?php

namespace App\Services;

use App\Models\AnnaAiTask;
use Illuminate\Support\Facades\Log;

class AnnaAiTaskManager
{
    protected ?\App\Models\Company $company;
    protected ?\App\Models\User $user;

    public function __construct()
    {
        $this->user = auth()->user();
        $companyId = session('active_company_id');
        $this->company = $companyId ? \App\Models\Company::find($companyId) : $this->user?->companies->first();
    }

    public function create(string $type, string $title, array $input = [], ?string $description = null): AnnaAiTask
    {
        return AnnaAiTask::create([
            'type' => $type,
            'status' => 'pending',
            'title' => $title,
            'description' => $description,
            'input_data' => $input,
            'user_id' => $this->user?->id,
            'company_id' => $this->company?->id,
        ]);
    }

    public function start(AnnaAiTask $task): void
    {
        $task->update(['status' => 'running', 'started_at' => now()]);
    }

    public function complete(AnnaAiTask $task, array $output = []): void
    {
        $task->update([
            'status' => 'completed',
            'output_data' => $output,
            'completed_at' => now(),
        ]);
        Log::info("Anna AI Task completed: {$task->title}", ['task_id' => $task->id]);
    }

    public function fail(AnnaAiTask $task, string $error, array $output = []): void
    {
        $task->update([
            'status' => 'failed',
            'error' => $error,
            'output_data' => $output ?: $task->output_data,
            'completed_at' => now(),
        ]);
        Log::error("Anna AI Task failed: {$task->title}", ['task_id' => $task->id, 'error' => $error]);
    }

    public function progress(AnnaAiTask $task, string $status, ?string $message = null, array $output = []): void
    {
        $update = ['status' => $status];
        if ($message) $update['error'] = $message;
        if ($output) $update['output_data'] = array_merge($task->output_data ?? [], $output);
        if ($status === 'running' && !$task->started_at) $update['started_at'] = now();
        if (in_array($status, ['completed', 'failed'])) $update['completed_at'] = now();
        $task->update($update);
    }

    public function getStats(): array
    {
        return [
            'total' => AnnaAiTask::count(),
            'pending' => AnnaAiTask::pending()->count(),
            'running' => AnnaAiTask::running()->count(),
            'completed' => AnnaAiTask::completed()->count(),
            'failed' => AnnaAiTask::failed()->count(),
        ];
    }

    public function recent(int $limit = 20): array
    {
        return AnnaAiTask::latest()->take($limit)->get()->toArray();
    }

    public function byType(string $type, int $limit = 20): array
    {
        return AnnaAiTask::where('type', $type)->latest()->take($limit)->get()->toArray();
    }
}
