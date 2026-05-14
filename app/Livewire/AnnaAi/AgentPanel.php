<?php

namespace App\Livewire\AnnaAi;

use App\Models\Company;
use App\Models\AnnaAiConversation;
use App\Models\AnnaAiMessage;
use App\Services\AnnaAiAgentService;
use App\Services\AnnaAiAgentActionExecutor;
use App\Services\AnnaAiDataQueryService;
use App\Services\AnnaAiChartEngine;
use App\Services\AnnaAiImprovementService;
use App\Services\AnnaAiAuditService;
use App\Services\AnnaAiResearchService;
use App\Services\AnnaAiTaskManager;
use App\Services\AnnaAiPermissionService;
use Livewire\Component;

class AgentPanel extends Component
{
    public $message = '';
    public $messages = [];
    public $isLoading = false;
    public $isOpen = false;
    public $conversationHistory = [];
    public $currentRoute = '';
    public $currentPage = '';

    public $conversationId = null;
    public $conversations = [];
    public $conversationTitle = '';
    public $showSessionList = false;

    protected AnnaAiAgentService $agentService;
    protected AnnaAiAgentActionExecutor $actionExecutor;
    protected AnnaAiDataQueryService $dataQuery;
    protected AnnaAiChartEngine $chartEngine;
    protected AnnaAiImprovementService $improvementService;
    protected AnnaAiPermissionService $permissionService;
    protected AnnaAiTaskManager $taskManager;

    public function boot(
        AnnaAiAgentService $agentService,
        AnnaAiAgentActionExecutor $actionExecutor,
        AnnaAiDataQueryService $dataQuery,
        AnnaAiChartEngine $chartEngine,
        AnnaAiImprovementService $improvementService,
        AnnaAiPermissionService $permissionService,
        AnnaAiTaskManager $taskManager
    ) {
        $this->agentService = $agentService;
        $this->actionExecutor = $actionExecutor;
        $this->dataQuery = $dataQuery;
        $this->chartEngine = $chartEngine;
        $this->improvementService = $improvementService;
        $this->permissionService = $permissionService;
        $this->taskManager = $taskManager;
    }

    public function mount()
    {
        $this->currentRoute = request()->path();
        $this->currentPage = $this->getPageTitle();
        $this->loadConversations();
        $this->loadOrCreateConversation();
    }

    protected function loadConversations()
    {
        $user = auth()->user();
        if (!$user) return;
        $this->conversations = AnnaAiConversation::byUser($user->id)
            ->where('company_id', $this->getCompany()?->id)
            ->orderBy('updated_at', 'desc')
            ->take(50)
            ->get()
            ->map(fn($c) => ['id' => $c->id, 'title' => $c->title, 'updated_at' => $c->updated_at->diffForHumans()])
            ->toArray();
    }

    protected function loadOrCreateConversation()
    {
        $user = auth()->user();
        if (!$user) return;

        if ($this->conversationId) {
            $conv = AnnaAiConversation::find($this->conversationId);
            if ($conv) {
                $this->loadMessages($conv);
                $this->conversationTitle = $conv->title;
                return;
            }
        }

        $conv = AnnaAiConversation::create([
            'title' => 'New Chat',
            'user_id' => $user->id,
            'company_id' => $this->getCompany()?->id,
        ]);

        $this->conversationId = $conv->id;
        $this->conversationTitle = 'New Chat';
        $this->messages = [];
        $this->conversationHistory = [];
        $this->loadConversations();
    }

    protected function loadMessages(AnnaAiConversation $conv)
    {
        $messages = $conv->messages;
        $this->messages = [];
        $this->conversationHistory = [];

        foreach ($messages as $msg) {
            $entry = [
                'role' => $msg->role,
                'content' => $msg->content,
                'timestamp' => $msg->created_at->toDateTimeString(),
            ];
            if ($msg->role === 'assistant') {
                $entry['chart_data'] = $msg->chart_data;
                $entry['actions'] = $msg->action_result ? [$msg->action_result] : [];
                $entry['provider'] = 'Session';
            }
            $this->messages[] = $entry;
            $this->conversationHistory[] = ['role' => $msg->role, 'content' => $msg->content];
        }
    }

    public function switchConversation(string $id)
    {
        $this->conversationId = $id;
        $this->showSessionList = false;
        $this->loadOrCreateConversation();
    }

