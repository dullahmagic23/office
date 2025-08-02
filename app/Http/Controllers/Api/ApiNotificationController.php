<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Notifications\DatabaseNotification;
class ApiNotificationController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        // Determine the notifiable (Employee, Client, or User)
        $notifiable = $user->userable ?? $user;
        $notifications = $notifiable->notifications()->latest()->where('read_at',null)->get()->makeHidden(['notifiable_type', 'notifiable_id']);
        return response()->json([
            'data' => $notifications
        ]);
    }

    public function markAsRead(Request $request, $notificationId)
    {
        $user = $request->user();
        $notifiable = $user->userable ?? $user;
        $notification = DatabaseNotification::where('notifiable_type', get_class($notifiable))
            ->where('notifiable_id', $notifiable->getKey())
            ->findOrFail($notificationId);
        if (is_null($notification->read_at)) {
            $notification->markAsRead();
        }
        return response()->json(['success' => true]);
    }

    public function markAllAsRead(Request $request)
    {
        $user = $request->user();
        $notifiable = $user->userable ?? $user;
        DatabaseNotification::where('notifiable_type', get_class($notifiable))
            ->where('notifiable_id', $notifiable->getKey())
            ->whereNull('read_at')
            ->update(['read_at' => now()]);
        return response()->json(['success' => true]);
    }

    public function unreadCount(Request $request)
    {
        $user = $request->user();
        $notifiable = $user->userable ?? $user;
        $count = DatabaseNotification::where('notifiable_type', get_class($notifiable))
            ->where('notifiable_id', $notifiable->getKey())
            ->whereNull('read_at')
            ->count();
        return response()->json(['unread_count' => $count]);
    }
}
