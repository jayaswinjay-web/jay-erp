<?php

namespace App\Services;

use App\Models\AnnaAiTask;
use App\Models\AnnaAiProvider;

class AnnaAiImprovementService
{
    protected AnnaAiTaskManager $taskManager;
    protected AnnaAiAuditService $auditService;
    protected AnnaAiResearchService $researchService;
    protected AnnaAiAgentActionExecutor $actionExecutor;
    protected AnnaAiPermissionService $permissionService;
    protected ?AnnaAiProvider $provider;

    public function __construct()
    {
        $this->taskManager = app(AnnaAiTaskManager::class);
        $this->auditService = app(AnnaAiAuditService::class);
        $this->researchService = app(AnnaAiResearchService::class);
        $this->actionExecutor = app(AnnaAiAgentActionExecutor::class);
        $this->permissionService = app(AnnaAiPermissionService::class);
        $this->provider = AnnaAiProvider::default();
    }

    public function runFullCycle(): array
    {
        $task = $this->taskManager->create('improvement', 'Full Auto-Improvement Cycle', [], 'Research → Audit → Plan → Execute → Re-audit');
        $this->taskManager->start($task);

        try {
            $this->taskManager->progress($task, 'running', 'Phase 1: Researching competitors...');
            $research = $this->researchService->researchCompetitors();

            $this->taskManager->progress($task, 'running', 'Phase 2: Auditing ERP system...');
            $audit = $this->auditService->runFullAudit();

            $this->taskManager->progress($task, 'running', 'Phase 3: Generating improvement plan...');
            $plan = $this->generateImprovementPlan($research, $audit);

            $this->taskManager->progress($task, 'running', 'Phase 4: Executing improvements...');
            $executionResults = $this->executeImprovements($plan);

            $this->taskManager->progress($task, 'running', 'Phase 5: Re-auditing after changes...');
            $reAudit = $this->auditService->runFullAudit();

            $output = [
                'research' => $research,
                'initial_audit' => $audit,
                'plan' => $plan,
                'execution' => $executionResults,
                'final_audit' => $reAudit,
                'improvement_score' => $this->calculateImprovement($audit, $reAudit),
                'completed_at' => now()->toDateTimeString(),
            ];

            $this->taskManager->complete($task, $output);
            return $output;
        } catch (\Exception $e) {
            $this->taskManager->fail($task, $e->getMessage());
            throw $e;
        }
    }

    public function runAuditOnly(): array
    {
        $task = $this->taskManager->create('audit', 'System Audit', [], 'Quick system health check');
        $this->taskManager->start($task);

        try {
            $audit = $this->auditService->runFullAudit();
            $this->taskManager->complete($task, $audit);
            return $audit;
        } catch (\Exception $e) {
            $this->taskManager->fail($task, $e->getMessage());
            throw $e;
        }
    }

    public function runResearchOnly(array $competitors = []): array
    {
        return $this->researchService->researchCompetitors($competitors);
    }

    protected function generateImprovementPlan(array $research, array $audit): array
    {
        $plan = [];

        $comparison = $research['comparison'] ?? [];
        $gaps = $comparison['gaps'] ?? [];
        $urgent = $comparison['urgent_improvements'] ?? [];
        $roadmap = $comparison['roadmap_suggestions'] ?? [];

        foreach ($urgent as $item) {
            $plan[] = [
                'type' => 'feature',
                'priority' => 'high',
                'title' => $item['improvement'] ?? $item,
                'description' => $item['reason'] ?? '',
                'source' => 'competitor_gap',
                'auto_executable' => false,
            ];
        }

        foreach ($audit as $key => $result) {
            if (is_array($result) && !empty($result['issues_list'])) {
                foreach ($result['issues_list'] as $issue) {
                    $plan[] = [
                        'type' => 'fix',
                        'priority' => 'high',
                        'title' => $issue,
                        'description' => "Found during {$key} audit",
                        'source' => "audit.{$key}",
                        'auto_executable' => $this->isAutoExecutable($issue, $key),
                    ];
                }
            }
            if (is_array($result) && !empty($result['warnings_list'])) {
                foreach ($result['warnings_list'] as $warning) {
                    $plan[] = [
                        'type' => 'improvement',
                        'priority' => 'medium',
                        'title' => $warning,
                        'description' => "Found during {$key} audit",
                        'source' => "audit.{$key}",
                        'auto_executable' => false,
                    ];
                }
            }
        }

        foreach ($roadmap as $suggestion) {
            $plan[] = [
                'type' => 'roadmap',
                'priority' => $suggestion['priority'] ?? 'medium',
                'title' => $suggestion['feature'] ?? '',
                'description' => "Effort: {$suggestion['effort']}",
                'source' => 'competitor_roadmap',
                'auto_executable' => false,
            ];
        }

        usort($plan, fn($a, $b) => match ($a['priority']) {
            'high' => match ($b['priority']) { 'high' => 0, default => -1 },
            'medium' => match ($b['priority']) { 'high' => 1, 'medium' => 0, default => -1 },
            default => 1,
        });

        return $plan;
    }

    protected function executeImprovements(array $plan): array
    {
        $results = [];
        $executed = 0;
        $skipped = 0;

        foreach ($plan as $item) {
            if (!$item['auto_executable']) {
                $skipped++;
                continue;
            }

            if ($item['type'] === 'fix' && str_contains($item['title'], 'AI provider')) {
                $result = $this->executeProviderFix($item);
                $results[] = $result;
                if ($result['success']) $executed++;
                continue;
            }

            $skipped++;
        }

        return [
            'total_planned' => count($plan),
            'executed' => $executed,
            'skipped' => $skipped,
            'results' => $results,
        ];
    }

    protected function executeProviderFix(array $item): array
    {
        return ['success' => false, 'message' => 'Provider fixes require manual intervention', 'item' => $item];
    }

    protected function isAutoExecutable(string $issue, string $category): bool
    {
        $autoKeywords = ['provider', 'config', 'setting', 'migration', 'permission'];
        foreach ($autoKeywords as $keyword) {
            if (str_contains(strtolower($issue), $keyword)) return false;
        }
        return false;
    }

    protected function calculateImprovement(array $before, array $after): array
    {
        $beforeScore = $before['summary']['score'] ?? 0;
        $afterScore = $after['summary']['score'] ?? 0;
        $beforeIssues = $before['summary']['total_issues'] ?? 0;
        $afterIssues = $after['summary']['total_issues'] ?? 0;

        return [
            'score_before' => $beforeScore,
            'score_after' => $afterScore,
            'change' => $afterScore - $beforeScore,
            'issues_before' => $beforeIssues,
            'issues_after' => $afterIssues,
            'issues_fixed' => max(0, $beforeIssues - $afterIssues),
        ];
    }
}
