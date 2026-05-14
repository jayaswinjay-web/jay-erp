<?php

namespace App\Livewire\Shared;

use Livewire\Component;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;

class Notifications extends Component
{
    public $notifications = [];
    public $unreadCount = 0;

    public function mount()
    {
        $this->loadNotifications();
    }

    public function loadNotifications()
    {
        $user = Auth::user();
        if ($user) {
            $this->notifications = Notification::where('user_id', $user->id)
                ->orderBy('created_at', 'desc')
                ->limit(20)
                ->get()
                ->map(function ($notification) {
                    return [
                        'id' => $notification->id,
                        'title' => $notification->title,
                        'message' => $notification->message,
                        'type' => $notification->type,
                        'time' => $notification->created_at->diffForHumans(),
                        'read' => $notification->is_read,
                        'data' => $notification->data,
                    ];
                })
                ->toArray();
            
            $this->unreadCount = Notification::where('user_id', $user->id)
                ->where('is_read', false)
                ->count();
        }
    }

    public function markAsRead($id)
    {
        $notification = Notification::find($id);
        if ($notification && $notification->user_id === Auth::id()) {
            $notification->update(['is_read' => true, 'read_at' => now()]);
            $this->loadNotifications();
        }
    }

    public function getListeners()
    {
        return ['echo-notification-received' => 'loadNotifications'];
    }

    public function refresh()
    {
        $this->loadNotifications();
    }

    public function render()
    {
        return view('livewire.shared.notifications');
    }
}
