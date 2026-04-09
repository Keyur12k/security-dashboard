@extends("layouts.app")

@section("page_title", "My Dashboard")
@section("breadcrumb", "My Incidents")

@section("content")
<div class="dashboard-header">
    <div class="header-content">
        <h2>Welcome back, {{ auth()->user()->name }}!</h2>
        <p class="text-muted">Track and manage your reported incidents</p>
    </div>
    <button class="btn btn-primary-modern" data-bs-toggle="modal" data-bs-target="#reportModal">
        <i class="bi bi-plus-circle"></i>
        Report New Incident
    </button>
</div>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="stat-card stat-open">
            <div class="stat-icon"><i class="bi bi-exclamation-circle"></i></div>
            <div class="stat-content">
                <span class="stat-number">{{ $incidents->where("status", "open")->count() }}</span>
                <span class="stat-label">Open</span>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card stat-progress">
            <div class="stat-icon"><i class="bi bi-arrow-repeat"></i></div>
            <div class="stat-content">
                <span class="stat-number">{{ $incidents->where("status", "in_progress")->count() }}</span>
                <span class="stat-label">In Progress</span>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card stat-resolved">
            <div class="stat-icon"><i class="bi bi-check-circle"></i></div>
            <div class="stat-content">
                <span class="stat-number">{{ $incidents->where("status", "resolved")->count() }}</span>
                <span class="stat-label">Resolved</span>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card stat-total">
            <div class="stat-icon"><i class="bi bi-shield"></i></div>
            <div class="stat-content">
                <span class="stat-number">{{ $incidents->total() }}</span>
                <span class="stat-label">Total</span>
            </div>
        </div>
    </div>
</div>

<div class="card-modern">
    <div class="card-header-modern">
        <h5><i class="bi bi-list-ul me-2"></i>My Incidents</h5>
        <form method="GET" class="filter-form" id="userFilterForm">
            <select name="status" class="form-select-modern" onchange="document.getElementById('userFilterForm').submit();">
                <option value="" {{ !request("status") ? "selected" : "" }}>All Status</option>
                <option value="open" {{ request("status") == "open" ? "selected" : "" }}>Open</option>
                <option value="in_progress" {{ request("status") == "in_progress" ? "selected" : "" }}>In Progress</option>
                <option value="resolved" {{ request("status") == "resolved" ? "selected" : "" }}>Resolved</option>
            </select>
            <select name="category" class="form-select-modern" onchange="document.getElementById('userFilterForm').submit();">
                <option value="" {{ !request("category") ? "selected" : "" }}>All Categories</option>
                <option value="phishing" {{ request("category") == "phishing" ? "selected" : "" }}>Phishing</option>
                <option value="malware" {{ request("category") == "malware" ? "selected" : "" }}>Malware</option>
                <option value="ransomware" {{ request("category") == "ransomware" ? "selected" : "" }}>Ransomware</option>
                <option value="unauthorized_access" {{ request("category") == "unauthorized_access" ? "selected" : "" }}>Unauthorized Access</option>
                <option value="data_breach" {{ request("category") == "data_breach" ? "selected" : "" }}>Data Breach</option>
                <option value="insider_threat" {{ request("category") == "insider_threat" ? "selected" : "" }}>Insider Threat</option>
                <option value="dos_ddos" {{ request("category") == "dos_ddos" ? "selected" : "" }}>DoS/DDoS</option>
                <option value="other" {{ request("category") == "other" ? "selected" : "" }}>Other</option>
            </select>
            @if(request("status") || request("category"))
                <a href="{{ route('dashboard') }}" class="btn-reset-sm"><i class="bi bi-x-circle"></i> Reset</a>
            @endif
        </form>
    </div>
    <div class="card-body-modern">
        <div class="table-responsive">
            <table class="table-modern">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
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
                            <td class="id-cell">#{{ str_pad($incident->id, 4, "0", STR_PAD_LEFT) }}</td>
                            <td class="title-cell">{{ Str::limit($incident->title, 35) }}</td>
                            <td><span class="badge-category">{{ ucfirst(str_replace("_", " ", $incident->category)) }}</span></td>
                            <td>
                                <span class="badge-priority badge-{{ $incident->priority }}">{{ ucfirst($incident->priority) }}</span>
                            </td>
                            <td>
                                <span class="badge-status badge-{{ $incident->status }}">{{ str_replace("_", " ", ucfirst($incident->status)) }}</span>
                            </td>
                            <td class="date-cell">{{ $incident->created_at->format("M d, Y") }}</td>
                            <td>
                                <a href="{{ route("incidents.show", $incident) }}" class="btn-action btn-view">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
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
        {{ $incidents->withQueryString()->links() }}
    </div>
