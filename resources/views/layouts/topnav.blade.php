<nav class="topnav">
    <div class="topnav-left">
        <h1 class="page-title">@yield("page_title", "Dashboard")</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route("dashboard") }}">Home</a></li>
                <li class="breadcrumb-item active">@yield("breadcrumb", "Dashboard")</li>
            </ol>
        </nav>
    </div>
    <div class="topnav-right">
        @if(!auth()->user()->is_admin && !auth()->user()->is_super_admin)
            <a href="{{ route('notifications.index') }}" class="notification-bell" title="Notifications">
                <i class="bi bi-bell"></i>
                @php
                    $unreadCount = \App\Models\Notification::where('user_id', auth()->id())->where('is_read', false)->count();
                @endphp
                @if($unreadCount > 0)
                    <span class="notification-badge">{{ $unreadCount > 9 ? '9+' : $unreadCount }}</span>
                @endif
            </a>
        @endif
        <div class="topnav-time">
            <i class="bi bi-clock"></i>
            <span id="current-time"></span>
        </div>
    </div>
</nav>

<style>
.topnav {
    background: linear-gradient(180deg, #1a1a2e 0%, rgba(26, 26, 46, 0.95) 100%);
    backdrop-filter: blur(10px);
    padding: 16px 32px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.05);
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-shrink: 0;
    margin-bottom: 20px;
}

.topnav-left {
    display: flex;
    flex-direction: column;
    gap: 4px;
}

.page-title {
    font-size: 24px;
    font-weight: 700;
    color: #ffffff;
    margin: 0;
}

.breadcrumb {
    margin: 0;
    padding: 0;
    background: none;
    font-size: 13px;
}

.breadcrumb-item a {
    color: rgba(255, 255, 255, 0.5);
    text-decoration: none;
    transition: color 0.3s ease;
}

.breadcrumb-item a:hover {
    color: #00d9ff;
}

.breadcrumb-item.active {
    color: rgba(255, 255, 255, 0.7);
}

.breadcrumb-item + .breadcrumb-item::before {
    color: rgba(255, 255, 255, 0.3);
}

.topnav-right {
    display: flex;
    align-items: center;
    gap: 20px;
}

.notification-bell {
    position: relative;
    width: 40px;
    height: 40px;
    border-radius: 10px;
    background: rgba(255, 255, 255, 0.05);
    display: flex;
    align-items: center;
    justify-content: center;
    color: rgba(255, 255, 255, 0.7);
    font-size: 18px;
    transition: all 0.3s ease;
    text-decoration: none;
}

.notification-bell:hover {
    background: rgba(0, 217, 255, 0.1);
    color: #00d9ff;
}

.notification-badge {
    position: absolute;
    top: -6px;
    right: -6px;
    min-width: 18px;
    height: 18px;
    background: #ff4757;
    color: #ffffff;
    font-size: 10px;
    font-weight: 600;
    border-radius: 9px;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 0 5px;
}

.topnav-time {
    display: flex;
    align-items: center;
    gap: 8px;
    color: rgba(255, 255, 255, 0.5);
    font-size: 14px;
}

.topnav-time i {
    color: #00d9ff;
}
</style>

<script>
function updateTime() {
    const now = new Date();
    const options = { weekday: "short", month: "short", day: "numeric", hour: "2-digit", minute: "2-digit" };
    document.getElementById("current-time").textContent = now.toLocaleDateString("en-US", options);
}
updateTime();
setInterval(updateTime, 1000);
</script>
