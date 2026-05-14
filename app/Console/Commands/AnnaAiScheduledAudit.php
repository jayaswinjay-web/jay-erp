<?php

namespace App\Console\Commands;

use App\Services\AnnaAiImprovementService;
use App\Services\AnnaAiAuditService;
use App\Services\AnnaAiTaskManager;
use Illuminate\Console\Command;

class AnnaAiScheduledAudit extends Command
{
    protected $signature = 'anna-ai:audit {--type=full : Type of audit to run (full, quick)}';
    protected $description = 'Run Anna AI scheduled audit';

    public function handle(AnnaAiImprovementService $improvementService)
    {
        $this->info('Starting Anna AI scheduled audit...');
        $type = $this->option('type');

        try {
            if ($type === 'full') {
                $result = $improvementService->runFullCycle();
                $score = $result['improvement_score']['score_after'] ?? 0;
                $issues = $result['final_audit']['summary']['total_issues'] ?? 0;

                $this->info("Full cycle completed. Health score: {$score}, Issues: {$issues}");
                $this->table(
                    ['Metric', 'Before', 'After'],
                    [
                        ['Health Score', $result['improvement_score']['score_before'] ?? 0, $result['improvement_score']['score_after'] ?? 0],
                        ['Issues', $result['improvement_score']['issues_before'] ?? 0, $result['improvement_score']['issues_after'] ?? 0],
                    ]
                );
            } else {
                $auditService = app(AnnaAiAuditService::class);
                $result = $auditService->runFullAudit();
                $this->info("Quick audit completed. Score: {$result['summary']['score']}, Issues: {$result['summary']['total_issues']}");
            }

            return Command::SUCCESS;
        } catch (\Exception $e) {
            $this->error("Audit failed: " . $e->getMessage());
            return Command::FAILURE;
        }
    }
}