</div>

<div class="modal fade" id="reportModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-shield-plus me-2"></i>Report New Incident</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route("incidents.store") }}" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="form-group-modern">
                        <label>Title *</label>
                        <input type="text" class="form-control-modern @error('title') is-invalid @enderror" name="title" value="{{ old('title') }}" placeholder="Brief description of the incident" required>
                        @error('title') <span class="error-text"><i class="bi bi-exclamation-circle"></i> {{ $message }}</span> @enderror
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group-modern">
                                <label>Category *</label>
                                <select class="form-control-modern @error('category') is-invalid @enderror" name="category" required>
                                    <option value="">Select Category</option>
                                    <option value="phishing" {{ old('category') == 'phishing' ? 'selected' : '' }}>Phishing</option>
                                    <option value="malware" {{ old('category') == 'malware' ? 'selected' : '' }}>Malware</option>
                                    <option value="ransomware" {{ old('category') == 'ransomware' ? 'selected' : '' }}>Ransomware</option>
                                    <option value="unauthorized_access" {{ old('category') == 'unauthorized_access' ? 'selected' : '' }}>Unauthorized Access</option>
                                    <option value="data_breach" {{ old('category') == 'data_breach' ? 'selected' : '' }}>Data Breach</option>
                                    <option value="insider_threat" {{ old('category') == 'insider_threat' ? 'selected' : '' }}>Insider Threat</option>
                                    <option value="dos_ddos" {{ old('category') == 'dos_ddos' ? 'selected' : '' }}>DoS/DDoS</option>
                                    <option value="other" {{ old('category') == 'other' ? 'selected' : '' }}>Other</option>
                                </select>
                                @error('category') <span class="error-text"><i class="bi bi-exclamation-circle"></i> {{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group-modern">
                                <label>Priority *</label>
                                <select class="form-control-modern @error('priority') is-invalid @enderror" name="priority" required>
                                    <option value="">Select Priority</option>
                                    <option value="low" {{ old('priority') == 'low' ? 'selected' : '' }}>Low</option>
                                    <option value="medium" {{ old('priority') == 'medium' ? 'selected' : '' }}>Medium</option>
                                    <option value="high" {{ old('priority') == 'high' ? 'selected' : '' }}>High</option>
                                    <option value="critical" {{ old('priority') == 'critical' ? 'selected' : '' }}>Critical</option>
                                </select>
                                @error('priority') <span class="error-text"><i class="bi bi-exclamation-circle"></i> {{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                    <div class="form-group-modern">
                        <label>Description *</label>
                        <textarea class="form-control-modern @error('description') is-invalid @enderror" name="description" rows="4" placeholder="Provide detailed information..." required>{{ old('description') }}</textarea>
                        @error('description') <span class="error-text"><i class="bi bi-exclamation-circle"></i> {{ $message }}</span> @enderror
                    </div>
                    <div class="form-group-modern">
                        <label>Evidence (Optional)</label>
                        <div class="file-upload">
                            <input type="file" class="file-input" name="evidence" accept=".jpg,.jpeg,.png,.pdf">
                            <div class="file-content">
                                <i class="bi bi-cloud-arrow-up"></i>
                                <span class="file-text">Drag and drop or click to upload</span>
                                <span class="file-hint">JPG, PNG, PDF - Max 10MB</span>
                            </div>
                        </div>
                        @error('evidence') <span class="error-text"><i class="bi bi-exclamation-circle"></i> {{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-cancel" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn-submit"><i class="bi bi-send"></i> Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>

@if($errors->any())
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    var modal = new bootstrap.Modal(document.getElementById('reportModal'));
    modal.show();
});
</script>
@endpush
@endif

<style>
.dashboard-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 32px; }
.header-content h2 { font-size: 28px; font-weight: 700; margin-bottom: 8px; }
.header-content p { font-size: 14px; color: rgba(255,255,255,0.5); margin: 0; }
.btn-primary-modern { background: linear-gradient(135deg, #00d9ff 0%, #00ff88 100%); border: none; border-radius: 12px; padding: 14px 28px; font-weight: 600; color: #0f0f23; display: flex; align-items: center; gap: 10px; transition: all 0.3s ease; }
.btn-primary-modern:hover { transform: translateY(-2px); box-shadow: 0 10px 30px rgba(0, 217, 255, 0.3); color: #0f0f23; }
.stat-card { background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.05); border-radius: 16px; padding: 24px; display: flex; align-items: center; gap: 20px; transition: all 0.3s ease; }
.stat-card:hover { transform: translateY(-4px); box-shadow: 0 10px 30px rgba(0,0,0,0.2); }
.stat-icon { width: 56px; height: 56px; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 24px; }
.stat-open .stat-icon { background: rgba(0, 123, 255, 0.2); color: #007bff; }
.stat-progress .stat-icon { background: rgba(255, 193, 7, 0.2); color: #ffc107; }
.stat-resolved .stat-icon { background: rgba(40, 167, 69, 0.2); color: #28a745; }
.stat-total .stat-icon { background: rgba(0, 217, 255, 0.2); color: #00d9ff; }
.stat-content { display: flex; flex-direction: column; }
.stat-number { font-size: 32px; font-weight: 700; line-height: 1; }
.stat-label { font-size: 13px; color: rgba(255,255,255,0.5); margin-top: 4px; }
.card-modern { background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.05); border-radius: 16px; overflow: hidden; }
.card-header-modern { padding: 20px 24px; border-bottom: 1px solid rgba(255,255,255,0.05); display: flex; justify-content: space-between; align-items: center; }
.card-header-modern h5 { font-size: 16px; font-weight: 600; margin: 0; display: flex; align-items: center; }
.filter-form { display: flex; gap: 12px; }
.form-select-modern { background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 8px; padding: 8px 16px; color: #ffffff; font-size: 13px; min-width: 140px; }
.form-select-modern:focus { outline: none; border-color: #00d9ff; }
.btn-reset-sm { background: rgba(255, 71, 87, 0.1); border: 1px solid rgba(255, 71, 87, 0.3); border-radius: 8px; padding: 8px 16px; color: #ff4757; font-size: 13px; text-decoration: none; display: flex; align-items: center; gap: 6px; transition: all 0.3s ease; }
.btn-reset-sm:hover { background: rgba(255, 71, 87, 0.2); color: #ff4757; }
.card-body-modern { padding: 0; }
.table-modern { width: 100%; border-collapse: collapse; }
.table-modern th { padding: 16px 20px; text-align: left; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; color: rgba(255,255,255,0.4); background: rgba(0,0,0,0.2); }
.table-modern td { padding: 18px 20px; border-bottom: 1px solid rgba(255,255,255,0.03); font-size: 14px; vertical-align: middle; }
.table-modern tr:hover td { background: rgba(0, 217, 255, 0.03); }
.id-cell { font-family: monospace; color: rgba(255,255,255,0.4); }
.title-cell { font-weight: 500; }
.date-cell { color: rgba(255,255,255,0.5); font-size: 13px; }
.badge-category { background: rgba(0, 217, 255, 0.15); color: #00d9ff; padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 500; white-space: normal; word-break: break-word; max-width: 120px; display: inline-block; }
.badge-priority { padding: 6px 12px; border-radius: 6px; font-size: 12px; font-weight: 500; }
.badge-critical, .badge-priority.badge-critical { background: rgba(255, 71, 87, 0.15); color: #ff4757; }
.badge-high, .badge-priority.badge-high { background: rgba(255, 159, 67, 0.15); color: #ff9f43; }
.badge-medium, .badge-priority.badge-medium { background: rgba(255, 193, 7, 0.15); color: #ffc107; }
.badge-low, .badge-priority.badge-low { background: rgba(40, 167, 69, 0.15); color: #28a745; }
.badge-status { padding: 6px 12px; border-radius: 6px; font-size: 12px; font-weight: 500; }
.badge-open, .badge-status.badge-open { background: rgba(0, 123, 255, 0.15); color: #007bff; }
.badge-in_progress, .badge-status.badge-in_progress { background: rgba(255, 159, 67, 0.15); color: #ff9f43; }
.badge-resolved, .badge-status.badge-resolved { background: rgba(40, 167, 69, 0.15); color: #28a745; }
.badge-closed, .badge-status.badge-closed { background: rgba(108, 117, 125, 0.15); color: #6c757d; }
.btn-action { width: 36px; height: 36px; border-radius: 10px; border: none; display: inline-flex; align-items: center; justify-content: center; transition: all 0.3s ease; }
.btn-view { background: rgba(0, 217, 255, 0.1); color: #00d9ff; }
.btn-view:hover { background: #00d9ff; color: #0f0f23; }
.empty-state { padding: 40px; text-align: center; }
.empty-state i { font-size: 48px; color: rgba(255,255,255,0.2); margin-bottom: 16px; }
.empty-state p { color: rgba(255,255,255,0.4); margin: 0; }
.modal-content { background: #1a1a2e; border: 1px solid rgba(255,255,255,0.1); border-radius: 16px; }
.modal-header { border-bottom: 1px solid rgba(255,255,255,0.05); padding: 20px 24px; }
.modal-title { font-size: 18px; font-weight: 600; color: #ffffff; display: flex; align-items: center; }
.modal-title i { color: #00d9ff; }
.modal-body { padding: 24px; }
.modal-footer { border-top: 1px solid rgba(255,255,255,0.05); padding: 20px 24px; display: flex; justify-content: flex-end; gap: 12px; }
.form-group-modern { margin-bottom: 20px; }
.form-group-modern label { display: block; font-size: 14px; font-weight: 500; margin-bottom: 8px; color: rgba(255,255,255,0.9); }
.form-control-modern { width: 100%; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 10px; padding: 12px 16px; color: #ffffff; font-size: 14px; }
.form-control-modern:focus { outline: none; border-color: #00d9ff; box-shadow: 0 0 0 3px rgba(0, 217, 255, 0.1); }
.form-control-modern.is-invalid { border-color: #ff4757; }
textarea.form-control-modern { resize: vertical; }
.error-text { color: #ff4757; font-size: 12px; margin-top: 6px; display: block; }
.file-upload { background: rgba(255,255,255,0.03); border: 2px dashed rgba(255,255,255,0.1); border-radius: 10px; padding: 20px; text-align: center; cursor: pointer; transition: all 0.3s ease; }
.file-upload:hover { border-color: #00d9ff; background: rgba(0, 217, 255, 0.05); }
.file-input { display: none; }
.file-content i { font-size: 28px; color: rgba(255,255,255,0.3); margin-bottom: 8px; display: block; }
.file-text { display: block; color: rgba(255,255,255,0.7); font-size: 14px; margin-bottom: 4px; }
.file-hint { display: block; color: rgba(255,255,255,0.4); font-size: 12px; }
.btn-submit { background: linear-gradient(135deg, #00d9ff 0%, #00ff88 100%); border: none; border-radius: 10px; padding: 12px 24px; font-size: 14px; font-weight: 600; color: #0f0f23; display: flex; align-items: center; gap: 8px; }
.btn-cancel { background: transparent; border: 1px solid rgba(255,255,255,0.1); border-radius: 10px; padding: 12px 24px; font-size: 14px; color: rgba(255,255,255,0.7); }
.btn-cancel:hover { border-color: rgba(255,255,255,0.3); color: #ffffff; }
.btn-close-white { filter: invert(1); opacity: 0.5; }
.btn-close-white:hover { opacity: 1; }
</style>

@push("scripts")
<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.file-upload').forEach(function(wrapper) {
        wrapper.addEventListener('click', function() {
            const fileInput = this.querySelector('.file-input');
            if (fileInput) {
                fileInput.click();
            }
        });
    });
});
</script>
@endpush
@endsection

