<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\User;
use App\Models\Invoice;
use App\Models\Product;
use App\Models\Company;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class NotificationService
{
    public function createNotification(string $userId, string $type, string $title, string $message, array $data = [])
    {
        return Notification::create([
            'user_id' => $userId,
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'data' => json_encode($data),
            'is_read' => false,
        ]);
    }

    public function notifyRole(string $companyId, string $role, string $type, string $title, string $message, array $data = [])
    {
        $users = User::whereHas('companyRoles', function ($q) use ($companyId, $role) {
            $q->where('company_id', $companyId)->where('role', $role);
        })->get();
        $notifications = [];
        foreach ($users as $user) {
            $notifications[] = $this->createNotification($user->id, $type, $title, $message, $data);
        }
        return $notifications;
    }

    public function markAsRead(string $notificationId)
    {
        $notification = Notification::findOrFail($notificationId);
        $notification->update(['is_read' => true, 'read_at' => now()]);
        return $notification;
    }

    public function markAllRead(string $userId)
    {
        return Notification::where('user_id', $userId)->where('is_read', false)->update([
            'is_read' => true,
            'read_at' => now(),
        ]);
    }

    public function sendEmailNotification(string $userId, string $template, array $mergeFields = [])
    {
        $user = User::findOrFail($userId);
        Mail::send($template, array_merge(['user' => $user], $mergeFields), function ($mail) use ($user, $mergeFields) {
            $mail->to($user->email)->subject($mergeFields['subject'] ?? 'Notification');
        });
        return true;
    }

    public function checkOverdueInvoices(string $companyId)
    {
        $overdueInvoices = Invoice::where('company_id', $companyId)
            ->where('due_date', '<', now()->toDateString())
            ->whereNotIn('status', ['paid', 'void', 'refunded'])
            ->get();
        foreach ($overdueInvoices as $invoice) {
            $this->notifyRole($companyId, 'accountant', 'invoice_overdue', 'Overdue Invoice', "Invoice {$invoice->invoice_number} is overdue", [
                'invoice_id' => $invoice->id,
                'customer_id' => $invoice->customer_id,
            ]);
        }
        return count($overdueInvoices);
    }

    public function checkLowStock(string $companyId)
    {
        $products = Product::where('company_id', $companyId)->where('reorder_level', '>', 0)->get();
        $alerts = [];
        foreach ($products as $product) {
            $stock = DB::table('stock')->where('product_id', $product->id)->sum('quantity');
            if ($stock < $product->reorder_level) {
                $alerts[] = $product;
                $this->notifyRole($companyId, 'inventory_manager', 'low_stock', 'Low Stock Alert', "Product {$product->name} is below reorder level", [
                    'product_id' => $product->id,
                    'current_stock' => $stock,
                    'reorder_level' => $product->reorder_level,
                ]);
            }
        }
        return $alerts;
    }

    public function checkPendingApprovals(string $companyId)
    {
        $pendingExpenses = DB::table('expenses')->where('company_id', $companyId)->where('status', 'pending')->count();
        $pendingBills = DB::table('bills')->where('company_id', $companyId)->where('status', 'pending_approval')->count();
        $pendingLeaves = DB::table('leave_applications')->where('company_id', $companyId)->where('status', 'pending')->count();
        $totalPending = $pendingExpenses + $pendingBills + $pendingLeaves;
        if ($totalPending > 0) {
            $this->notifyRole($companyId, 'approver', 'pending_approval', 'Pending Approvals', "You have {$totalPending} pending approvals", [
                'count' => $totalPending,
            ]);
        }
        return $totalPending;
    }
}
