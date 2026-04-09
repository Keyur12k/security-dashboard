<?php

namespace App\Http\Controllers;

use App\Helpers\NotificationHelper;
use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = Notification::where('user_id', auth()->id())
            ->orderByDesc('created_at')
            ->paginate(20);

        return view('notifications.index', compact('notifications'));
    }

    public function markAsRead($id)
    {
        $notification = Notification::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        NotificationHelper::markAsRead($notification->id);

        if ($notification->data && isset($notification->data['incident_id'])) {
            return redirect()->route('incidents.show', $notification->data['incident_id']);
        }

        return back();
    }

    public function markAllAsRead()
    {
        NotificationHelper::markAllAsRead(auth()->id());

        return back()->with('success', 'All notifications marked as read.');
    }

    public function getUnreadCount()
    {
        $count = NotificationHelper::getUnreadCount(auth()->id());
        return response()->json(['count' => $count]);
    }
}
