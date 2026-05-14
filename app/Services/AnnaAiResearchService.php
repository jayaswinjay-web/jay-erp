<?php

namespace App\Services;

use App\Models\AnnaAiTask;
use App\Models\AnnaAiProvider;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AnnaAiResearchService
{
    protected AnnaAiTaskManager $taskManager;
    protected ?AnnaAiProvider $provider;

    public function __construct()
    {
        $this->taskManager = app(AnnaAiTaskManager::class);
        $this->provider = AnnaAiProvider::default();
    }

    public function researchCompetitors(array $competitors = []): array
    {
        $task = $this->taskManager->create('research', 'Competitor Research', ['competitors' => $competitors], 'Researching competitor ERP features');
        $this->taskManager->start($task);

        try {
            if (empty($competitors)) {
                $competitors = $this->getDefaultCompetitors();
            }

            $results = [];
            foreach ($competitors as $name) {
                $results[$name] = $this->analyzeCompetitor($name);
            }

            $comparison = $this->generateComparison($results);

            $output = [
                'competitors' => $results,
                'comparison' => $comparison,
                'researched_at' => now()->toDateTimeString(),
            ];

            $this->taskManager->complete($task, $output);
            return $output;
        } catch (\Exception $e) {
            $this->taskManager->fail($task, $e->getMessage());
            throw $e;
        }
    }

    public function analyzeCompetitor(string $name): array
    {
        $prompt = <<<PROMPT
You are an ERP industry analyst. Analyze the competitor "{$name}" in the ERP / business management software space.

Return your analysis in the following JSON format (and ONLY valid JSON, no markdown):

{
    "name": "{$name}",
    "description": "Brief description of who they are",
    "key_features": ["feature1", "feature2", ...],
    "strengths": ["strength1", "strength2", ...],
    "weaknesses": ["weakness1", "weakness2", ...],
    "target_market": "SMB / Enterprise / Niche",
    "pricing_model": "Per user / Flat / Open source",
    "notable_differentiators": ["diff1", "diff2", ...]
}

Base your analysis on well-known information about this company. If you don't have specific data, use your general knowledge of the ERP market.
PROMPT;

        return $this->askAI($prompt, ['competitor' => $name]);
    }

    public function generateComparison(array $competitorResults): array
    {
        $competitorJson = json_encode($competitorResults, JSON_PRETTY_PRINT);

        $prompt = <<<PROMPT
You are an ERP strategy consultant. Below is research data on competitor ERP systems:

{$competitorJson}

Compare these competitors against a typical JAY ERP system and provide:

1. Key gaps where competitors have features JAY ERP lacks
2. Opportunities for JAY ERP to differentiate
3. Urgent improvements needed to stay competitive
4. Feature roadmap suggestions (prioritized)

Return ONLY valid JSON:
{
    "gaps": [{"gap": "...", "competitor": "...", "priority": "high/medium/low"}],
    "opportunities": ["opportunity1", ...],
    "urgent_improvements": [{"improvement": "...", "reason": "..."}],
    "roadmap_suggestions": [{"feature": "...", "priority": "high/medium/low", "effort": "small/medium/large"}]
}
PROMPT;

        return $this->askAI($prompt, ['comparison' => true]);
    }

    protected function getDefaultCompetitors(): array
    {
        return [
            'Odoo',
            'Zoho ERP',
            'ERPNext',
            'TallyPrime',
            'SAP Business One',
            'Odoo CRM (Sales Pipeline)',
        ];
    }

    protected function askAI(string $prompt, array $context = []): array
    {
        if (!$this->provider) {
            return ['error' => 'No AI provider configured. Set up a provider in Anna AI settings.'];
        }

        try {
            $messages = [
                ['role' => 'system', 'content' => 'You are a precise AI analyst. Always return ONLY valid JSON without markdown formatting or code blocks.'],
                ['role' => 'user', 'content' => $prompt],
            ];

            $service = app(AnnaAiAgentService::class);
            $service->setProvider($this->provider);

            $ref = new \ReflectionMethod($service, 'sendToProvider');
            $ref->setAccessible(true);
            $response = $ref->invoke($service, $messages);

            if ($response && !empty($response['content'])) {
                $content = $response['content'];
                $content = preg_replace('/^```(?:json)?\s*\n?/i', '', $content);
                $content = preg_replace('/\n?```\s*$/i', '', $content);
                $parsed = json_decode($content, true);
                if (json_last_error() === JSON_ERROR_NONE) {
                    return $parsed;
                }
                return ['raw_response' => $content, 'parse_error' => json_last_error_msg()];
            }

            return ['error' => 'No response from AI provider'];
        } catch (\Exception $e) {
            Log::error('Anna AI Research Error: ' . $e->getMessage());
            return ['error' => $e->getMessage()];
        }
    }
}
