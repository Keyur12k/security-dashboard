@extends("layouts.app")

@section("page_title", "Notifications")

@section("content")
<div class="page-header">
    <div>
        <h2>Notifications</h2>
        <p class="text-muted">View your incident updates and alerts</p>
    </div>
    @if($notifications->where('is_read', false)->count() > 0)
        <form method="POST" action="{{ route('notifications.mark-all-read') }}">
            @csrf
            <button type="submit" class="btn-mark-all">
                <i class="bi bi-check-all"></i> Mark All as Read
            </button>
        </form>
    @endif
</div>

<div class="notifications-list">
    @forelse($notifications as $notification)
        <div class="notification-item {{ $notification->is_read ? 'read' : 'unread' }}">
            <div class="notification-icon">
                @if($notification->type === 'status_update')
                    <i class="bi bi-arrow-repeat"></i>
                @elseif($notification->type === 'incident_assigned')
                    <i class="bi bi-person-plus"></i>
                @elseif($notification->type === 'new_incident')
                    <i class="bi bi-shield-plus"></i>
                @else
                    <i class="bi bi-bell"></i>
                @endif
            </div>
            <div class="notification-content">
                <h4>{{ $notification->title }}</h4>
                <p>{{ $notification->message }}</p>
                <span class="notification-time">
                    <i class="bi bi-clock"></i> {{ $notification->created_at->diffForHumans() }}
                </span>
            </div>
            <div class="notification-action">
                @if(!$notification->is_read)
                    <a href="{{ route('notifications.read', $notification->id) }}" class="btn-view">
                        <i class="bi bi-eye"></i>
                    </a>
                @endif
            </div>
        </div>
    @empty
        <div class="empty-state">
            <i class="bi bi-bell-slash"></i>
            <p>No notifications</p>
        </div>
    @endforelse
</div>

<div class="pagination-wrapper">
    {{ $notifications->links() }}
</div>

@push("styles")
<style>
.page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
.page-header h2 { font-size: 28px; font-weight: 700; margin-bottom: 8px; }
.page-header p { font-size: 14px; color: rgba(255,255,255,0.5); margin: 0; }
.btn-mark-all { background: rgba(0, 217, 255, 0.1); border: 1px solid rgba(0, 217, 255, 0.3); border-radius: 10px; padding: 10px 20px; font-size: 14px; color: #00d9ff; display: flex; align-items: center; gap: 8px; transition: all 0.3s ease; }
.btn-mark-all:hover { background: rgba(0, 217, 255, 0.2); color: #00d9ff; }
.notifications-list { display: flex; flex-direction: column; gap: 16px; }
.notification-item { background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.05); border-radius: 16px; padding: 20px; display: flex; align-items: flex-start; gap: 16px; transition: all 0.3s ease; }
.notification-item:hover { background: rgba(255,255,255,0.05); }
.notification-item.unread { border-left: 3px solid #00d9ff; background: rgba(0, 217, 255, 0.05); }
.notification-item.read { opacity: 0.7; }
.notification-icon { width: 48px; height: 48px; border-radius: 12px; background: rgba(0, 217, 255, 0.15); color: #00d9ff; display: flex; align-items: center; justify-content: center; font-size: 20px; flex-shrink: 0; }
.notification-content { flex: 1; }
.notification-content h4 { font-size: 15px; font-weight: 600; margin-bottom: 6px; color: #ffffff; }
.notification-content p { font-size: 14px; color: rgba(255,255,255,0.7); margin-bottom: 8px; line-height: 1.5; }
.notification-time { font-size: 12px; color: rgba(255,255,255,0.4); display: flex; align-items: center; gap: 4px; }
.notification-time i { font-size: 12px; }
.notification-action { flex-shrink: 0; }
.btn-view { width: 36px; height: 36px; border-radius: 10px; background: rgba(0, 217, 255, 0.1); color: #00d9ff; display: flex; align-items: center; justify-content: center; transition: all 0.3s ease; }
.btn-view:hover { background: #00d9ff; color: #0f0f23; }
.empty-state { text-align: center; padding: 60px 20px; }
.empty-state i { font-size: 64px; color: rgba(255,255,255,0.15); margin-bottom: 20px; }
.empty-state p { color: rgba(255,255,255,0.4); font-size: 16px; }
.pagination-wrapper { margin-top: 24px; display: flex; justify-content: center; }
</style>
@endpush
@endsection