    public function newConversation()
    {
        $this->conversationId = null;
        $this->showSessionList = false;
        $this->loadOrCreateConversation();
    }

    public function deleteConversation(string $id)
    {
        $conv = AnnaAiConversation::find($id);
        if ($conv) {
            $conv->messages()->delete();
            $conv->delete();
        }
        if ($this->conversationId === $id) {
            $this->conversationId = null;
            $this->newConversation();
        }
        $this->loadConversations();
    }

    protected function saveMessage(string $role, string $content, array $extra = [])
    {
        if (!$this->conversationId) return;

        $data = [
            'conversation_id' => $this->conversationId,
            'role' => $role,
            'content' => $content,
            'chart_data' => $extra['chart_data'] ?? null,
            'action_result' => $extra['action_result'] ?? null,
        ];

        $msg = AnnaAiMessage::create($data);

        if ($role === 'user' && $this->conversationTitle === 'New Chat') {
            $title = mb_substr($content, 0, 60);
            AnnaAiConversation::where('id', $this->conversationId)->update(['title' => $title]);
            $this->conversationTitle = $title;
        }

        $conv = AnnaAiConversation::find($this->conversationId);
        if ($conv) {
            $conv->touch();
        }

        $this->loadConversations();
        return $msg;
    }

    public function toggle()
    {
        $this->isOpen = !$this->isOpen;
    }

    public function open()
    {
        $this->isOpen = true;
    }

    public function sendMessage()
    {
        if (!trim($this->message)) return;

        $userMessage = trim($this->message);
        $this->message = '';
        $this->isLoading = true;
        set_time_limit(120);

        $this->saveMessage('user', $userMessage);

        $this->messages[] = [
            'role' => 'user',
            'content' => $userMessage,
            'timestamp' => now()->toDateTimeString(),
        ];
        $this->conversationHistory[] = ['role' => 'user', 'content' => $userMessage];

        $context = [
            'current_page' => $this->currentPage,
            'current_route' => $this->currentRoute,
            'company_name' => $this->getCompany()?->name ?? '',
            'user_name' => auth()->user()?->name ?? '',
        ];

        $lowerMessage = strtolower($userMessage);

        if ($this->handleAutonomousCommand($lowerMessage, $userMessage)) {
            $this->isLoading = false;
            return;
        }

        if ($this->handleDirectAction($userMessage)) {
            $this->isLoading = false;
            return;
        }

        $chartResponse = $this->chartEngine->handleChartRequest($userMessage);
        if ($chartResponse) {
            $content = $chartResponse['content'] ?? "Here's the chart you requested.";
            $this->addAssistantMessage($content, [
                'chart_data' => $chartResponse['chart_data'],
            ]);
            $this->isLoading = false;
            return;
        }

        $dataResponse = $this->dataQuery->handleQuery($userMessage);
        if ($dataResponse) {
            $this->addAssistantMessage($dataResponse['content'], [
                'chart_data' => $dataResponse['chart_data'] ?? null,
            ]);
            $this->isLoading = false;
            return;
        }

        $response = $this->agentService->chat($userMessage, $this->conversationHistory, $context);

        $actions = $response['actions'] ?? [];
        $chartData = $response['chart_data'] ?? null;

        $dataChanged = false;
        if (!empty($actions)) {
            foreach ($actions as $action) {
                if ($this->permissionService->requiresConfirmation($action['type'] ?? '', $action['module'] ?? '')) {
                    if (!($action['confirmed'] ?? false)) continue;
                }
                $result = $this->actionExecutor->executeSingle($action);
                $action['result'] = $result;
                if (in_array($action['type'] ?? '', ['create', 'update', 'delete']) && ($result['success'] ?? false)) {
                    $dataChanged = true;
                }
            }
        }

        if ($dataChanged) {
            $this->dispatch('anna-data-changed');
        }

        $this->addAssistantMessage($response['content'], [
            'chart_data' => $chartData,
            'actions' => $actions,
            'provider' => $response['provider'],
        ]);

        $this->isLoading = false;
        $this->dispatch('anna-agent-response');
    }

