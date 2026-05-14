<?php

namespace App\Livewire\AnnaAi;

use Livewire\Component;
use App\Services\AnnaAiTaskManager;
use App\Services\AnnaAiImprovementService;
use App\Services\AnnaAiAuditService;
use App\Services\AnnaAiResearchService;
use App\Models\AnnaAiTask;

class AgentDashboard extends Component
{
    public array $stats = [];
    public array $recentTasks = [];
    public ?array $lastAudit = null;
    public ?array $lastResearch = null;
    public ?array $lastImprovement = null;
    public bool $isRunning = false;
    public string $activeTab = 'tasks';
    public string $statusMessage = '';

    protected AnnaAiTaskManager $taskManager;
    protected AnnaAiImprovementService $improvementService;
    protected AnnaAiAuditService $auditService;
    protected AnnaAiResearchService $researchService;

    public function boot(
        AnnaAiTaskManager $taskManager,
        AnnaAiImprovementService $improvementService,
        AnnaAiAuditService $auditService,
        AnnaAiResearchService $researchService
    ) {
        $this->taskManager = $taskManager;
        $this->improvementService = $improvementService;
        $this->auditService = $auditService;
        $this->researchService = $researchService;
    }

    public function mount()
    {
        $this->refreshStats();
    }

    public function refreshStats()
    {
        $this->stats = $this->taskManager->getStats();
        $this->recentTasks = $this->taskManager->recent();
        $this->isRunning = AnnaAiTask::running()->count() > 0;
    }

    public function runAudit()
    {
        $this->isRunning = true;
        $this->statusMessage = 'Running ERP audit...';
        try {
            $this->lastAudit = $this->improvementService->runAuditOnly();
            $this->statusMessage = 'Audit completed successfully.';
        } catch (\Exception $e) {
            $this->statusMessage = 'Audit failed: ' . $e->getMessage();
        }
        $this->isRunning = false;
        $this->refreshStats();
    }

    public function runResearch()
    {
        $this->isRunning = true;
        $this->statusMessage = 'Running competitor research...';
        try {
            $this->lastResearch = $this->improvementService->runResearchOnly();
            $this->statusMessage = 'Research completed successfully.';
        } catch (\Exception $e) {
            $this->statusMessage = 'Research failed: ' . $e->getMessage();
        }
        $this->isRunning = false;
        $this->refreshStats();
    }

    public function runFullCycle()
    {
        $this->isRunning = true;
        $this->statusMessage = 'Running full auto-improvement cycle...';
        try {
            $this->lastImprovement = $this->improvementService->runFullCycle();
            $this->statusMessage = 'Full cycle completed successfully.';
        } catch (\Exception $e) {
            $this->statusMessage = 'Full cycle failed: ' . $e->getMessage();
        }
        $this->isRunning = false;
        $this->refreshStats();
    }

    public function viewTask(int $taskId)
    {
        $this->dispatch('open-task-detail', taskId: $taskId);
    }

    public function render()
    {
        return view('livewire.anna-ai.agent-dashboard');
    }
}
