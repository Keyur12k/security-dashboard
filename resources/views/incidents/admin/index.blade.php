@extends("layouts.app")

@section("page_title", "Manage Incidents")

@section("content")
<div class="page-header">
    <div>
        <h2>Manage Incidents</h2>
        <p class="text-muted">View and manage all reported incidents</p>
    </div>
    <div class="header-actions">
        <a href="{{ route("admin.incidents.export.csv") }}" class="btn-export">
            <i class="bi bi-file-earmark-spreadsheet"></i> Export CSV
        </a>
    </div>
</div>

<div class="filter-bar">
    <form method="GET" class="filter-form">
        <div class="filter-group">
            <select name="status" class="filter-select">
                <option value="">All Status</option>
                <option value="open" {{ request("status") == "open" ? "selected" : "" }}>Open</option>
                <option value="in_progress" {{ request("status") == "in_progress" ? "selected" : "" }}>In Progress</option>
                <option value="resolved" {{ request("status") == "resolved" ? "selected" : "" }}>Resolved</option>
                <option value="closed" {{ request("status") == "closed" ? "selected" : "" }}>Closed</option>
            </select>
        </div>
        <div class="filter-group">
            <select name="category" class="filter-select">
                <option value="">All Categories</option>
                <option value="phishing" {{ request("category") == "phishing" ? "selected" : "" }}>Phishing</option>
                <option value="malware" {{ request("category") == "malware" ? "selected" : "" }}>Malware</option>
                <option value="ransomware" {{ request("category") == "ransomware" ? "selected" : "" }}>Ransomware</option>
                <option value="unauthorized_access" {{ request("category") == "unauthorized_access" ? "selected" : "" }}>Unauthorized Access</option>
                <option value="data_breach" {{ request("category") == "data_breach" ? "selected" : "" }}>Data Breach</option>
                <option value="other" {{ request("category") == "other" ? "selected" : "" }}>Other</option>
            </select>
        </div>
        <div class="filter-group">
            <input type="date" name="date_from" class="filter-select" value="{{ request("date_from") }}" placeholder="From Date">
        </div>
        <div class="filter-group">
            <input type="date" name="date_to" class="filter-select" value="{{ request("date_to") }}" placeholder="To Date">
        </div>
        <button type="submit" class="btn-filter"><i class="bi bi-funnel"></i> Filter</button>
        <a href="{{ route("admin.incidents.index") }}" class="btn-reset"><i class="bi bi-x-circle"></i> Reset</a>
    </form>
</div>