    protected function addAssistantMessage(string $content, array $extra = [])
    {
        $this->messages[] = [
            'role' => 'assistant',
            'content' => $content,
            'chart_data' => $extra['chart_data'] ?? null,
            'provider' => $extra['provider'] ?? null,
            'actions' => $extra['actions'] ?? [],
            'timestamp' => now()->toDateTimeString(),
        ];

        $this->saveMessage('assistant', $content, [
            'chart_data' => $extra['chart_data'] ?? null,
            'action_result' => !empty($extra['actions']) ? $extra['actions'][0] ?? null : null,
        ]);
        $this->conversationHistory[] = ['role' => 'assistant', 'content' => $content];
    }

    protected function handleAutonomousCommand(string $lower, string $original): bool
    {
        $triggers = [
            'run audit' => 'audit', 'run an audit' => 'audit', 'audit the system' => 'audit',
            'system audit' => 'audit', 'health check' => 'audit',
            'research competitors' => 'research', 'competitor research' => 'research',
            'run improvement' => 'improvement', 'improve the system' => 'improvement',
            'auto improve' => 'improvement', 'full cycle' => 'improvement',
            'task status' => 'tasks', 'show tasks' => 'tasks', 'agent stats' => 'tasks',
        ];

        $matchedCommand = null;
        foreach ($triggers as $phrase => $command) {
            if (str_contains($lower, $phrase)) { $matchedCommand = $command; break; }
        }

        if (!$matchedCommand) return false;

        try {
            match ($matchedCommand) {
                'audit' => $this->runAudit($original),
                'research' => $this->runResearch($original),
                'improvement' => $this->runImprovement($original),
                'tasks' => $this->showTasks(),
            };
        } catch (\Exception $e) {
            $this->addAssistantMessage("Error: {$e->getMessage()}", ['provider' => 'System']);
        }

        $this->dispatch('anna-agent-response');
        return true;
    }

    protected function runAudit(string $original): void
    {
        $this->addAssistantMessage("Running full ERP system audit...", ['provider' => 'System']);

        $result = $this->improvementService->runAuditOnly();
        $score = $result['summary']['score'] ?? 0;
        $issues = $result['summary']['total_issues'] ?? 0;
        $warnings = $result['summary']['total_warnings'] ?? 0;

        $summary = "**Audit Complete**\n- Health Score: {$score}/100\n- Issues: {$issues}\n- Warnings: {$warnings}\n\n";
        if ($issues > 0 || $warnings > 0) {
            $summary .= "**Issues:**\n";
            foreach ($result as $key => $section) {
                if (is_array($section) && !empty($section['issues_list'])) {
                    foreach ($section['issues_list'] as $issue) { $summary .= "- {$issue}\n"; }
                }
            }
            foreach ($result as $key => $section) {
                if (is_array($section) && !empty($section['warnings_list'])) {
                    foreach ($section['warnings_list'] as $warn) { $summary .= "- {$warn}\n"; }
                }
            }
            $summary .= "\nView full report at: /anna-ai/dashboard";
        } else {
            $summary .= "No issues found. The system looks healthy!";
        }

        $this->addAssistantMessage($summary, ['provider' => 'Audit Engine']);
    }

    protected function runResearch(string $original): void
    {
        $this->addAssistantMessage("Researching competitor ERP systems...", ['provider' => 'System']);

        $researchService = app(AnnaAiResearchService::class);
        $result = $researchService->researchCompetitors();

        $summary = "**Competitor Research Complete**\n\n";
        foreach ($result['competitors'] ?? [] as $name => $data) {
            $summary .= "**{$name}**\n";
            if (!empty($data['description'])) $summary .= "{$data['description']}\n";
            if (!empty($data['key_features'])) $summary .= "Features: " . implode(', ', array_slice($data['key_features'], 0, 5)) . "\n";
            $summary .= "\n";
        }
        if (!empty($result['comparison']['gaps'])) {
            $summary .= "**Feature Gaps:**\n";
            foreach ($result['comparison']['gaps'] as $gap) {
                $summary .= "- {$gap['gap']} ({$gap['competitor']})\n";
            }
        }
        $summary .= "\nView full research at: /anna-ai/dashboard";

        $this->addAssistantMessage($summary, ['provider' => 'Research Engine']);
    }

