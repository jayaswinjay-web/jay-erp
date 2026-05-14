<?php

namespace App\Services;

use App\Models\AnnaAiConversation;
use App\Models\AnnaAiMessage;
use App\Models\AnnaAiSkill;
use App\Models\AnnaAiTemplate;
use App\Models\Company;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class AnnaAiService
{
    protected AnnaAiDataQueryService $dataQuery;
    protected AnnaAiChartEngine $chartEngine;
    protected AnnaAiActionExecutor $actionExecutor;
    protected AIPredictionService $predictionService;

    public function __construct(
        AnnaAiDataQueryService $dataQuery,
        AnnaAiChartEngine $chartEngine,
        AnnaAiActionExecutor $actionExecutor,
        AIPredictionService $predictionService
    ) {
        $this->dataQuery = $dataQuery;
        $this->chartEngine = $chartEngine;
        $this->actionExecutor = $actionExecutor;
        $this->predictionService = $predictionService;
    }

    public function createConversation(User $user, Company $company, string $title = null): AnnaAiConversation
    {
        return AnnaAiConversation::create([
            'user_id' => $user->id,
            'company_id' => $company->id,
            'title' => $title ?? 'New Conversation',
            'context' => [
                'user_role' => $user->roles->pluck('name')->first(),
                'company_name' => $company->name,
                'started_at' => now()->toDateTimeString(),
            ],
        ]);
    }

    public function sendMessage(AnnaAiConversation $conversation, string $message): array
    {
        $userMessage = AnnaAiMessage::create([
            'conversation_id' => $conversation->id,
            'role' => 'user',
            'content' => $message,
        ]);

        $conversation->update(['updated_at' => now()]);

        if (empty($conversation->title) || $conversation->title === 'New Conversation') {
            $conversation->update(['title' => Str::limit($message, 50)]);
        }

        $response = $this->processMessage($conversation, $message);

        $assistantMessage = AnnaAiMessage::create([
            'conversation_id' => $conversation->id,
            'role' => 'assistant',
            'content' => $response['content'],
            'chart_data' => $response['chart_data'] ?? null,
            'action_executed' => $response['action_executed'] ?? null,
            'action_result' => $response['action_result'] ?? null,
            'metadata' => $response['metadata'] ?? [],
        ]);

        return [
            'user_message' => $userMessage,
            'assistant_message' => $assistantMessage,
            'chart_data' => $response['chart_data'] ?? null,
            'action_executed' => $response['action_executed'] ?? null,
            'action_result' => $response['action_result'] ?? null,
        ];
    }

    protected function processMessage(AnnaAiConversation $conversation, string $message): array
    {
        $lowerMessage = strtolower($message);

        $chartResponse = $this->chartEngine->handleChartRequest($message);
        if ($chartResponse) {
            return $chartResponse;
        }

        $actionResponse = $this->actionExecutor->handleRequest($message);
        if ($actionResponse) {
            return $actionResponse;
        }

        $dataResponse = $this->dataQuery->handleQuery($message);
        if ($dataResponse) {
            return $dataResponse;
        }

        if ($this->containsPredictiveKeywords($lowerMessage)) {
            return $this->generatePredictionResponse($conversation, $message);
        }

        return $this->generateGeneralResponse($conversation, $message);
    }

    protected function containsPredictiveKeywords(string $message): bool
    {
        $keywords = ['predict', 'forecast', 'trend', 'projection', 'estimate', 'future', 'expect', 'will be', 'going to'];
        foreach ($keywords as $keyword) {
            if (str_contains($message, $keyword)) {
                return true;
            }
        }
        return false;
    }

    protected function generatePredictionResponse(AnnaAiConversation $conversation, string $message): array
    {
        $company = $conversation->company;
        $insights = $this->predictionService->getPredictiveInsights($company);

        $content = $this->buildPredictionMessage($message, $insights);

        return [
            'content' => $content,
            'metadata' => ['type' => 'prediction', 'insights' => $insights],
        ];
    }

    protected function buildPredictionMessage(string $message, array $insights): string
    {
        $response = "Based on your company's data, here are the predictive insights:\n\n";

        if (isset($insights['revenue_forecast'])) {
            $forecast = $insights['revenue_forecast'];
            $trend = ucfirst($forecast['trend']);
            $response .= "**Revenue Forecast:** {$trend} trend detected. ";
            if (isset($forecast['predicted'])) {
                $response .= "Predicted revenue: $" . number_format($forecast['predicted'], 2);
            }
            $response .= " (Confidence: " . round(($forecast['confidence'] ?? 0.5) * 100) . "%)\n\n";
        }

        if (isset($insights['cash_flow_forecast'])) {
            $cf = $insights['cash_flow_forecast'];
            $response .= "**Cash Flow:** Predicted inflow: $" . number_format($cf['predicted_inflow'] ?? 0, 2);
            $response .= ", Outflow: $" . number_format($cf['predicted_outflow'] ?? 0, 2);
            $response .= ", Net: $" . number_format($cf['net_cash_flow'] ?? 0, 2) . "\n\n";
        }

        if (isset($insights['lead_conversion'])) {
            $lc = $insights['lead_conversion'];
            $response .= "**Lead Conversion:** Current rate: {$lc['conversion_rate']}%";
            $response .= ". Predicted conversions this month: {$lc['predicted_conversions']}\n\n";
        }

        if (!empty($insights['anomalies'])) {
            $response .= "**Anomalies Detected:**\n";
            foreach ($insights['anomalies'] as $anomaly) {
                $response .= "- {$anomaly['type']} in {$anomaly['metric']}: " . ($anomaly['deviation'] ?? 'N/A') . "% deviation\n";
            }
        }

        return $response;
    }

    protected function generateGeneralResponse(AnnaAiConversation $conversation, string $message): array
    {
        $company = $conversation->company;
        $skills = AnnaAiSkill::active()->get();

        $matchedSkill = null;
        foreach ($skills as $skill) {
            if ($skill->matchesTrigger($message)) {
                $matchedSkill = $skill;
                break;
            }
        }

        if ($matchedSkill) {
            return $this->executeSkill($matchedSkill, $message, $company);
        }

        $content = $this->getKnowledgeResponse($message, $company);

        return [
            'content' => $content,
            'metadata' => ['type' => 'general'],
        ];
    }

    protected function executeSkill(AnnaAiSkill $skill, string $message, Company $company): array
    {
        $category = strtolower($skill->category);

        switch ($category) {
            case 'sales':
                return $this->dataQuery->handleSalesQuery($message, $company);
            case 'finance':
                return $this->dataQuery->handleFinanceQuery($message, $company);
            case 'inventory':
                return $this->dataQuery->handleInventoryQuery($message, $company);
            case 'hr':
                return $this->dataQuery->handleHrQuery($message, $company);
            case 'purchase':
                return $this->dataQuery->handlePurchaseQuery($message, $company);
            case 'projects':
                return $this->dataQuery->handleProjectQuery($message, $company);
            case 'manufacturing':
                return $this->dataQuery->handleManufacturingQuery($message, $company);
            default:
                return $this->dataQuery->handleGeneralQuery($message, $company);
        }
    }

    protected function getKnowledgeResponse(string $message, Company $company): string
    {
        $templates = AnnaAiTemplate::global()
            ->orWhere('company_id', $company->id)
            ->get();

        foreach ($templates as $template) {
            $content = $template->content;
            if (isset($content['keywords'])) {
                foreach ($content['keywords'] as $keyword) {
                    if (stripos($message, $keyword) !== false) {
                        return $content['response'] ?? '';
                    }
                }
            }
        }

        return $this->getFallbackResponse($message);
    }

    protected function getFallbackResponse(string $message): string
    {
        $lower = strtolower($message);

        if (str_contains($lower, 'hello') || str_contains($lower, 'hi') || str_contains($lower, 'hey')) {
            return "Hello! I'm Anna AI, your intelligent assistant for JAY ERP. I can help you with:\n\n" .
                "- **Sales:** View leads, customers, invoices, revenue trends\n" .
                "- **Finance:** Check financial reports, cash flow, budgets\n" .
                "- **Inventory:** Stock levels, product info, warehouse status\n" .
                "- **HR:** Employee info, attendance, leave, payroll\n" .
                "- **Purchase:** Vendors, purchase orders, bills\n" .
                "- **Projects:** Project status, tasks, milestones\n" .
                "- **Manufacturing:** Work orders, BOM, production status\n" .
                "- **Analytics:** Generate charts, forecasts, and predictions\n" .
                "- **Actions:** Navigate to pages, create records, generate reports\n\n" .
                "How can I help you today?";
        }

        if (str_contains($lower, 'help') || str_contains($lower, 'what can you do')) {
            return "I'm Anna AI, and I can assist you with:\n\n" .
                "**Data Queries:** Ask about any ERP data - invoices, customers, inventory, employees, etc.\n" .
                "**Charts & Analytics:** Say 'show me a chart of...' to generate visualizations\n" .
                "**Predictions:** Ask for revenue forecasts, cash flow predictions, or trend analysis\n" .
                "**Navigation:** Say 'go to...' or 'open...' to navigate within JAY ERP\n" .
                "**Reports:** Request summaries and reports for any module\n" .
                "**Actions:** Create records, update statuses, and perform common tasks\n\n" .
                "Try asking: 'What's our revenue this month?' or 'Show me a chart of sales trends'";
        }

        return "I understand you're asking about: \"{$message}\"\n\n" .
            "I can help you explore your ERP data, generate charts, make predictions, and perform actions. " .
            "Try rephrasing your question or ask me about sales, finance, inventory, HR, projects, or manufacturing data.";
    }

    public function getConversations(User $user, Company $company): array
    {
        return AnnaAiConversation::byUser($user->id)
            ->byCompany($company->id)
            ->recent(20)
            ->get()
            ->map(function ($conv) {
                return [
                    'id' => $conv->id,
                    'title' => $conv->title,
                    'updated_at' => $conv->updated_at->diffForHumans(),
                    'message_count' => $conv->messages()->count(),
                ];
            })
            ->toArray();
    }

    public function getConversationHistory(string $conversationId): array
    {
        $conversation = AnnaAiConversation::with('messages')->find($conversationId);
        if (!$conversation) {
            return [];
        }

        return [
            'conversation' => [
                'id' => $conversation->id,
                'title' => $conversation->title,
                'created_at' => $conversation->created_at->toDateTimeString(),
            ],
            'messages' => $conversation->messages->map(function ($msg) {
                return [
                    'id' => $msg->id,
                    'role' => $msg->role,
                    'content' => $msg->content,
                    'chart_data' => $msg->chart_data,
                    'action_executed' => $msg->action_executed,
                    'action_result' => $msg->action_result,
                    'created_at' => $msg->created_at->toDateTimeString(),
                ];
            })->toArray(),
        ];
    }

    public function deleteConversation(string $conversationId): bool
    {
        $conversation = AnnaAiConversation::find($conversationId);
        if ($conversation) {
            $conversation->messages()->delete();
            return $conversation->delete();
        }
        return false;
    }

    public function getAvailableSkills(): array
    {
        return AnnaAiSkill::active()
            ->get()
            ->map(function ($skill) {
                return [
                    'id' => $skill->id,
                    'name' => $skill->name,
                    'description' => $skill->description,
                    'category' => $skill->category,
                    'triggers' => $skill->triggers,
                ];
            })
            ->toArray();
    }

    public function getStats(Company $company): array
    {
        return [
            'total_conversations' => AnnaAiConversation::byCompany($company->id)->count(),
            'total_messages' => AnnaAiMessage::whereHas('conversation', function ($q) use ($company) {
                $q->where('company_id', $company->id);
            })->count(),
            'charts_generated' => AnnaAiMessage::whereHas('conversation', function ($q) use ($company) {
                $q->where('company_id', $company->id);
            })->whereNotNull('chart_data')->count(),
            'actions_executed' => AnnaAiMessage::whereHas('conversation', function ($q) use ($company) {
                $q->where('company_id', $company->id);
            })->whereNotNull('action_executed')->count(),
            'active_skills' => AnnaAiSkill::active()->count(),
        ];
    }
}
