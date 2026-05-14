<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ScopesCompany;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    use ScopesCompany;

    public function index()
    {
        $company = $this->currentCompany();
        $notifications = auth()->user()->notifications()->paginate(20);
        return view('settings.notifications', compact('notifications'));
    }

    public function markAsRead($id)
    {
        $notification = auth()->user()->notifications()->where('id', $id)->first();
        if ($notification) {
            $notification->markAsRead();
        }
        return redirect()->back()->with('success', 'Notification marked as read');
    }

    public function markAllRead()
    {
        auth()->user()->unreadNotifications->markAsRead();
        return redirect()->back()->with('success', 'All notifications marked as read');
    }

    public function unreadCount()
    {
        return response()->json(['count' => auth()->user()->unreadNotifications->count()]);
    }
}