    protected function runImprovement(string $original): void
    {
        $this->addAssistantMessage("Starting full auto-improvement cycle: Research > Audit > Plan > Execute > Re-audit...", ['provider' => 'System']);

        $result = $this->improvementService->runFullCycle();
        $summary = "**Auto-Improvement Cycle Complete**\n\n";

        if (!empty($result['improvement_score'])) {
            $s = $result['improvement_score'];
            $summary .= "**Score:** {$s['score_before']} -> {$s['score_after']} ({$s['change']} change)\n";
            $summary .= "**Issues Fixed:** {$s['issues_fixed']}\n\n";
        }
        if (!empty($result['plan'])) {
            $high = count(array_filter($result['plan'], fn($i) => ($i['priority'] ?? '') === 'high'));
            $med = count(array_filter($result['plan'], fn($i) => ($i['priority'] ?? '') === 'medium'));
            $summary .= "**Plan:** {$high} high, {$med} medium priority items\n\n";
        }
        if (!empty($result['execution'])) {
            $summary .= "**Execution:** {$result['execution']['executed']} auto-fixes applied, {$result['execution']['skipped']} need manual review\n";
        }
        $summary .= "\nView full report at: /anna-ai/dashboard";

        $this->addAssistantMessage($summary, ['provider' => 'Improvement Engine']);
    }

    protected function showTasks(): void
    {
        $stats = $this->taskManager->getStats();
        $recent = $this->taskManager->recent(5);
        $content = "**Task Queue Status**\n- Total: {$stats['total']}\n- Running: {$stats['running']}\n- Completed: {$stats['completed']}\n- Failed: {$stats['failed']}\n\n";
        if (!empty($recent)) {
            $content .= "**Recent:**\n";
            foreach ($recent as $task) {
                $icon = match ($task['status']) { 'completed' => '[x]', 'failed' => '[!]', 'running' => '[*]', default => '[ ]' };
                $content .= "- {$icon} {$task['title']}\n";
            }
            $content .= "\nView all at: /anna-ai/dashboard";
        }
        $this->addAssistantMessage($content, ['provider' => 'Task Manager']);
    }

    protected function handleDirectAction(string $message): bool
    {
        $lower = strtolower($message);

        $confirmWords = ['yes', 'yeah', 'do it', 'go ahead', 'confirm', 'yep', 'sure', 'ok', 'okay', 'correct'];
        $isConfirm = in_array(trim($lower), $confirmWords)
            || preg_match('/^(?:yes|yeah|do it|go ahead|confirm)\s+(?:delete|remove|create|add|update|edit)\b/i', $message);

        if ($isConfirm && count($this->conversationHistory) >= 2) {
            for ($i = count($this->conversationHistory) - 1; $i >= 0; $i--) {
                if ($this->conversationHistory[$i]['role'] === 'user') {
                    $previousMsg = $this->conversationHistory[$i]['content'];
                    if ($this->replayAction($previousMsg)) return true;
                    break;
                }
            }
        }

        $actionTriggers = [
            'create' => ['create', 'add', 'make', 'new', 'insert'],
            'delete' => ['delete', 'remove', 'erase', 'destroy', 'cancel'],
            'update' => ['update', 'edit', 'change', 'modify', 'set'],
            'navigate' => ['navigate', 'go to', 'open', 'show'],
        ];

        $actionType = null;
        foreach ($actionTriggers as $type => $words) {
            foreach ($words as $word) {
                if (str_contains($lower, $word)) { $actionType = $type; break 2; }
            }
        }

        if (!$actionType) return false;

        $moduleMap = [
            'customer' => 'customers', 'customers' => 'customers',
            'lead' => 'leads', 'leads' => 'leads',
            'quote' => 'quotes', 'quotes' => 'quotes',
            'invoice' => 'invoices', 'invoices' => 'invoices',
            'payment' => 'payments', 'payments' => 'payments',
            'vendor' => 'vendors', 'vendors' => 'vendors',
            'purchase order' => 'purchase_orders',
            'bill' => 'bills', 'bills' => 'bills',
            'expense' => 'expenses', 'expenses' => 'expenses',
            'product' => 'products', 'products' => 'products',
            'warehouse' => 'warehouses', 'warehouses' => 'warehouses',
            'batch' => 'batches', 'batches' => 'batches',
            'employee' => 'employees', 'employees' => 'employees',
            'department' => 'departments', 'departments' => 'departments',
            'project' => 'projects', 'projects' => 'projects',
            'task' => 'tasks', 'tasks' => 'tasks',
            'leave' => 'leave_applications',
            'attendance' => 'attendances', 'attendances' => 'attendances',
            'work order' => 'work_orders',
            'milestone' => 'milestones', 'milestones' => 'milestones',
        ];

        $resolvedModule = null;
        foreach ($moduleMap as $phrase => $module) {
            if (str_contains($lower, $phrase)) { $resolvedModule = $module; break; }
        }

        if ($actionType === 'navigate' && $resolvedModule) {
            $result = $this->actionExecutor->executeSingle(['type' => 'navigate', 'module' => $resolvedModule, 'data' => []]);
            $url = $result['url'] ?? '#';
            $this->addAssistantMessage("Navigating to **{$resolvedModule}**...\n\n[Go to {$resolvedModule}]({$url})", [
                'provider' => 'Action Executor',
                'actions' => [['type' => 'navigate', 'module' => $resolvedModule, 'status' => 'completed']],
            ]);
            $this->dispatch('anna-agent-response');
            return true;
        }

        if (!$resolvedModule) return false;

        $name = $this->extractName($message, $resolvedModule);
        $data = $this->parseCreateData($resolvedModule, $name, $message, $actionType);

        if (in_array($actionType, ['delete', 'update'])) {
            $recordId = $this->findRecordIdByName($resolvedModule, $name);
            if (!$recordId) {
                $this->addAssistantMessage("Could not find a **{$resolvedModule}** named \"{$name}\" to {$actionType}. Try searching first.", [
                    'provider' => 'Action Executor',
                ]);
                $this->dispatch('anna-agent-response');
                return true;
            }
            $data['id'] = $recordId;
        }

        $result = $this->actionExecutor->executeSingle(['type' => $actionType, 'module' => $resolvedModule, 'data' => $data]);
        $success = $result['success'] ?? false;
        $verb = match($actionType) { 'create' => 'created', 'update' => 'updated', 'delete' => 'deleted', default => 'processed' };

        $content = $success
            ? "**{$resolvedModule} {$verb} successfully!**\n\n" . $this->formatResult($result)
            : "**Failed to {$actionType} {$resolvedModule}:** {$result['message']}";

        $this->addAssistantMessage($content, [
            'provider' => 'Action Executor',
            'actions' => [['type' => $actionType, 'module' => $resolvedModule, 'status' => $success ? 'completed' : 'failed']],
        ]);

        if ($success && in_array($actionType, ['create', 'update', 'delete'])) {
            $this->dispatch('anna-data-changed');
        }

        $this->dispatch('anna-agent-response');
        return true;
    }

