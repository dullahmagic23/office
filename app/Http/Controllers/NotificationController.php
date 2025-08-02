<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Notification;
use Inertia\Inertia;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        // dd($user->userable);

        // Use the userable polymorphic relationship to resolve the notifiable model (User, Employee, or Client)
        $notifiable = $user->userable ?? $user;

        $notifications = $notifiable->notifications()->latest()->paginate(20);

        return Inertia::render('Notifications/Index', [
            'notifications' => $notifications
        ]);
    }

    public function show(Request $request, Notification $notification)
    {
        $user = $request->user();
        $notifiable = $user->userable ?? $user;
        // Only allow access if the notification belongs to the current notifiable
        if (!($notification->notifiable_type === get_class($notifiable) && $notification->notifiable_id == $notifiable->id)) {
            abort(403);
        }
        if (is_null($notification->read_at)) {
            $notification->update(['read_at' => now()]);
        }
        return Inertia::render('Notifications/Show', [
            'notification' => $notification
        ]);
    }

    public function markAsRead(Request $request, Notification $notification)
    {
        $user = $request->user();
        $notifiable = $user->userable ?? $user;
        // Only allow access if the notification belongs to the current notifiable
        if (!($notification->notifiable_type === get_class($notifiable) && $notification->notifiable_id == $notifiable->id)) {
            abort(403);
        }
        $notification->update(['read_at' => now()]);
        return response()->json(['success' => true]);
    }
}
