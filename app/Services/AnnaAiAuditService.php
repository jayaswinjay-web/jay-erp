<?php

namespace App\Services;

use App\Models\AnnaAiTask;
use App\Models\AnnaAiProvider;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\File;

class AnnaAiAuditService
{
    protected AnnaAiTaskManager $taskManager;

    public function __construct()
    {
        $this->taskManager = app(AnnaAiTaskManager::class);
    }

    public function runFullAudit(): array
    {
        $task = $this->taskManager->create('audit', 'Full ERP System Audit', [], 'Scanning all modules for issues');
        $this->taskManager->start($task);

        try {
            $results = [
                'routes' => $this->auditRoutes(),
                'migrations' => $this->auditMigrations(),
                'providers' => $this->auditProviders(),
                'database' => $this->auditDatabase(),
                'permissions' => $this->auditPermissions(),
                'config' => $this->auditConfiguration(),
                'summary' => [],
            ];

            $totalIssues = 0;
            $totalWarnings = 0;
            foreach ($results as $key => $result) {
                if (is_array($result)) {
                    $totalIssues += $result['issues'] ?? 0;
                    $totalWarnings += $result['warnings'] ?? 0;
                }
            }

            $results['summary'] = [
                'total_issues' => $totalIssues,
                'total_warnings' => $totalWarnings,
                'score' => $this->calculateScore($totalIssues, $totalWarnings),
                'audited_at' => now()->toDateTimeString(),
            ];

            $this->taskManager->complete($task, $results);
            return $results;
        } catch (\Exception $e) {
            $this->taskManager->fail($task, $e->getMessage());
            throw $e;
        }
    }

    public function auditRoutes(): array
    {
        $issues = [];
        $warnings = [];
        $routes = Route::getRoutes();

        foreach ($routes as $route) {
            $uri = $route->uri();
            $action = $route->getAction();

            if (str_contains($uri, '_debugbar') || str_contains($uri, 'livewire') || str_contains($uri, 'telescope')) {
                continue;
            }

            if (isset($action['controller'])) {
                if (!str_contains($action['controller'], '@')) {
                    $warnings[] = "Route [{$uri}] has no controller method";
                }
            }
        }

        return [
            'total_routes' => count($routes),
            'issues' => count($issues),
            'warnings' => count($warnings),
            'issues_list' => $issues,
            'warnings_list' => $warnings,
        ];
    }

    public function auditMigrations(): array
    {
        $issues = [];
        $warnings = [];

        $migrationsPath = database_path('migrations');
        $files = File::files($migrationsPath);
        $migrated = DB::table('migrations')->pluck('migration')->toArray();

        $pendingMigrations = [];
        foreach ($files as $file) {
            $name = $file->getFilenameWithoutExtension();
            if (!in_array($name, $migrated)) {
                $pendingMigrations[] = $name;
            }
        }

        if (!empty($pendingMigrations)) {
            $warnings[] = count($pendingMigrations) . ' pending migrations need to be run';
            $warnings[] = 'Pending: ' . implode(', ', $pendingMigrations);
        }

        return [
            'total' => count($files),
            'migrated' => count($migrated),
            'pending' => $pendingMigrations,
            'issues' => count($issues),
            'warnings' => count($warnings),
            'issues_list' => $issues,
            'warnings_list' => $warnings,
        ];
    }

    public function auditProviders(): array
    {
        $issues = [];
        $warnings = [];
        $providers = AnnaAiProvider::all();

        if ($providers->isEmpty()) {
            $issues[] = 'No AI providers configured. Anna AI cannot function without a provider.';
        } else {
            $activeProviders = $providers->where('is_active', true);
            if ($activeProviders->isEmpty()) {
                $issues[] = 'No active AI providers. Enable at least one provider for Anna AI to work.';
            }

            $defaultProviders = $providers->where('is_default', true);
            if ($defaultProviders->isEmpty() && $activeProviders->isNotEmpty()) {
                $warnings[] = 'No default provider set. Anna will use the first active provider by priority.';
            }

            foreach ($providers as $p) {
                if (empty($p->api_key)) {
                    $issues[] = "Provider '{$p->name}' has no API key set.";
                }
                if (in_array($p->type, ['custom', 'ollama', 'azure']) && empty($p->api_url)) {
                    $warnings[] = "Provider '{$p->name}' may need an API URL.";
                }
            }
        }

        return [
            'total' => $providers->count(),
            'active' => $providers->where('is_active', true)->count(),
            'issues' => count($issues),
            'warnings' => count($warnings),
            'issues_list' => $issues,
            'warnings_list' => $warnings,
        ];
    }

    public function auditDatabase(): array
    {
        $issues = [];
        $warnings = [];

        $expectedTables = [
            'users', 'companies', 'roles', 'permissions',
            'anna_ai_providers', 'anna_ai_tasks', 'anna_ai_agent_actions',
            'leads', 'customers', 'quotes', 'invoices', 'payments',
            'vendors', 'purchase_orders', 'bills', 'expenses',
            'products', 'warehouses', 'batches',
            'employees', 'departments', 'attendances',
            'projects', 'tasks',
        ];

        foreach ($expectedTables as $table) {
            if (!Schema::hasTable($table)) {
                $warnings[] = "Expected table '{$table}' does not exist.";
            }
        }

        return [
            'issues' => count($issues),
            'warnings' => count($warnings),
            'issues_list' => $issues,
            'warnings_list' => $warnings,
        ];
    }

    public function auditPermissions(): array
    {
        $issues = [];
        $warnings = [];

        $expectedPermissions = [
            'edit settings', 'view company users', 'view roles',
            'view workflows', 'view integrations', 'view settings',
        ];

        $dbPermissions = DB::table('permissions')->pluck('name')->toArray();

        foreach ($expectedPermissions as $perm) {
            if (!in_array($perm, $dbPermissions)) {
                $warnings[] = "Expected permission '{$perm}' not found in database.";
            }
        }

        return [
            'total_permissions' => count($dbPermissions),
            'issues' => count($issues),
            'warnings' => count($warnings),
            'issues_list' => $issues,
            'warnings_list' => $warnings,
        ];
    }

    public function auditConfiguration(): array
    {
        $issues = [];
        $warnings = [];

        $checks = [
            'app.name' => config('app.name'),
            'app.env' => config('app.env'),
            'app.url' => config('app.url'),
            'app.debug' => config('app.debug'),
            'database.default' => config('database.default'),
        ];

        if (config('app.debug')) {
            $warnings[] = 'APP_DEBUG is enabled. Disable in production.';
        }

        if (config('app.env') === 'production' && config('app.url') === 'http://localhost') {
            $issues[] = 'APP_URL is still set to localhost in production.';
        }

        return [
            'config' => $checks,
            'issues' => count($issues),
            'warnings' => count($warnings),
            'issues_list' => $issues,
            'warnings_list' => $warnings,
        ];
    }

    protected function calculateScore(int $issues, int $warnings): int
    {
        $score = 100;
        $score -= $issues * 10;
        $score -= $warnings * 3;
        return max(0, min(100, $score));
    }
}
