<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <div class="sidebar-logo">
            <i class="bi bi-shield-check"></i>
        </div>
        <div class="sidebar-brand">
            <span class="brand-text">CyberTrack</span>
            <small class="text-muted">RBAC</small>
        </div>
    </div>
    
    <nav class="sidebar-nav">
        <div class="nav-section">
            <a href="{{ route("dashboard") }}" class="nav-item {{ request()->routeIs("dashboard") ? "active" : "" }}">
                <i class="bi bi-speedometer2"></i>
                <span>Dashboard</span>
            </a>
            @role("user")
            <a href="{{ route("incidents.index") }}" class="nav-item {{ request()->routeIs("incidents.*") ? "active" : "" }}">
                <i class="bi bi-shield-exclamation"></i>
                <span>My Incidents</span>
            </a>
            @endrole
        </div>
        
        @role("admin|super_admin")
        <div class="nav-section">
            <span class="nav-section-title">Management</span>
            <a href="{{ route("admin.incidents.index") }}" class="nav-item {{ request()->routeIs("admin.incidents.*") ? "active" : "" }}">
                <i class="bi bi-list-check"></i>
                <span>Manage Incidents</span>
                <span class="badge bg-danger ms-auto">Admin</span>
            </a>
            <a href="{{ route("admin.audit-logs.index") }}" class="nav-item {{ request()->routeIs("admin.audit-logs.*") ? "active" : "" }}">
                <i class="bi bi-clock-history"></i>
                <span>Audit Logs</span>
            </a>
        </div>
        @endrole
        
        @role("super_admin")
        <div class="nav-section">
            <span class="nav-section-title">System</span>
            <a href="{{ route("admin.users.index") }}" class="nav-item {{ request()->routeIs("admin.users.*") ? "active" : "" }}">
                <i class="bi bi-people"></i>
                <span>User Management</span>
            </a>
        </div>
        @endrole
    </nav>
    
    <div class="sidebar-footer">
        <div class="user-info">
            <div class="user-avatar">{{ substr(auth()->user()->name, 0, 1) }}</div>
            <div class="user-details">
                <span class="user-name">{{ auth()->user()->name }}</span>
                <span class="user-role">{{ auth()->user()->getRoleNames()->first() }}</span>
            </div>
        </div>
        <form method="POST" action="{{ route("logout") }}" id="logout-form">
            @csrf
        </form>
        <a href="#" class="nav-item logout-btn" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            <i class="bi bi-box-arrow-right"></i>
            <span>Logout</span>
        </a>
    </div>
</aside>

<style>
.sidebar {
    position: fixed;
    left: 0;
    top: 0;
    width: 290px;
    height: 100%;
    background: linear-gradient(180deg, #1a1a2e 0%, #16213e 100%);
    border-right: 1px solid rgba(255, 255, 255, 0.05);
    display: flex;
    flex-direction: column;
    overflow-y: auto;
}

.sidebar-header {
    padding: 24px;
    display: flex;
    align-items: center;
    gap: 16px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.05);
    height: 80px;
}

.sidebar.collapsed {
    width: 80px;
}

.sidebar.collapsed .sidebar-brand,
.sidebar.collapsed .brand-text,
.sidebar.collapsed small,
.sidebar.collapsed .nav-section-title,
.sidebar.collapsed .user-details,
.sidebar.collapsed .nav-item span,
.sidebar.collapsed .badge {
    display: none;
}

.sidebar.collapsed .sidebar-header {
    justify-content: center;
    padding: 24px 8px;
}

.sidebar.collapsed .sidebar-logo {
    margin: 0 auto;
}

.sidebar.collapsed .sidebar-toggle {
    position: relative;
    right: auto;
    top: auto;
    transform: none;
    margin-left: 8px;
}

.sidebar.collapsed .nav-item {
    justify-content: center;
    padding: 14px;
}

.sidebar.collapsed .user-info {
    justify-content: center;
}

.sidebar.collapsed .logout-btn span {
    display: none;
}

