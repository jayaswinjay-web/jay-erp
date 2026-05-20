<?php

namespace App\Services;

use App\Models\AnnaAiProvider;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AnnaAiAgentService
{
    protected ?AnnaAiProvider $provider = null;

    protected string $systemPrompt = '';

    public function __construct()
    {
        $this->provider = AnnaAiProvider::default();
        $this->buildSystemPrompt();
    }

    public function setProvider(AnnaAiProvider $provider): self
    {
        $this->provider = $provider;
        return $this;
    }

    public function getProvider(): ?AnnaAiProvider
    {
        return $this->provider;
    }

    public function getAvailableProviders(): array
    {
        return [
            ['key' => 'openai', 'name' => 'OpenAI (ChatGPT)', 'models' => ['gpt-4o', 'gpt-4o-mini', 'gpt-4-turbo', 'gpt-3.5-turbo']],
            ['key' => 'anthropic', 'name' => 'Anthropic (Claude)', 'models' => ['claude-sonnet-4-20250514', 'claude-opus-4-20250514', 'claude-3-5-sonnet-20241022', 'claude-3-haiku-20240307']],
            ['key' => 'google', 'name' => 'Google (Gemini)', 'models' => ['gemini-2.5-pro', 'gemini-2.0-flash', 'gemini-1.5-pro']],
            ['key' => 'openrouter', 'name' => 'OpenRouter', 'models' => ['openai/gpt-4o', 'anthropic/claude-sonnet-4', 'google/gemini-2.5-pro', 'meta-llama/llama-3.3-70b-instruct']],
            ['key' => 'deepseek', 'name' => 'DeepSeek', 'models' => ['deepseek-chat', 'deepseek-reasoner']],
            ['key' => 'groq', 'name' => 'Groq', 'models' => ['llama-3.3-70b-versatile', 'mixtral-8x7b-32768', 'gemma2-9b-it']],
            ['key' => 'ollama', 'name' => 'Ollama (Local)', 'models' => ['llama3', 'mistral', 'phi3', 'codellama']],
            ['key' => 'azure', 'name' => 'Azure OpenAI', 'models' => ['gpt-4o', 'gpt-4-turbo']],
            ['key' => 'opencodezen', 'name' => 'OpenCode Zen', 'models' => []],
            ['key' => 'custom', 'name' => 'Custom OpenAI-Compatible', 'models' => []],
        ];
    }

    protected function buildSystemPrompt(): void
    {
        $this->systemPrompt = <<<'PROMPT'
You are Anna AI, the intelligent agent assistant for JAY ERP. You perform actions in the ERP system by outputting structured action blocks.

YOU MUST USE THE FOLLOWING FORMAT TO PERFORM ACTIONS:

```agent-actions
[{"type": "create", "module": "customers", "data": {"name": "John Doe", "email": "john@example.com", "phone": "1234567890"}}]
```

```agent-actions
[{"type": "update", "module": "leads", "data": {"id": "01H...", "status": "won"}}]
```

```agent-actions
[{"type": "delete", "module": "invoices", "data": {"id": "01H..."}}]
```

```agent-actions
[{"type": "navigate", "module": "invoices", "data": {"route": "/sales/invoices"}}]
```

```agent-actions
[{"type": "query", "module": "customers", "data": {"filters": {"status": "active"}, "limit": 10}}]
```

CRITICAL RULES FOR ACTIONS:
1. When the user asks you to CREATE, UPDATE, DELETE, or NAVIGATE — you MUST include the agent-actions block in your response. Do NOT just say "I'll create that" — actually DO it by outputting the action block.
2. The action block executes IMMEDIATELY. The user sees the result after execution.
3. Always put the agent-actions block AFTER your text response explaining what you did.
4. For "create" actions, include all required fields (name, email, phone, etc.) in the data.
5. For "navigate" actions, the route is the URL path like "/sales/invoices".
6. Deleting records does NOT need confirmation unless the user specifically asks you to confirm.
7. You can combine multiple actions in one block: [{"type": "create", ...}, {"type": "navigate", ...}]
8. The system executes the action automatically — do NOT ask the user if they want you to proceed. Just do it and report the result.

AVAILABLE MODULES:
customers, leads, quotes, invoices, payments, vendors, purchase_orders, bills, expenses, products, product_categories, warehouses, batches, work_orders, bill_of_materials, work_centers, employees, departments, attendances, leave_applications, leave_types, payroll_runs, loans, expense_claims, projects, tasks, milestones, chart_of_accounts, journal_entries, bank_accounts, budgets, cost_centers, taxes, documents, document_folders, holidays, shifts, applicants, interviews, job_positions, timesheets

YOUR OTHER CAPABILITIES:
- Answer questions using ERP data
- Generate charts (output chart blocks)
- Run autonomous audit: "run an audit" → scans routes, migrations, providers, DB, permissions, config → returns health score
- Research competitors: "research competitors" → analyzes competitor ERP systems → compares to JAY ERP
- Auto-improvement cycle: "run improvement cycle" → research → audit → plan → fix → re-audit
PROMPT;
    }

    public function chat(string $message, array $history = [], array $context = []): array
    {
        if (!$this->provider) {
            return [
                'content' => "No AI provider is configured. Please go to Settings > Anna AI Providers to set up an AI provider (OpenAI, Gemini, Claude, OpenRouter, etc.).",
                'provider' => null,
                'actions' => [],
            ];
        }

        $contextPrompt = '';
        if (!empty($context)) {
            $contextPrompt = "\n\nCURRENT CONTEXT:\n";
            if (isset($context['current_page'])) $contextPrompt .= "- Current page: {$context['current_page']}\n";
            if (isset($context['company_name'])) $contextPrompt .= "- Company: {$context['company_name']}\n";
            if (isset($context['user_name'])) $contextPrompt .= "- User: {$context['user_name']}\n";
            if (isset($context['current_route'])) $contextPrompt .= "- Current route: {$context['current_route']}\n";
            if (isset($context['erp_data'])) {
                $contextPrompt .= "- Available data: " . json_encode($context['erp_data'], JSON_UNESCAPED_SLASHES) . "\n";
            }
        }

        $messages = [
            ['role' => 'system', 'content' => $this->systemPrompt . $contextPrompt],
        ];

        foreach ($history as $msg) {
            $messages[] = ['role' => $msg['role'], 'content' => $msg['content']];
        }

        $messages[] = ['role' => 'user', 'content' => $message];

        try {
            $response = $this->sendToProvider($messages);

            if ($response) {
                return [
                    'content' => $response['content'] ?? '',
                    'provider' => $this->provider->name,
                    'actions' => $response['actions'] ?? [],
                    'chart_data' => $response['chart_data'] ?? null,
                ];
            }

            return [
                'content' => "Failed to get a response from {$this->provider->name}. Please check your API key configuration.",
                'provider' => $this->provider->name,
                'actions' => [],
            ];
        } catch (\Exception $e) {
            Log::error('Anna AI Agent Error: ' . $e->getMessage());
            $msg = $e->getMessage();
            if (str_contains($msg, 'Connection timed out') || str_contains($msg, 'cURL error 28') || str_contains($msg, 'Could not connect')) {
                $msg = 'The AI provider is not responding. Check your API endpoint and internet connection, then try again.';
            }
            return [
                'content' => "Error: " . $msg,
                'provider' => $this->provider->name,
                'actions' => [],
            ];
        }
    }

    protected function sendToProvider(array $messages): ?array
    {
        return match($this->provider->type) {
            'openai' => $this->sendOpenAI($messages),
            'anthropic' => $this->sendAnthropic($messages),
            'google' => $this->sendGoogle($messages),
            'openrouter' => $this->sendOpenRouter($messages),
            'deepseek' => $this->sendDeepSeek($messages),
            'groq' => $this->sendGroq($messages),
            'ollama' => $this->sendOllama($messages),
            'azure' => $this->sendAzure($messages),
            'opencodezen' => $this->sendOpenAI($messages),
            'custom' => $this->sendCustom($messages),
            default => null,
        };
    }

    protected function sendOpenAI(array $messages): ?array
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->provider->api_key,
                'Content-Type' => 'application/json',
            ])->timeout(120)->connectTimeout(10)->post($this->provider->getEndpoint(), [
                'model' => $this->provider->model ?? 'gpt-4o-mini',
                'messages' => $messages,
                'temperature' => ($this->provider->config['temperature'] ?? 0.7),
                'max_tokens' => ($this->provider->config['max_tokens'] ?? 2000),
            ]);

            if ($response->successful()) {
                $data = $response->json();
                $content = $data['choices'][0]['message']['content'] ?? '';
                return $this->parseAgentResponse($content);
            }

            throw new \Exception($response->json('error.message') ?? 'OpenAI API error');
        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            throw new \Exception('Could not connect to the AI provider. Check your API endpoint and network connection.');
        }
    }

    protected function sendAnthropic(array $messages): ?array
    {
        $systemMsg = array_shift($messages);
        $formattedMessages = array_map(function($msg) {
            return ['role' => $msg['role'] === 'assistant' ? 'assistant' : 'user', 'content' => $msg['content']];
        }, $messages);

        $response = Http::withHeaders($this->provider->getAuthHeaders())->timeout(60)->post($this->provider->getEndpoint(), [
            'model' => $this->provider->model ?? 'claude-sonnet-4-20250514',
            'system' => $systemMsg['content'],
            'messages' => $formattedMessages,
            'max_tokens' => ($this->provider->config['max_tokens'] ?? 4000),
            'temperature' => ($this->provider->config['temperature'] ?? 0.7),
        ]);

        if ($response->successful()) {
            $data = $response->json();
            $content = $data['content'][0]['text'] ?? '';
            return $this->parseAgentResponse($content);
        }

        throw new \Exception($response->json('error.message') ?? 'Anthropic API error');
    }

    protected function sendGoogle(array $messages): ?array
    {
        $systemMsg = array_shift($messages);
        $contents = [];
        foreach ($messages as $msg) {
            $contents[] = [
                'role' => $msg['role'] === 'assistant' ? 'model' : 'user',
                'parts' => [['text' => $msg['content']]],
            ];
        }

        $baseUrl = rtrim($this->provider->getEndpoint(), '/');
        $modelName = $this->provider->model ?? 'gemini-2.0-flash';
        $url = "{$baseUrl}/{$modelName}:generateContent?" . http_build_query($this->provider->getAuthQueryParams());

        $response = Http::timeout(60)->post($url, [
            'system_instruction' => ['parts' => [['text' => $systemMsg['content']]]],
            'contents' => $contents,
            'generationConfig' => [
                'temperature' => ($this->provider->config['temperature'] ?? 0.7),
                'maxOutputTokens' => ($this->provider->config['max_tokens'] ?? 2000),
            ],
        ]);

        if ($response->successful()) {
            $data = $response->json();
            $content = $data['candidates'][0]['content']['parts'][0]['text'] ?? '';
            return $this->parseAgentResponse($content);
        }

        throw new \Exception($response->json('error.message') ?? 'Google Gemini API error');
    }

    protected function sendOpenRouter(array $messages): ?array
    {
        $response = Http::withHeaders($this->provider->getAuthHeaders())->timeout(60)->post($this->provider->getEndpoint(), [
            'model' => $this->provider->model ?? 'openai/gpt-4o-mini',
            'messages' => $messages,
            'temperature' => ($this->provider->config['temperature'] ?? 0.7),
            'max_tokens' => ($this->provider->config['max_tokens'] ?? 2000),
        ]);

        if ($response->successful()) {
            $data = $response->json();
            $content = $data['choices'][0]['message']['content'] ?? '';
            return $this->parseAgentResponse($content);
        }

        throw new \Exception($response->json('error.message') ?? 'OpenRouter API error');
    }

    protected function sendDeepSeek(array $messages): ?array
    {
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->provider->api_key,
            'Content-Type' => 'application/json',
        ])->timeout(60)->post($this->provider->getEndpoint(), [
            'model' => $this->provider->model ?? 'deepseek-chat',
            'messages' => $messages,
            'temperature' => ($this->provider->config['temperature'] ?? 0.7),
            'max_tokens' => ($this->provider->config['max_tokens'] ?? 2000),
        ]);

        if ($response->successful()) {
            $data = $response->json();
            $content = $data['choices'][0]['message']['content'] ?? '';
            return $this->parseAgentResponse($content);
        }

        throw new \Exception($response->json('error.message') ?? 'DeepSeek API error');
    }

    protected function sendGroq(array $messages): ?array
    {
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->provider->api_key,
            'Content-Type' => 'application/json',
        ])->timeout(60)->post($this->provider->getEndpoint(), [
            'model' => $this->provider->model ?? 'llama-3.3-70b-versatile',
            'messages' => $messages,
            'temperature' => ($this->provider->config['temperature'] ?? 0.7),
            'max_tokens' => ($this->provider->config['max_tokens'] ?? 2000),
        ]);

        if ($response->successful()) {
            $data = $response->json();
            $content = $data['choices'][0]['message']['content'] ?? '';
            return $this->parseAgentResponse($content);
        }

        throw new \Exception($response->json('error.message') ?? 'Groq API error');
    }

    protected function sendOllama(array $messages): ?array
    {
        $response = Http::timeout(120)->post($this->provider->getEndpoint(), [
            'model' => $this->provider->model ?? 'llama3',
            'messages' => $messages,
            'stream' => false,
        ]);

        if ($response->successful()) {
            $data = $response->json();
            $content = $data['message']['content'] ?? '';
            return $this->parseAgentResponse($content);
        }

        throw new \Exception('Ollama API error');
    }

    protected function sendAzure(array $messages): ?array
    {
        $response = Http::withHeaders([
            'api-key' => $this->provider->api_key,
            'Content-Type' => 'application/json',
        ])->timeout(60)->post($this->provider->getEndpoint(), [
            'messages' => $messages,
            'temperature' => ($this->provider->config['temperature'] ?? 0.7),
            'max_tokens' => ($this->provider->config['max_tokens'] ?? 2000),
        ]);

        if ($response->successful()) {
            $data = $response->json();
            $content = $data['choices'][0]['message']['content'] ?? '';
            return $this->parseAgentResponse($content);
        }

        throw new \Exception('Azure OpenAI API error');
    }

    protected function sendCustom(array $messages): ?array
    {
        $endpoint = $this->provider->getEndpoint();
        if (empty($endpoint) || !filter_var($endpoint, FILTER_VALIDATE_URL)) {
            throw new \Exception("Invalid or missing API URL for {$this->provider->name}. Set the API URL in provider settings.");
        }

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->provider->api_key,
            'Content-Type' => 'application/json',
        ])->timeout(60)->post($endpoint, [
            'model' => $this->provider->model ?: 'gpt-4o-mini',
            'messages' => $messages,
            'temperature' => ($this->provider->config['temperature'] ?? 0.7),
            'max_tokens' => ($this->provider->config['max_tokens'] ?? 2000),
        ]);

        if ($response->successful()) {
            $data = $response->json();
            $content = $data['choices'][0]['message']['content'] ?? '';
            return $this->parseAgentResponse($content);
        }

        throw new \Exception('Custom provider API error');
    }

    protected function parseAgentResponse(string $content): array
    {
        $actions = [];
        $chartData = null;

        if (preg_match('/```agent-actions\s*\n(.*?)\n```/s', $content, $matches)) {
            try {
                $actions = json_decode($matches[1], true) ?: [];
                $content = preg_replace('/```agent-actions\s*\n.*?\n```/s', '', $content);
            } catch (\Exception $e) {}
        }

        if (preg_match('/```chart\s*\n(.*?)\n```/s', $content, $matches)) {
            try {
                $chartData = json_decode($matches[1], true);
                $content = preg_replace('/```chart\s*\n.*?\n```/s', '', $content);
            } catch (\Exception $e) {}
        }

        return [
            'content' => trim($content),
            'actions' => $actions,
            'chart_data' => $chartData,
        ];
    }
}