    protected function extractName(string $message, string $module): string
    {
        $lower = strtolower($message);
        $stripQuotes = fn($s) => trim($s, " \t\n\r\0\x0B\"'");

        if (preg_match('/named\s+(.+?)(?:\.|$| with | email | phone )/i', $message, $m)) return $stripQuotes($m[1]);
        if (preg_match('/called\s+(.+?)(?:\.|$| with | email | phone )/i', $message, $m)) return $stripQuotes($m[1]);
        if (preg_match('/(?:with name|titled)\s+"([^"]+)"/i', $message, $m)) return $stripQuotes($m[1]);
        if (preg_match('/(?:with name|titled)\s+(\S+(?:\s+\S+){0,3})/i', $message, $m)) return $stripQuotes($m[1]);
        if (preg_match('/(\w+)\'\s+(?:status|email|phone|name|type|amount|price|company)\b/i', $message, $m)) return ucfirst($m[1]);

        $singular = rtrim(str_replace('_', ' ', $module), 's');
        $plural = $singular . 's';
        $modPat = preg_quote($singular, '/') . '(?:s|es)?';

        if (preg_match('/(?:a|an|one|the)\s+(?:new\s+)?(?:demo|test|sample)\s+' . $modPat . '\s+(.+?)(?:\.|$| with | email | phone )/i', $message, $m)) {
            $c = $stripQuotes($m[1]); if (!in_array(strtolower($c), ['with', 'and', 'for', 'named', 'called'])) return ucfirst($c);
        }

        if (preg_match('/(?:demo|test|sample)\s+' . $modPat . '\s+(\S+)/i', $message, $m)) {
            return ucfirst($m[1]);
        }

        if (preg_match('/\b(?:the|a|an)\s+(?:new\s+)?(\S+)\s+' . $modPat . '\s*$/i', $message, $m)) {
            $adj = strtolower($m[1]);
            if ($adj === 'new') return 'New ' . ucfirst($singular);
            return ucfirst($adj) . ' ' . ucfirst($singular);
        }

        if (preg_match('/\b(?:' . preg_quote($singular, '/') . '|' . preg_quote($plural, '/') . ')\s+(?:named|called)\s+(.+?)$/i', $lower, $m)) return $stripQuotes($m[1]);

        $actionWords = 'create|add|make|new|insert|delete|remove|erase|destroy|cancel|update|edit|change|modify|set|navigate|go|open|show|view|list|find|search|get|fetch';
        if (preg_match('/\b(?!' . $actionWords . ')(\S+)\s+' . $modPat . '\s*$/i', $message, $m)) {
            return ucfirst($m[1]) . ' ' . ucfirst($singular);
        }

        if (preg_match('/\b' . $modPat . '\s*$/i', $lower, $m)) return ucfirst($singular);

        return 'New ' . ucfirst($singular);
    }

