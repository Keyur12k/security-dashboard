<?php

namespace App\Helpers;

use App\Models\Notification;
use App\Models\Incident;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class NotificationHelper
{
    public static function statusUpdate(Incident $incident, string $newStatus, User $admin): Notification
    {
        $statusLabels = [
            'open' => 'Open',
            'in_progress' => 'In Progress',
            'resolved' => 'Resolved',
            'closed' => 'Closed',
        ];

        $statusLabel = $statusLabels[$newStatus] ?? ucfirst(str_replace('_', ' ', $newStatus));
        $adminName = $admin->name;
        $incidentTitle = Str::limit($incident->title, 30);

        $notification = Notification::create([
            'user_id' => $incident->user_id,
            'sender_id' => $admin->id,
            'type' => 'status_update',
            'title' => 'Incident Status Updated',
            'message' => "Your incident '{$incidentTitle}' has been updated to {$statusLabel} by {$adminName}.",
            'data' => [
                'incident_id' => $incident->id,
                'incident_title' => $incident->title,
                'old_status' => $incident->getOriginal('status'),
                'new_status' => $newStatus,
                'admin_id' => $admin->id,
                'admin_name' => $admin->name,
            ],
            'is_read' => false,
        ]);

        return $notification;
    }

    public static function incidentAssigned(Incident $incident, User $assignee, User $assigner): Notification
    {
        $incidentTitle = Str::limit($incident->title, 30);

        $notification = Notification::create([
            'user_id' => $incident->user_id,
            'sender_id' => $assigner->id,
            'type' => 'incident_assigned',
            'title' => 'Incident Assigned',
            'message' => "Your incident '{$incidentTitle}' has been assigned to {$assignee->name} by {$assigner->name}.",
            'data' => [
                'incident_id' => $incident->id,
                'incident_title' => $incident->title,
                'assignee_id' => $assignee->id,
                'assignee_name' => $assignee->name,
                'assigner_id' => $assigner->id,
                'assigner_name' => $assigner->name,
            ],
            'is_read' => false,
        ]);

        return $notification;
    }

    public static function newIncidentReported(Incident $incident, User $reporter): Notification
    {
        $statusLabels = [
            'open' => 'Open',
            'in_progress' => 'In Progress',
            'resolved' => 'Resolved',
            'closed' => 'Closed',
        ];
        $statusLabel = $statusLabels[$incident->status] ?? 'Open';
        $incidentTitle = Str::limit($incident->title, 30);
        $priorityLabel = ucfirst($incident->priority);
        $categoryLabel = ucfirst(str_replace('_', ' ', $incident->category));

        $admins = User::role(['admin', 'super_admin'])->where('id', '!=', $reporter->id)->get();

        $notifications = [];
        foreach ($admins as $admin) {
            $notifications[] = Notification::create([
                'user_id' => $admin->id,
                'sender_id' => $reporter->id,
                'type' => 'new_incident',
                'title' => 'New Incident Reported',
                'message' => "A new {$priorityLabel} priority {$categoryLabel} incident '{$incidentTitle}' has been reported by {$reporter->name}. Status: {$statusLabel}.",
                'data' => [
                    'incident_id' => $incident->id,
                    'incident_title' => $incident->title,
                    'category' => $incident->category,
                    'priority' => $incident->priority,
                    'reporter_id' => $reporter->id,
                    'reporter_name' => $reporter->name,
                ],
                'is_read' => false,
            ]);
        }

        return $notifications;
    }

    public static function markAsRead(int $notificationId): bool
    {
        $notification = Notification::find($notificationId);
        
        if ($notification && !$notification->is_read) {
            $notification->update([
                'is_read' => true,
                'read_at' => now(),
            ]);
            return true;
        }
        
        return false;
    }

    public static function markAllAsRead(int $userId): int
    {
        return Notification::where('user_id', $userId)
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => now(),
            ]);
    }

    public static function getUnreadCount(int $userId): int
    {
        return Notification::where('user_id', $userId)
            ->where('is_read', false)
            ->count();
    }
}
