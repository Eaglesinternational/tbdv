<?php

namespace App\Http\Controllers;

use App\Models\AppNotification;

class NotificationsController extends Controller
{
    public function index()
    {
        $notifications = auth()->user()->notifications()->latest()->paginate(20);
        auth()->user()->notifications()->unread()->update(['read_at' => now()]);
        return view('shared.notifications', compact('notifications'));
    }

    public function markAllRead()
    {
        auth()->user()->notifications()->unread()->update(['read_at' => now()]);
        return back()->with('success', 'All notifications marked as read.');
    }
}