    protected function parseCreateData(string $module, string $name, string $fullMessage, string $actionType = 'create'): array
    {
        $data = [];

        if ($actionType === 'create') {
            $data['name'] = $name ?: 'Demo ' . ucfirst(str_replace('_', ' ', $module));
        }

        if (preg_match('/email\s+(?:to\s+)?(\S+@\S+)/i', $fullMessage, $m)) $data['email'] = $m[1];
        if (preg_match('/phone\s+(?:to\s+)?([\d\s\-+()]+?)(?:\s*\.\s*|\s*$)/i', $fullMessage, $m)) $data['phone'] = trim($m[1]);
        if (preg_match('/(?:status|type)\s+(?:to\s+)?(\w+)/i', $fullMessage, $m)) $data['status'] = strtolower($m[1]);
        if (preg_match('/(?:amount|price|value)\s+(?:to\s+)?([\d.]+)/i', $fullMessage, $m)) $data['amount'] = $m[1];
        if (preg_match('/name\s+(?:to|is|=|:)\s+(.+?)(?:\.|,|\s*$)/i', $fullMessage, $m)) $data['name'] = trim($m[1]);

        if ($actionType === 'create') {
            if ($module === 'customers') { $data['email'] ??= 'demo@example.com'; $data['phone'] ??= '1234567890'; }
            if ($module === 'leads') { $data['email'] ??= 'lead@example.com'; $data['status'] ??= 'new'; $company = $this->getCompany(); $data['company_name'] ??= $company?->name ?? 'Default Company'; }
            if ($module === 'products') { $data['price'] ??= 0; $data['unit'] ??= 'pcs'; }
            if ($module === 'employees') { $data['email'] ??= 'employee@example.com'; $data['status'] ??= 'active'; }
            if ($module === 'invoices') { $data['amount'] ??= 0; $data['status'] ??= 'draft'; }
            if ($module === 'quotes') { $data['amount'] ??= 0; $data['status'] ??= 'draft'; }
        }

        return $data;
    }

    protected function replayAction(string $previousMessage): bool
    {
        if (preg_match('/(?:delete|remove|create|add|new|update|edit|navigate|go\s+to|open|show)\b/i', $previousMessage)) {
            return $this->handleDirectAction($previousMessage);
        }
        return false;
    }