<div class="card-modern">
    <form method="POST" id="bulkForm">
        @csrf
        <div class="bulk-actions-bar">
            <label class="select-all-checkbox">
                <input type="checkbox" id="select-all">
                <span>Select All</span>
            </label>
            <span class="selected-count" id="selectedCount">0 selected</span>
            <div class="bulk-actions">
                <select id="bulkActionSelect" class="bulk-action-select">
                    <option value="">Bulk Actions</option>
                    <option value="in_progress">Mark In Progress</option>
                    <option value="resolve">Mark Resolved</option>
                    <option value="close">Mark Closed</option>
                </select>
                <button type="button" class="btn-bulk-action" onclick="submitBulkAction()">
                    <i class="bi bi-check-circle"></i> Apply
                </button>
                <button type="button" class="btn-bulk-assign" data-bs-toggle="modal" data-bs-target="#assignModal" disabled id="assignBtn">
                    <i class="bi bi-person-plus"></i> Assign
                </button>
            </div>
            <div class="export-actions">
                <button type="button" class="btn-export-selected" onclick="exportSelected('csv')" disabled id="exportCsvBtn">
                    <i class="bi bi-file-earmark-spreadsheet"></i> CSV
                </button>
            </div>
        </div>
        
        <div class="card-body-modern">
            <table class="table-modern">
                <thead>
                    <tr>
                        <th style="width: 40px;"></th>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Reporter</th>
                        <th>Category</th>
                        <th>Priority</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($incidents as $incident)
                        <tr>
                            <td><input type="checkbox" name="ids[]" value="{{ $incident->id }}" class="incident-checkbox" onchange="updateSelectedCount()"></td>
                            <td class="id-cell">#{{ str_pad($incident->id, 4, "0", STR_PAD_LEFT) }}</td>
                            <td class="title-cell">{{ Str::limit($incident->title, 35) }}</td>
                            <td class="reporter-cell">
                                <span class="reporter-avatar">{{ substr($incident->reporter->name ?? 'N', 0, 1) }}</span>
                                <span>{{ $incident->reporter->name ?? 'N/A' }}</span>
                            </td>
                            <td><span class="badge-category">{{ ucfirst(str_replace("_", " ", $incident->category)) }}</span></td>
                            <td>
                                @if($incident->priority == "critical")
                                    <span class="badge-priority badge-critical">Critical</span>
                                @elseif($incident->priority == "high")
                                    <span class="badge-priority badge-high">High</span>
                                @elseif($incident->priority == "medium")
                                    <span class="badge-priority badge-medium">Medium</span>
                                @else
                                    <span class="badge-priority badge-low">Low</span>
                                @endif
                            </td>
                            <td>
                                <select class="status-select" onchange="updateStatus(this, {{ $incident->id }})">
                                    <option value="open" {{ $incident->status == "open" ? "selected" : "" }}>Open</option>
                                    <option value="in_progress" {{ $incident->status == "in_progress" ? "selected" : "" }}>In Progress</option>
                                    <option value="resolved" {{ $incident->status == "resolved" ? "selected" : "" }}>Resolved</option>
                                    <option value="closed" {{ $incident->status == "closed" ? "selected" : "" }}>Closed</option>
                                </select>
                            </td>
                            <td class="date-cell">{{ $incident->created_at->format("M d, Y") }}</td>
                            <td>
                                <div class="action-buttons">
                                    <button type="button" class="btn-action btn-assign" data-bs-toggle="modal" data-bs-target="#assignModal{{ $incident->id }}">
                                        <i class="bi bi-person-plus"></i>
                                    </button>
                                    <a href="{{ route("incidents.show", $incident) }}" class="btn-action btn-view">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        
                        <div class="modal fade" id="assignModal{{ $incident->id }}" tabindex="-1">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title"><i class="bi bi-person-plus me-2"></i>Assign Incident</h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                    </div>
                                    <form method="POST" action="{{ route("admin.incidents.update", $incident) }}">
                                        @csrf
                                        @method("PUT")
                                        <div class="modal-body">
                                            <div class="form-group-modern">
                                                <label>Status</label>
                                                <select name="status" class="form-control-modern">
                                                    <option value="open" {{ $incident->status == "open" ? "selected" : "" }}>Open</option>
                                                    <option value="in_progress" {{ $incident->status == "in_progress" ? "selected" : "" }}>In Progress</option>
                                                    <option value="resolved" {{ $incident->status == "resolved" ? "selected" : "" }}>Resolved</option>
                                                    <option value="closed" {{ $incident->status == "closed" ? "selected" : "" }}>Closed</option>
                                                </select>
                                            </div>
                                            <div class="form-group-modern">
                                                <label>Assign To</label>
                                                <select name="assigned_to" class="form-control-modern">
                                                    <option value="">Unassigned</option>
                                                    @foreach($admins as $admin)
                                                        <option value="{{ $admin->id }}" {{ $incident->assigned_to == $admin->id ? "selected" : "" }}>
                                                            {{ $admin->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn-cancel" data-bs-dismiss="modal">Cancel</button>
                                            <button type="submit" class="btn-submit"><i class="bi bi-check"></i> Update</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-5">
                                <div class="empty-state">
                                    <i class="bi bi-inbox"></i>
                                    <p>No incidents found</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </form>
    
    <div class="card-footer-modern">
        {{ $incidents->withQueryString()->links() }}
    </div>
</div>

<div class="modal fade" id="assignModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-person-plus me-2"></i>Bulk Assign Incidents</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route("admin.incidents.bulk-assign") }}" id="bulkAssignForm">
                @csrf
                <div class="modal-body">
                    <div class="form-group-modern">
                        <label>Assign Selected Incidents To</label>
                        <select name="assign_to" class="form-control-modern" required>
                            <option value="">Select Admin</option>
                            @foreach($admins as $admin)
                                <option value="{{ $admin->id }}">{{ $admin->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <input type="hidden" name="ids" id="bulkAssignIds">
                    <p class="selected-info"><span id="assignCount">0</span> incidents will be assigned</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-cancel" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn-submit"><i class="bi bi-check"></i> Assign</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push("scripts")
<script>
function updateStatus(select, incidentId) {
    const newStatus = select.value;
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '/admin/incidents/' + incidentId;
    
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
    
    const csrfInput = document.createElement('input');
    csrfInput.type = 'hidden';
    csrfInput.name = '_token';
    csrfInput.value = csrfToken;
    form.appendChild(csrfInput);
    
    const methodInput = document.createElement('input');
    methodInput.type = 'hidden';
    methodInput.name = '_method';
    methodInput.value = 'PUT';
    form.appendChild(methodInput);
    
    const statusInput = document.createElement('input');
    statusInput.type = 'hidden';
    statusInput.name = 'status';
    statusInput.value = newStatus;
    form.appendChild(statusInput);
    
    document.body.appendChild(form);
    form.submit();
}

document.getElementById('select-all').addEventListener('click', function() {
    document.querySelectorAll('.incident-checkbox').forEach(cb => cb.checked = this.checked);
    updateSelectedCount();
});

function updateSelectedCount() {
    const checkboxes = document.querySelectorAll('.incident-checkbox:checked');
    const count = checkboxes.length;
    document.getElementById('selectedCount').textContent = count + ' selected';
    
    const assignBtn = document.getElementById('assignBtn');
    const exportCsvBtn = document.getElementById('exportCsvBtn');
    
    if (count > 0) {
        assignBtn.disabled = false;
        exportCsvBtn.disabled = false;
    } else {
        assignBtn.disabled = true;
        exportCsvBtn.disabled = true;
    }
}

function submitBulkAction() {
    const action = document.getElementById('bulkActionSelect').value;
    if (!action) {
        alert('Please select an action');
        return;
    }
    
    const checkboxes = document.querySelectorAll('.incident-checkbox:checked');
    if (checkboxes.length === 0) {
        alert('Please select at least one incident');
        return;
    }
    
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '{{ route("admin.incidents.bulk-action") }}';
    
    const csrfInput = document.createElement('input');
    csrfInput.type = 'hidden';
    csrfInput.name = '_token';
    csrfInput.value = '{{ csrf_token() }}';
    form.appendChild(csrfInput);
    
    const actionInput = document.createElement('input');
    actionInput.type = 'hidden';
    actionInput.name = 'action';
    actionInput.value = action;
    form.appendChild(actionInput);
    
    checkboxes.forEach(cb => {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'ids[]';
        input.value = cb.value;
        form.appendChild(input);
    });
    
    document.body.appendChild(form);
    form.submit();
}

document.getElementById('assignBtn').addEventListener('click', function() {
    const checkboxes = document.querySelectorAll('.incident-checkbox:checked');
    const ids = Array.from(checkboxes).map(cb => cb.value);
    document.getElementById('bulkAssignIds').value = JSON.stringify(ids);
    document.getElementById('assignCount').textContent = ids.length;
});

function exportSelected() {
    const checkboxes = document.querySelectorAll('.incident-checkbox:checked');
    const ids = Array.from(checkboxes).map(cb => cb.value);
    window.location.href = '{{ route("admin.incidents.export.csv") }}?ids=' + JSON.stringify(ids);
}
</script>
@endpush

@push("styles")
<style>
.page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
.page-header h2 { font-size: 28px; font-weight: 700; margin-bottom: 8px; }
.page-header p { font-size: 14px; color: rgba(255,255,255,0.5); margin: 0; }
.header-actions { display: flex; gap: 12px; }
.btn-export { background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 10px; padding: 10px 16px; font-size: 13px; color: rgba(255,255,255,0.7); display: flex; align-items: center; gap: 8px; transition: all 0.3s ease; text-decoration: none; }
.btn-export:hover { background: rgba(255,255,255,0.1); color: #ffffff; border-color: rgba(255,255,255,0.2); }
.filter-bar { background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.05); border-radius: 12px; padding: 20px; margin-bottom: 24px; }
.filter-form { display: flex; gap: 12px; align-items: center; flex-wrap: wrap; }
.filter-group { flex: 0 0 auto; }
.filter-select { background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 10px; padding: 10px 16px; color: #ffffff; font-size: 14px; min-width: 160px; }
.filter-select:focus { outline: none; border-color: #00d9ff; }
input[type="date"].filter-select { color-scheme: dark; }
input[type="date"].filter-select::-webkit-calendar-picker-indicator { filter: invert(1); cursor: pointer; }
.btn-filter { background: rgba(0, 217, 255, 0.1); border: 1px solid rgba(0, 217, 255, 0.3); border-radius: 10px; padding: 10px 20px; color: #00d9ff; font-size: 14px; display: flex; align-items: center; gap: 8px; transition: all 0.3s ease; }
.btn-filter:hover { background: rgba(0, 217, 255, 0.2); }
.btn-reset { background: transparent; border: 1px solid rgba(255,255,255,0.1); border-radius: 10px; padding: 10px 20px; color: rgba(255,255,255,0.5); font-size: 14px; display: flex; align-items: center; gap: 8px; transition: all 0.3s ease; text-decoration: none; }
.btn-reset:hover { border-color: rgba(255,255,255,0.3); color: #ffffff; }
.card-modern { background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.05); border-radius: 16px; overflow: hidden; }
.card-body-modern { padding: 0; }
.card-footer-modern { padding: 20px; border-top: 1px solid rgba(255,255,255,0.05); }
.bulk-actions-bar { display: flex; align-items: center; gap: 20px; padding: 16px 20px; background: rgba(0,0,0,0.2); border-bottom: 1px solid rgba(255,255,255,0.05); flex-wrap: wrap; }
.select-all-checkbox { display: flex; align-items: center; gap: 8px; cursor: pointer; font-size: 14px; color: rgba(255,255,255,0.7); }
.select-all-checkbox input { width: 18px; height: 18px; cursor: pointer; }
.selected-count { font-size: 13px; color: #00d9ff; font-weight: 500; min-width: 80px; }
.bulk-actions { display: flex; align-items: center; gap: 10px; flex: 1; }
.bulk-action-select { background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 8px; padding: 8px 14px; color: #ffffff; font-size: 13px; min-width: 160px; }
.bulk-action-select:focus { outline: none; border-color: #00d9ff; }
.btn-bulk-action { background: rgba(0, 217, 255, 0.1); border: 1px solid rgba(0, 217, 255, 0.3); border-radius: 8px; padding: 8px 16px; color: #00d9ff; font-size: 13px; display: flex; align-items: center; gap: 6px; transition: all 0.3s ease; }
.btn-bulk-action:hover { background: rgba(0, 217, 255, 0.2); }
.btn-bulk-assign { background: rgba(255, 159, 67, 0.1); border: 1px solid rgba(255, 159, 67, 0.3); border-radius: 8px; padding: 8px 16px; color: #ff9f43; font-size: 13px; display: flex; align-items: center; gap: 6px; transition: all 0.3s ease; }
.btn-bulk-assign:hover:not(:disabled) { background: rgba(255, 159, 67, 0.2); }
.btn-bulk-assign:disabled { opacity: 0.5; cursor: not-allowed; }
.export-actions { display: flex; align-items: center; gap: 8px; margin-left: auto; }
.btn-export-selected { background: rgba(40, 167, 69, 0.1); border: 1px solid rgba(40, 167, 69, 0.3); border-radius: 8px; padding: 8px 14px; color: #28a745; font-size: 13px; display: flex; align-items: center; gap: 6px; transition: all 0.3s ease; }
.btn-export-selected:hover:not(:disabled) { background: rgba(40, 167, 69, 0.2); }
.btn-export-selected:disabled { opacity: 0.5; cursor: not-allowed; }
.table-modern { width: 100%; border-collapse: collapse; }
.table-modern th { padding: 14px 20px; text-align: left; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; color: rgba(255,255,255,0.4); background: rgba(0,0,0,0.2); }
.table-modern td { padding: 16px 20px; border-bottom: 1px solid rgba(255,255,255,0.03); font-size: 14px; vertical-align: middle; }
.table-modern tr:hover td { background: rgba(0, 217, 255, 0.03); }
.table-modern input[type="checkbox"] { width: 18px; height: 18px; cursor: pointer; }
.id-cell { font-family: monospace; color: rgba(255,255,255,0.4); }
.title-cell { font-weight: 500; }
.reporter-cell { display: flex; align-items: center; gap: 10px; }
.reporter-avatar { width: 32px; height: 32px; background: linear-gradient(135deg, #00d9ff 0%, #00ff88 100%); border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 600; color: #0f0f23; }
.date-cell { color: rgba(255,255,255,0.5); font-size: 13px; white-space: nowrap; }
.status-select { background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 8px; padding: 8px 12px; color: #ffffff; font-size: 13px; cursor: pointer; }
.status-select:focus { outline: none; border-color: #00d9ff; }
.action-buttons { display: flex; gap: 8px; }
.badge-category { background: rgba(0, 217, 255, 0.15); color: #00d9ff; padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 500; white-space: normal; word-break: break-word; max-width: 120px; display: inline-block; }
.badge-priority { padding: 6px 12px; border-radius: 6px; font-size: 12px; font-weight: 500; }
.badge-critical { background: rgba(255, 71, 87, 0.15); color: #ff4757; }
.badge-high { background: rgba(255, 159, 67, 0.15); color: #ff9f43; }
.badge-medium { background: rgba(255, 193, 7, 0.15); color: #ffc107; }
.badge-low { background: rgba(40, 167, 69, 0.15); color: #28a745; }
.btn-action { width: 34px; height: 34px; border-radius: 8px; border: none; display: inline-flex; align-items: center; justify-content: center; transition: all 0.3s ease; text-decoration: none; }
.btn-view { background: rgba(0, 217, 255, 0.1); color: #00d9ff; }
.btn-view:hover { background: #00d9ff; color: #0f0f23; }
.btn-assign { background: rgba(255, 159, 67, 0.1); color: #ff9f43; }
.btn-assign:hover { background: #ff9f43; color: #0f0f23; }
.empty-state { padding: 40px; text-align: center; }
.empty-state i { font-size: 48px; color: rgba(255,255,255,0.2); margin-bottom: 16px; }
.empty-state p { color: rgba(255,255,255,0.4); margin: 0; }
.modal-content { background: #1a1a2e; border: 1px solid rgba(255,255,255,0.1); border-radius: 16px; }
.modal-header { border-bottom: 1px solid rgba(255,255,255,0.05); padding: 20px 24px; }
.modal-title { font-size: 16px; font-weight: 600; color: #ffffff; display: flex; align-items: center; }
.modal-title i { color: #ff9f43; }
.modal-body { padding: 24px; }
.modal-footer { border-top: 1px solid rgba(255,255,255,0.05); padding: 20px 24px; display: flex; justify-content: flex-end; gap: 12px; }
.form-group-modern { margin-bottom: 16px; }
.form-group-modern label { display: block; font-size: 14px; font-weight: 500; margin-bottom: 8px; color: rgba(255,255,255,0.9); }
.form-control-modern { width: 100%; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 10px; padding: 12px 16px; color: #ffffff; font-size: 14px; }
.form-control-modern:focus { outline: none; border-color: #00d9ff; }
.selected-info { font-size: 13px; color: rgba(255,255,255,0.5); margin-top: 10px; }
.selected-info span { color: #00d9ff; font-weight: 600; }
.btn-submit { background: linear-gradient(135deg, #00d9ff 0%, #00ff88 100%); border: none; border-radius: 10px; padding: 10px 20px; font-size: 14px; font-weight: 600; color: #0f0f23; display: flex; align-items: center; gap: 8px; }
.btn-cancel { background: transparent; border: 1px solid rgba(255,255,255,0.1); border-radius: 10px; padding: 10px 20px; font-size: 14px; color: rgba(255,255,255,0.7); }
.btn-cancel:hover { border-color: rgba(255,255,255,0.3); color: #ffffff; }
.btn-close-white { filter: invert(1); opacity: 0.5; }
.btn-close-white:hover { opacity: 1; }
</style>
@endpush
@endsection