.sidebar.collapsed .logout-btn {
    justify-content: center;
}

.sidebar-header {
    padding: 24px 16px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.05);
    position: relative;
}

.sidebar-header-left {
    display: flex;
    align-items: center;
    gap: 16px;
    flex: 1;
    min-width: 0;
}

.sidebar.collapsed .sidebar-header {
    padding: 24px 8px;
    justify-content: center;
}

.sidebar.collapsed .sidebar-header-left {
    justify-content: center;
}

.sidebar.collapsed .sidebar-logo {
    margin: 0;
}

.sidebar.collapsed .sidebar-toggle {
    position: relative;
    right: auto;
    top: auto;
    transform: none;
    flex-shrink: 0;
}

.sidebar-toggle {
    width: 28px;
    height: 28px;
    border-radius: 8px;
    border: none;
    background: #00d9ff;
    color: #0f0f23;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
    flex-shrink: 0;
}

.sidebar-toggle:hover {
    background: #00ff88;
}

.sidebar.collapsed .sidebar-toggle i {
    transform: rotate(180deg);
}

.sidebar-logo {
    width: 48px;
    height: 48px;
    background: linear-gradient(135deg, #00d9ff 0%, #00ff88 100%);
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    color: #0f0f23;
}

.sidebar-brand {
    display: flex;
    flex-direction: column;
}

.brand-text {
    font-size: 20px;
    font-weight: 700;
    background: linear-gradient(135deg, #00d9ff 0%, #00ff88 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.sidebar-nav {
    flex: 1;
    padding: 20px 16px;
    overflow-y: auto;
}

.nav-section {
    margin-bottom: 24px;
}

.nav-section-title {
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 1.2px;
    color: rgba(255, 255, 255, 0.4);
    padding: 0 16px;
    margin-bottom: 12px;
    display: block;
}

.nav-item {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 14px 16px;
    color: rgba(255, 255, 255, 0.7);
    text-decoration: none;
    border-radius: 12px;
    margin-bottom: 4px;
    transition: all 0.3s ease;
    font-size: 14px;
    font-weight: 500;
}

.nav-item i {
    font-size: 20px;
    width: 24px;
    text-align: center;
}

.nav-item:hover {
    background: rgba(0, 217, 255, 0.1);
    color: #00d9ff;
}

.nav-item.active {
    background: linear-gradient(90deg, rgba(0, 217, 255, 0.2) 0%, rgba(0, 255, 136, 0.1) 100%);
    color: #00d9ff;
    border-left: 3px solid #00d9ff;
}

.nav-item .badge {
    font-size: 10px;
    padding: 4px 8px;
    border-radius: 6px;
}

.sidebar-footer {
    padding: 20px 16px;
    border-top: 1px solid rgba(255, 255, 255, 0.05);
}

.user-info {
    display: flex;
    align-items: center;
    gap: 14px;
    margin-bottom: 16px;
}

.user-avatar {
    width: 40px;
    height: 40px;
    background: linear-gradient(135deg, #00d9ff 0%, #00ff88 100%);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    font-weight: 700;
    color: #0f0f23;
}

.user-details {
    display: flex;
    flex-direction: column;
}

.user-name {
    font-size: 14px;
    font-weight: 600;
    color: #ffffff;
}

.user-role {
    font-size: 12px;
    color: rgba(255, 255, 255, 0.5);
}

.logout-btn {
    width: 100%;
    justify-content: flex-start;
    color: #ff4757;
}

.logout-btn:hover {
    background: rgba(255, 71, 87, 0.1);
    color: #ff4757;
}

.alert-success-modern, .alert-danger-modern {
    background: rgba(0, 217, 255, 0.1);
    border: 1px solid rgba(0, 217, 255, 0.3);
    border-radius: 12px;
    color: #ffffff;
    padding: 16px 20px;
}

.alert-danger-modern {
    background: rgba(255, 71, 87, 0.1);
    border-color: rgba(255, 71, 87, 0.3);
}
</style>
