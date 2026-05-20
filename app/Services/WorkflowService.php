<?php

namespace App\Services;

use App\Models\Workflow;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class WorkflowService
{
    public function processTrigger(string $companyId, string $module, string $eventType, array $recordData)
    {
        $workflows = Workflow::where('company_id', $companyId)
            ->where('module', $module)
            ->where('event_type', $eventType)
            ->where('is_active', true)
            ->get();
        $results = [];
        foreach ($workflows as $workflow) {
            $context = array_merge($recordData, ['workflow' => $workflow]);
            if ($this->evaluateCondition($workflow->condition, $context)) {
                $results[] = $this->executeAction($workflow->id, $context);
            }
        }
        return $results;
    }

    public function executeAction(string $workflowId, array $context)
    {
        return DB::transaction(function () use ($workflowId, $context) {
            $workflow = Workflow::findOrFail($workflowId);
            $actions = DB::table('workflow_actions')
                ->where('workflow_id', $workflowId)
                ->orderBy('sequence')
                ->get();
            $results = [];
            foreach ($actions as $action) {
                $result = $this->executeSingleAction($action, $context);
                $results[] = $result;
                DB::table('workflow_logs')->insert([
                    'workflow_id' => $workflowId,
                    'action_type' => $action->type,
                    'status' => $result['success'] ? 'success' : 'failed',
                    'message' => $result['message'] ?? null,
                    'executed_at' => now(),
                ]);
            }
            return $results;
        });
    }

    private function executeSingleAction($action, array $context)
    {
        switch ($action->type) {
            case 'send_email':
                return $this->sendEmailAction($action, $context);
            case 'create_task':
                return $this->createTaskAction($action, $context);
            case 'send_notification':
                return $this->sendNotificationAction($action, $context);
            case 'update_field':
                return $this->updateFieldAction($action, $context);
            default:
                return ['success' => false, 'message' => 'Unknown action type'];
        }
    }

    private function sendEmailAction($action, $context)
    {
        try {
            $recipient = $this->resolveRecipient($action->config['recipient'] ?? '', $context);
            if (!$recipient) {
                return ['success' => false, 'message' => 'No recipient found'];
            }
            $template = $action->config['template'] ?? 'emails.default';
            $subject = $this->parseTemplate($action->config['subject'] ?? 'Notification', $context);
            Mail::send($template, ['context' => $context], function ($mail) use ($recipient, $subject) {
                $mail->to($recipient)->subject($subject);
            });
            return ['success' => true, 'message' => 'Email sent'];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    private function createTaskAction($action, $context)
    {
        try {
            $assignee = $this->resolveRecipient($action->config['assignee'] ?? '', $context);
            DB::table('tasks')->insert([
                'company_id' => $context['company_id'] ?? null,
                'title' => $this->parseTemplate($action->config['title'] ?? 'New Task', $context),
                'description' => $this->parseTemplate($action->config['description'] ?? '', $context),
                'assigned_to' => $assignee,
                'status' => 'pending',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            return ['success' => true, 'message' => 'Task created'];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    private function sendNotificationAction($action, $context)
    {
        try {
            $notificationService = app(NotificationService::class);
            $userId = $this->resolveRecipient($action->config['user'] ?? '', $context);
            if ($userId) {
                $notificationService->createNotification(
                    $userId,
                    $action->config['type'] ?? 'workflow',
                    $this->parseTemplate($action->config['title'] ?? 'Notification', $context),
                    $this->parseTemplate($action->config['message'] ?? '', $context),
                    $context
                );
                return ['success' => true, 'message' => 'Notification sent'];
            }
            return ['success' => false, 'message' => 'No user found'];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    private function updateFieldAction($action, $context)
    {
        try {
            $model = $context['model'] ?? null;
            $recordId = $context['record_id'] ?? null;
            if (!$model || !$recordId) {
                return ['success' => false, 'message' => 'Missing model or record_id'];
            }
            $field = $action->config['field'] ?? '';
            $value = $this->parseTemplate($action->config['value'] ?? '', $context);
            DB::table($model)->where('id', $recordId)->update([
                $field => $value,
                'updated_at' => now(),
            ]);
            return ['success' => true, 'message' => "Field {$field} updated"];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    public function evaluateCondition(string $condition, array $data)
    {
        if (empty($condition)) {
            return true;
        }
        $evaluated = $this->parseTemplate($condition, $data);
        $result = false;
        try {
            $result = eval('return ' . $evaluated . ';');
        } catch (\Exception $e) {
            $result = false;
        }
        return (bool) $result;
    }

    private function parseTemplate(string $template, array $data)
    {
        return preg_replace_callback('/\{\{(\w+)\}\}/', function ($matches) use ($data) {
            return $data[$matches[1]] ?? $matches[0];
        }, $template);
    }

    private function resolveRecipient(string $type, array $context)
    {
        switch ($type) {
            case 'creator':
                return $context['created_by'] ?? null;
            case 'assignee':
                return $context['assigned_to'] ?? null;
            case 'manager':
                $userId = $context['created_by'] ?? null;
                if ($userId) {
                    $user = User::find($userId);
                    return $user ? $user->manager_id : null;
                }
                return null;
            default:
                return $type;
        }
    }
}