    protected function findRecordIdByName(string $module, string $name): ?string
    {
        $modelMap = [
            'customers' => \App\Models\Customer::class,
            'leads' => \App\Models\Lead::class,
            'quotes' => \App\Models\Quote::class,
            'invoices' => \App\Models\Invoice::class,
            'payments' => \App\Models\Payment::class,
            'vendors' => \App\Models\Vendor::class,
            'purchase_orders' => \App\Models\PurchaseOrder::class,
            'bills' => \App\Models\Bill::class,
            'expenses' => \App\Models\Expense::class,
            'products' => \App\Models\Product::class,
            'warehouses' => \App\Models\Warehouse::class,
            'batches' => \App\Models\Batch::class,
            'employees' => \App\Models\Employee::class,
            'departments' => \App\Models\Department::class,
            'projects' => \App\Models\Project::class,
            'tasks' => \App\Models\Task::class,
            'milestones' => \App\Models\Milestone::class,
            'attendances' => \App\Models\Attendance::class,
            'leave_applications' => \App\Models\LeaveApplication::class,
        ];

        $class = $modelMap[$module] ?? null;
        if (!$class || !method_exists($class, 'where')) return null;

        $companyId = $this->getCompany()?->id;

        $record = $class::where('company_id', $companyId)
            ->where(function($q) use ($name) {
                $q->whereRaw('LOWER(name) = LOWER(?)', [$name])
                  ->orWhereRaw('LOWER(title) = LOWER(?)', [$name]);
            })
            ->first();

        if (!$record) {
            $record = $class::where('company_id', $companyId)
                ->where(function($q) use ($name) {
                    $q->whereRaw('LOWER(name) LIKE LOWER(?)', ["{$name}%"])
                      ->orWhereRaw('LOWER(title) LIKE LOWER(?)', ["{$name}%"]);
                })
                ->first();
        }

        if (!$record) {
            $record = $class::where('company_id', $companyId)
                ->where(function($q) use ($name) {
                    $q->whereRaw('LOWER(name) LIKE LOWER(?)', ["%{$name}%"])
                      ->orWhereRaw('LOWER(title) LIKE LOWER(?)', ["%{$name}%"]);
                })
                ->first();
        }

        if (!$record) {
            $words = array_filter(explode(' ', strtolower($name)));
            foreach ($words as $word) {
                if (strlen($word) < 2) continue;
                $record = $class::where('company_id', $companyId)
                    ->where(function($q) use ($word) {
                        $q->whereRaw('LOWER(name) LIKE LOWER(?)', ["%{$word}%"])
                          ->orWhereRaw('LOWER(title) LIKE LOWER(?)', ["%{$word}%"]);
                    })
                    ->first();
                if ($record) break;
            }
        }

        return $record?->id;
    }

    protected function formatResult(array $result): string
    {
        $lines = [];
        foreach ($result as $key => $value) {
            if (is_scalar($value) && $key !== 'success') $lines[] = "- {$key}: {$value}";
        }
        return implode("\n", $lines);
    }

    public function clearChat()
    {
        if ($this->conversationId) {
            AnnaAiMessage::where('conversation_id', $this->conversationId)->delete();
        }
        $this->messages = [];
        $this->conversationHistory = [];
    }

    protected function getPageTitle(): string
    {
        $route = request()->path();
        $map = [
            'dashboard' => 'Dashboard', 'sales/leads' => 'Sales Leads', 'sales/customers' => 'Customers',
            'sales/quotes' => 'Quotes', 'sales/sales-orders' => 'Sales Orders', 'sales/invoices' => 'Invoices',
            'sales/payments' => 'Payments', 'sales/credit-notes' => 'Credit Notes',
            'purchase/vendors' => 'Vendors', 'purchase/purchase-orders' => 'Purchase Orders',
            'purchase/bills' => 'Bills', 'purchase/expenses' => 'Expenses',
            'inventory/products' => 'Products', 'inventory/product-categories' => 'Product Categories',
            'inventory/stocks' => 'Stock Levels', 'inventory/warehouses' => 'Warehouses',
            'inventory/batches' => 'Batches', 'manufacturing/work-orders' => 'Work Orders',
            'manufacturing/bill-of-materials' => 'Bill of Materials', 'manufacturing/work-centers' => 'Work Centers',
            'finance/chart-of-accounts' => 'Chart of Accounts', 'finance/journal-entries' => 'Journal Entries',
            'finance/bank-accounts' => 'Bank Accounts', 'finance/budgets' => 'Budgets',
            'finance/cost-centers' => 'Cost Centers', 'finance/taxes' => 'Taxes',
            'hr/employees' => 'Employees', 'hr/departments' => 'Departments', 'hr/attendances' => 'Attendance',
            'hr/leave-applications' => 'Leave Applications', 'hr/payroll-runs' => 'Payroll',
            'hr/loans' => 'Loans', 'hr/expense-claims' => 'Expense Claims', 'projects' => 'Projects',
            'projects/tasks' => 'Tasks', 'projects/milestones' => 'Milestones', 'documents' => 'Documents',
        ];
        return $map[$route] ?? ucfirst(str_replace('/', ' / ', $route));
    }

    protected function getCompany(): ?Company
    {
        $companyId = session('active_company_id');
        if ($companyId) return Company::find($companyId);
        return auth()->user()?->companies->first();
    }

    public function render()
    {
        return view('livewire.anna-ai.agent-panel');
    }
}
