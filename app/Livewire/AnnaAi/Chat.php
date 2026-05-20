<?php

namespace App\Livewire\AnnaAi;

use App\Models\Company;
use App\Services\AnnaAiService;
use Livewire\Component;

class Chat extends Component
{
    public $message = '';
    public $conversations = [];
    public $activeConversation = [];
    public $messages = [];
    public $isLoading = false;
    public $showSidebar = true;
    public $showChat = false;
    public $stats = [];
    public $skills = [];
    public $currentChart = null;
    public $pendingAction = null;

    protected $annaAi;

    public function mount()
    {
        $this->annaAi = app(AnnaAiService::class);
        $this->loadConversations();
        $this->stats = $this->annaAi->getStats($this->getCurrentCompany());
        $this->skills = $this->annaAi->getAvailableSkills();
    }

    public function loadConversations()
    {
        $this->conversations = $this->annaAi->getConversations(auth()->user(), $this->getCurrentCompany());
    }

    public function newConversation()
    {
        $this->activeConversation = null;
        $this->messages = [];
        $this->currentChart = null;
        $this->pendingAction = null;
        $this->showChat = true;
    }

    public function selectConversation($conversationId)
    {
        $history = $this->annaAi->getConversationHistory($conversationId);
        $this->activeConversation = $history['conversation'] ?? null;
        $this->messages = $history['messages'] ?? [];
        $this->showChat = true;

        $lastWithChart = collect($this->messages)->lastWhere('chart_data');
        $this->currentChart = $lastWithChart ? $lastWithChart['chart_data'] : null;
    }

    public function sendMessage()
    {
        if (!trim($this->message)) {
            return;
        }

        $this->isLoading = true;
        $userMessage = trim($this->message);
        $this->message = '';
        $this->currentChart = null;
        $this->pendingAction = null;

        try {
            $company = $this->getCurrentCompany();

            if (!$this->activeConversation) {
                $conversation = $this->annaAi->createConversation(
                    auth()->user(),
                    $company,
                    \Illuminate\Support\Str::limit($userMessage, 50)
                );
                $this->activeConversation = [
                    'id' => $conversation->id,
                    'title' => $conversation->title,
                ];
            }

            $conversation = \App\Models\AnnaAiConversation::find($this->activeConversation['id']);

            if ($conversation) {
                $response = $this->annaAi->sendMessage($conversation, $userMessage);

                $this->messages[] = [
                    'role' => 'user',
                    'content' => $userMessage,
                    'created_at' => now()->toDateTimeString(),
                ];

                $this->messages[] = [
                    'role' => 'assistant',
                    'content' => $response['assistant_message']->content,
                    'chart_data' => $response['chart_data'],
                    'action_executed' => $response['action_executed'],
                    'action_result' => $response['action_result'],
                    'created_at' => now()->toDateTimeString(),
                ];

                if ($response['chart_data']) {
                    $this->currentChart = $response['chart_data'];
                }

                if ($response['action_result'] && isset($response['action_result']['url'])) {
                    $this->pendingAction = $response['action_result'];
                }

                $this->loadConversations();
                $this->stats = $this->annaAi->getStats($company);
            }
        } catch (\Exception $e) {
            $this->messages[] = [
                'role' => 'assistant',
                'content' => "I'm sorry, I encountered an error: " . $e->getMessage(),
                'created_at' => now()->toDateTimeString(),
            ];
        }

        $this->isLoading = false;
        $this->dispatch('anna-sent');
    }

    public function deleteConversation($conversationId)
    {
        $this->annaAi->deleteConversation($conversationId);
        $this->loadConversations();

        if ($this->activeConversation && $this->activeConversation['id'] === $conversationId) {
            $this->activeConversation = null;
            $this->messages = [];
            $this->currentChart = null;
        }
    }

    public function toggleSidebar()
    {
        $this->showSidebar = !$this->showSidebar;
    }

    public function clearChat()
    {
        if ($this->activeConversation) {
            $conversation = \App\Models\AnnaAiConversation::find($this->activeConversation['id']);
            if ($conversation) {
                $conversation->messages()->delete();
            }
        }
        $this->messages = [];
        $this->currentChart = null;
        $this->pendingAction = null;
    }

    public function render()
    {
        return view('livewire.anna-ai.chat');
    }

    protected function getCurrentCompany(): Company
    {
        $companyId = session('active_company_id');
        if ($companyId) {
            return Company::find($companyId);
        }
        return auth()->user()->companies->first();
    }
}
