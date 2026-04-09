@extends("layouts.app")

@section("page_title", "Audit Logs")
@section("breadcrumb", "System Logs")

@section("content")
<div class="dashboard-header">
    <div class="header-content">
        <h2>Audit Logs</h2>
        <p class="text-muted">Track all system activities and changes</p>
    </div>
    <div class="header-actions">
        <form method="GET" class="filter-form d-flex gap-2">
            <select name="action" class="form-select-modern" onchange="this.form.submit()">
                <option value="">All Actions</option>
                <option value="login" {{ request("action") == "login" ? "selected" : "" }}>Login</option>
                <option value="logout" {{ request("action") == "logout" ? "selected" : "" }}>Logout</option>
                <option value="login_failed" {{ request("action") == "login_failed" ? "selected" : "" }}>Login Failed</option>
                <option value="created" {{ request("action") == "created" ? "selected" : "" }}>Created</option>
                <option value="updated" {{ request("action") == "updated" ? "selected" : "" }}>Updated</option>
                <option value="status_changed" {{ request("action") == "status_changed" ? "selected" : "" }}>Status Changed</option>
                <option value="bulk_updated" {{ request("action") == "bulk_updated" ? "selected" : "" }}>Bulk Updated</option>
                <option value="bulk_assigned" {{ request("action") == "bulk_assigned" ? "selected" : "" }}>Bulk Assigned</option>
            </select>
            <select name="user_id" class="form-select-modern" onchange="this.form.submit()">
                <option value="">All Users</option>
                @foreach($users as $user)
                    <option value="{{ $user->id }}" {{ request("user_id") == $user->id ? "selected" : "" }}>{{ $user->name }}</option>
                @endforeach
            </select>
            <input type="date" name="date_from" class="form-select-modern" value="{{ request("date_from") }}" onchange="this.form.submit()" placeholder="From">
            <input type="date" name="date_to" class="form-select-modern" value="{{ request("date_to") }}" onchange="this.form.submit()" placeholder="To">
        </form>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card-modern">
            <div class="card-body-modern">
                <div class="table-responsive">
                    <table class="table-modern">
                        <thead>
                            <tr>
                                <th style="width: 60px;">ID</th>
                                <th style="width: 150px;">User</th>
                                <th style="width: 140px;">Action</th>
                                <th style="width: 120px;">Model</th>
                                <th>Description</th>
                                <th style="width: 130px;">IP Address</th>
                                <th style="width: 160px;">Date & Time</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($logs as $log)
                                <tr>
                                    <td class="id-cell">#{{ str_pad($log->id, 4, "0", STR_PAD_LEFT) }}</td>
                                    <td>
                                        <div class="user-cell">
                                            <span class="user-avatar-sm">{{ substr($log->user->name ?? "S", 0, 1) }}</span>
                                            <span class="user-name-cell">{{ $log->user->name ?? "System" }}</span>
                                        </div>
                                    </td>
                                    <td>
                                        @if($log->action == "login")
                                            <span class="badge-action badge-login"><i class="bi bi-box-arrow-in-right"></i> Login</span>
                                        @elseif($log->action == "logout")
                                            <span class="badge-action badge-logout"><i class="bi bi-box-arrow-left"></i> Logout</span>
                                        @elseif($log->action == "login_failed")
                                            <span class="badge-action badge-login-failed"><i class="bi bi-exclamation-triangle"></i> Login Failed</span>
                                        @elseif($log->action == "created")
                                            <span class="badge-action badge-created"><i class="bi bi-plus-circle"></i> Created</span>
                                        @elseif($log->action == "updated")
                                            <span class="badge-action badge-updated"><i class="bi bi-pencil"></i> Updated</span>
                                        @elseif($log->action == "status_changed")
                                            <span class="badge-action badge-status"><i class="bi bi-arrow-repeat"></i> Status Changed</span>
                                        @elseif($log->action == "bulk_updated")
                                            <span class="badge-action badge-bulk"><i class="bi bi-collection"></i> Bulk Updated</span>
                                        @elseif($log->action == "bulk_assigned")
                                            <span class="badge-action badge-bulk"><i class="bi bi-person-check"></i> Bulk Assigned</span>
                                        @elseif($log->action == "deleted")
                                            <span class="badge-action badge-deleted"><i class="bi bi-trash"></i> Deleted</span>
                                        @else
                                            <span class="badge-action badge-default">{{ ucfirst($log->action) }}</span>
                                        @endif
                                    </td>
                                    <td><span class="model-type">{{ class_basename($log->auditable_type) ?? "N/A" }}</span></td>
                                    <td class="description-cell">
                                        @if($log->old_values || $log->new_values)
                                            <button class="btn btn-sm btn-outline-info" data-bs-toggle="modal" data-bs-target="#logModal{{ $log->id }}">
                                                <i class="bi bi-eye"></i> View Changes
                                            </button>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td><span class="ip-address"><i class="bi bi-globe me-1"></i>{{ $log->ip_address ?? 'N/A' }}</span></td>
                                    <td><span class="date-cell"><i class="bi bi-clock me-1"></i>{{ $log->created_at->format("M d, Y") }}<br><small class="time-text">{{ $log->created_at->format("H:i:s") }}</small></span></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <div class="empty-state">
                                            <i class="bi bi-clipboard"></i>
                                            <p>No audit logs found</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($logs->hasPages())
                    <div class="card-footer-modern">
                        {{ $logs->withQueryString()->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@foreach($logs as $log)
@if($log->old_values || $log->new_values)
<div class="modal fade" id="logModal{{ $log->id }}" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-clipboard-data me-2"></i>Changes - {{ class_basename($log->auditable_type) ?? "N/A" }}</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    @if($log->old_values)
                    <div class="col-md-6">
                        <div class="changes-section">
                            <h6 class="changes-title"><i class="bi bi-arrow-left-circle me-2"></i>Previous Values</h6>
                            <pre class="code-block">{{ json_encode($log->old_values, JSON_PRETTY_PRINT) }}</pre>
                        </div>
                    </div>
                    @endif
                    @if($log->new_values)
                    <div class="col-md-6">
                        <div class="changes-section">
                            <h6 class="changes-title"><i class="bi bi-arrow-right-circle me-2"></i>New Values</h6>
                            <pre class="code-block">{{ json_encode($log->new_values, JSON_PRETTY_PRINT) }}</pre>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endif
@endforeach

<style>
.dashboard-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
.header-content h2 { font-size: 28px; font-weight: 700; margin-bottom: 8px; }
.header-content p { font-size: 14px; color: rgba(255,255,255,0.5); margin: 0; }
.header-actions { display: flex; gap: 12px; }
.filter-form { margin: 0; }
.form-select-modern { background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 10px; padding: 10px 16px; color: #ffffff; font-size: 14px; min-width: 140px; cursor: pointer; }
.form-select-modern:focus { outline: none; border-color: #00d9ff; box-shadow: 0 0 0 3px rgba(0,217,255,0.1); }
.form-select-modern option { background: #1a1a2e; color: #ffffff; }
input[type="date"].form-select-modern { min-width: 130px; }
input[type="date"].form-select-modern::-webkit-calendar-picker-indicator { filter: invert(1); cursor: pointer; }
.card-modern { background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.05); border-radius: 16px; overflow: hidden; }
.card-body-modern { padding: 0; }
.card-footer-modern { padding: 20px; border-top: 1px solid rgba(255,255,255,0.05); }
.table-modern { width: 100%; border-collapse: collapse; }
.table-modern th { padding: 16px 20px; text-align: left; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; color: rgba(255,255,255,0.4); background: rgba(0,0,0,0.2); border-bottom: 1px solid rgba(255,255,255,0.05); }
.table-modern td { padding: 16px 20px; border-bottom: 1px solid rgba(255,255,255,0.03); font-size: 14px; vertical-align: middle; }
.table-modern tr:hover td { background: rgba(0,217,255,0.03); }
.table-modern tr:last-child td { border-bottom: none; }
.id-cell { font-family: monospace; color: rgba(255,255,255,0.4); font-size: 13px; }
.user-cell { display: flex; align-items: center; gap: 10px; }
.user-avatar-sm { width: 32px; height: 32px; background: linear-gradient(135deg, #00d9ff 0%, #00ff88 100%); border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 600; color: #0f0f23; flex-shrink: 0; }
.user-name-cell { font-weight: 500; color: #ffffff; }
.badge-action { padding: 6px 12px; border-radius: 8px; font-size: 12px; font-weight: 500; display: inline-flex; align-items: center; gap: 6px; }
.badge-login { background: rgba(0, 217, 255, 0.15); color: #00d9ff; }
.badge-logout { background: rgba(108, 117, 125, 0.15); color: #6c757d; }
.badge-login-failed { background: rgba(255, 71, 87, 0.15); color: #ff4757; }
.badge-created { background: rgba(40, 167, 69, 0.15); color: #28a745; }
.badge-updated { background: rgba(255, 193, 7, 0.15); color: #ffc107; }
.badge-status { background: rgba(255, 159, 67, 0.15); color: #ff9f43; }
.badge-bulk { background: rgba(138, 43, 226, 0.15); color: #9b59b6; }
.badge-deleted { background: rgba(255, 71, 87, 0.15); color: #ff4757; }
.badge-default { background: rgba(108, 117, 125, 0.15); color: #6c757d; }
.model-type { background: rgba(0, 217, 255, 0.15); color: #00d9ff; padding: 4px 10px; border-radius: 6px; font-size: 12px; font-weight: 500; }
.description-cell { color: rgba(255,255,255,0.7); }
.ip-address { font-family: monospace; font-size: 12px; color: rgba(255,255,255,0.5); display: flex; align-items: center; }
.date-cell { color: rgba(255,255,255,0.7); font-size: 13px; }
.time-text { color: rgba(255,255,255,0.4); font-size: 12px; }
.btn-outline-info { background: rgba(0, 217, 255, 0.1); border: 1px solid rgba(0, 217, 255, 0.3); color: #00d9ff; padding: 6px 12px; border-radius: 8px; font-size: 12px; display: inline-flex; align-items: center; gap: 6px; transition: all 0.3s ease; }
.btn-outline-info:hover { background: #00d9ff; color: #0f0f23; border-color: #00d9ff; }
.code-block { background: rgba(0,0,0,0.4); padding: 16px; border-radius: 10px; font-size: 12px; overflow-x: auto; color: #00d9ff; max-height: 300px; overflow-y: auto; margin: 0; }
.changes-section { margin-bottom: 16px; }
.changes-title { color: rgba(255,255,255,0.7); font-size: 14px; font-weight: 600; margin-bottom: 12px; }
.modal-content { background: #1a1a2e; border: 1px solid rgba(255,255,255,0.1); border-radius: 16px; }
.modal-header { border-bottom: 1px solid rgba(255,255,255,0.05); padding: 20px 24px; }
.modal-title { color: #ffffff; font-size: 18px; font-weight: 600; }
.modal-body { padding: 24px; }
.empty-state { padding: 60px; text-align: center; }
.empty-state i { font-size: 64px; color: rgba(255,255,255,0.1); margin-bottom: 16px; }
.empty-state p { color: rgba(255,255,255,0.4); margin: 0; font-size: 16px; }
.pagination { display: flex; gap: 8px; justify-content: center; }
.pagination .page-link { background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); color: rgba(255,255,255,0.7); padding: 8px 14px; border-radius: 8px; font-size: 14px; }
.pagination .page-link:hover { background: rgba(0,217,255,0.1); border-color: #00d9ff; color: #00d9ff; }
.pagination .page-item.active .page-link { background: #00d9ff; border-color: #00d9ff; color: #0f0f23; font-weight: 600; }
</style>
@endsection
