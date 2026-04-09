@extends("layouts.app")

@section("page_title", "My Incidents")

@section("content")
<div class="page-header">
    <div>
        <h2>My Incidents</h2>
        <p class="text-muted">View and manage your reported incidents</p>
    </div>
    <button class="btn-report" data-bs-toggle="modal" data-bs-target="#reportModal">
        <i class="bi bi-plus-circle"></i>
        Report New Incident
    </button>
</div>

<div class="filter-bar">
    <form method="GET" id="filterForm" class="filter-form">
        <div class="filter-group">
            <select name="status" class="filter-select" onchange="document.getElementById('filterForm').submit();">
                <option value="" {{ !request("status") ? "selected" : "" }}>All Status</option>
                <option value="open" {{ request("status") == "open" ? "selected" : "" }}>Open</option>
                <option value="in_progress" {{ request("status") == "in_progress" ? "selected" : "" }}>In Progress</option>
                <option value="resolved" {{ request("status") == "resolved" ? "selected" : "" }}>Resolved</option>
                <option value="closed" {{ request("status") == "closed" ? "selected" : "" }}>Closed</option>
            </select>
        </div>
        <div class="filter-group">
            <select name="category" class="filter-select" onchange="document.getElementById('filterForm').submit();">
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
        </div>
        <a href="{{ route("incidents.index") }}" class="btn-reset"><i class="bi bi-x-circle"></i> Reset</a>
    </form>
</div>

<div class="card-modern">
    <div class="card-body-modern">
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
                            @if($incident->status == "open")
                                <span class="badge-status badge-open">Open</span>
                            @elseif($incident->status == "in_progress")
                                <span class="badge-status badge-in_progress">In Progress</span>
                            @elseif($incident->status == "resolved")
                                <span class="badge-status badge-resolved">Resolved</span>
                            @else
                                <span class="badge-status badge-closed">Closed</span>
                            @endif
                        </td>
                        <td class="date-cell">{{ $incident->created_at->format("M d, Y") }}</td>
                        <td>
                            <a href="{{ route("incidents.show", $incident) }}" class="btn-action btn-view"><i class="bi bi-eye"></i></a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <div class="empty-state">
                                <i class="bi bi-shield-exclamation"></i>
                                <p>No incidents found</p>
                                <button class="btn-report-sm" data-bs-toggle="modal" data-bs-target="#reportModal">
                                    <i class="bi bi-plus-circle"></i> Report First Incident
                                </button>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer-modern">
        {{ $incidents->links() }}
    </div>
</div>

<div class="modal fade" id="reportModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-shield-plus me-2"></i>Report New Incident</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route("incidents.store") }}" enctype="multipart/form-data" id="reportForm">
                @csrf
                <div class="modal-body">
                    <div class="form-group-modern">
                        <label for="title">Incident Title *</label>
                        <input type="text" class="form-control-modern @error("title") is-invalid @enderror" id="title" name="title" value="{{ old("title") }}" placeholder="Brief description of the incident" required>
                        @error("title") <span class="error-text">{{ $message }}</span> @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group-modern">
                                <label for="category">Category *</label>
                                <select class="form-control-modern @error("category") is-invalid @enderror" id="category" name="category" required>
                                    <option value="">Select Category</option>
                                    <option value="phishing" {{ old("category") == "phishing" ? "selected" : "" }}>Phishing</option>
                                    <option value="malware" {{ old("category") == "malware" ? "selected" : "" }}>Malware</option>
                                    <option value="ransomware" {{ old("category") == "ransomware" ? "selected" : "" }}>Ransomware</option>
                                    <option value="unauthorized_access" {{ old("category") == "unauthorized_access" ? "selected" : "" }}>Unauthorized Access</option>
                                    <option value="data_breach" {{ old("category") == "data_breach" ? "selected" : "" }}>Data Breach</option>
                                    <option value="insider_threat" {{ old("category") == "insider_threat" ? "selected" : "" }}>Insider Threat</option>
                                    <option value="dos_ddos" {{ old("category") == "dos_ddos" ? "selected" : "" }}>DoS/DDoS</option>
                                    <option value="other" {{ old("category") == "other" ? "selected" : "" }}>Other</option>
                                </select>
                                @error("category") <span class="error-text">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group-modern">
                                <label for="priority">Priority *</label>
                                <select class="form-control-modern @error("priority") is-invalid @enderror" id="priority" name="priority" required>
                                    <option value="">Select Priority</option>
                                    <option value="low" {{ old("priority") == "low" ? "selected" : "" }}>Low</option>
                                    <option value="medium" {{ old("priority") == "medium" ? "selected" : "" }}>Medium</option>
                                    <option value="high" {{ old("priority") == "high" ? "selected" : "" }}>High</option>
                                    <option value="critical" {{ old("priority") == "critical" ? "selected" : "" }}>Critical</option>
                                </select>
                                @error("priority") <span class="error-text">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>

                    <div class="form-group-modern">
                        <label for="description">Description *</label>
                        <textarea class="form-control-modern @error("description") is-invalid @enderror" id="description" name="description" rows="5" placeholder="Provide detailed information about the incident..." required>{{ old("description") }}</textarea>
                        @error("description") <span class="error-text">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group-modern">
                        <label for="evidence">Evidence (Optional)</label>
                        <div class="file-upload" id="fileUpload">
                            <input type="file" class="file-input" id="evidence" name="evidence" accept=".jpg,.jpeg,.png,.pdf" onchange="updateFileName(this)">
                            <div class="file-content">
                                <i class="bi bi-cloud-arrow-up"></i>
                                <span class="file-text">Drag and drop or click to upload</span>
                                <span class="file-hint">JPG, PNG, PDF - Max 10MB</span>
                            </div>
                        </div>
                        @error("evidence") <span class="error-text">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-cancel" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn-submit"><i class="bi bi-send"></i> Submit Report</button>
                </div>
            </form>
        </div>
    </div>
</div>

@if($errors->any())
@php
    $fromModal = session('_old_input') !== null && !session()->has('opened_from_page');
@endphp
@if($fromModal || request()->routeIs('incidents.index'))
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    var modal = new bootstrap.Modal(document.getElementById('reportModal'));
    modal.show();
});
</script>
@endpush
@endif
@endif

@push("styles")
<style>
.page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
.page-header h2 { font-size: 28px; font-weight: 700; margin-bottom: 8px; }
.page-header p { font-size: 14px; color: rgba(255,255,255,0.5); margin: 0; }
.btn-report { background: linear-gradient(135deg, #00d9ff 0%, #00ff88 100%); border: none; border-radius: 12px; padding: 12px 24px; font-size: 14px; font-weight: 600; color: #0f0f23; display: flex; align-items: center; gap: 10px; transition: all 0.3s ease; }
.btn-report:hover { transform: translateY(-2px); box-shadow: 0 10px 30px rgba(0, 217, 255, 0.3); }
.filter-bar { background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.05); border-radius: 12px; padding: 20px; margin-bottom: 24px; }
.filter-form { display: flex; gap: 12px; align-items: center; flex-wrap: wrap; }
.filter-group { flex: 0 0 auto; }
.filter-select { background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 10px; padding: 10px 16px; color: #ffffff; font-size: 14px; min-width: 160px; }
.filter-select:focus { outline: none; border-color: #00d9ff; }
.btn-filter { background: rgba(0, 217, 255, 0.1); border: 1px solid rgba(0, 217, 255, 0.3); border-radius: 10px; padding: 10px 20px; color: #00d9ff; font-size: 14px; display: flex; align-items: center; gap: 8px; transition: all 0.3s ease; }
.btn-filter:hover { background: rgba(0, 217, 255, 0.2); }
.btn-reset { background: transparent; border: 1px solid rgba(255,255,255,0.1); border-radius: 10px; padding: 10px 20px; color: rgba(255,255,255,0.5); font-size: 14px; display: flex; align-items: center; gap: 8px; transition: all 0.3s ease; text-decoration: none; }
.btn-reset:hover { border-color: rgba(255,255,255,0.3); color: #ffffff; }
.card-modern { background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.05); border-radius: 16px; overflow: hidden; }
.card-body-modern { padding: 0; }
.card-footer-modern { padding: 20px; border-top: 1px solid rgba(255,255,255,0.05); }
.table-modern { width: 100%; border-collapse: collapse; }
.table-modern th { padding: 16px 20px; text-align: left; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; color: rgba(255,255,255,0.4); background: rgba(0,0,0,0.2); }
.table-modern td { padding: 18px 20px; border-bottom: 1px solid rgba(255,255,255,0.03); font-size: 14px; vertical-align: middle; }
.table-modern tr:hover td { background: rgba(0, 217, 255, 0.03); }
.id-cell { font-family: monospace; color: rgba(255,255,255,0.4); }
.title-cell { font-weight: 500; }
.date-cell { color: rgba(255,255,255,0.5); font-size: 13px; }
.badge-category { background: rgba(0, 217, 255, 0.15); color: #00d9ff; padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 500; white-space: normal; word-break: break-word; max-width: 120px; display: inline-block; }
.badge-priority { padding: 6px 12px; border-radius: 6px; font-size: 12px; font-weight: 500; }
.badge-critical { background: rgba(255, 71, 87, 0.15); color: #ff4757; }
.badge-high { background: rgba(255, 159, 67, 0.15); color: #ff9f43; }
.badge-medium { background: rgba(255, 193, 7, 0.15); color: #ffc107; }
.badge-low { background: rgba(40, 167, 69, 0.15); color: #28a745; }
.badge-status { padding: 6px 12px; border-radius: 6px; font-size: 12px; font-weight: 500; }
.badge-open { background: rgba(0, 123, 255, 0.15); color: #007bff; }
.badge-in_progress { background: rgba(255, 159, 67, 0.15); color: #ff9f43; }
.badge-resolved { background: rgba(40, 167, 69, 0.15); color: #28a745; }
.badge-closed { background: rgba(108, 117, 125, 0.15); color: #6c757d; }
.btn-action { width: 36px; height: 36px; border-radius: 10px; border: none; display: inline-flex; align-items: center; justify-content: center; transition: all 0.3s ease; }
.btn-view { background: rgba(0, 217, 255, 0.1); color: #00d9ff; }
.btn-view:hover { background: #00d9ff; color: #0f0f23; }
.empty-state { padding: 40px; text-align: center; }
.empty-state i { font-size: 48px; color: rgba(255,255,255,0.2); margin-bottom: 16px; }
.empty-state p { color: rgba(255,255,255,0.4); margin-bottom: 20px; }
.btn-report-sm { background: linear-gradient(135deg, #00d9ff 0%, #00ff88 100%); border: none; border-radius: 10px; padding: 10px 20px; font-size: 13px; font-weight: 600; color: #0f0f23; display: inline-flex; align-items: center; gap: 8px; }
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
.form-control-modern::placeholder { color: rgba(255,255,255,0.3); }
.form-control-modern.is-invalid { border-color: #ff4757; }
textarea.form-control-modern { resize: vertical; min-height: 120px; }
.error-text { color: #ff4757; font-size: 12px; margin-top: 6px; display: block; }
.file-upload { background: rgba(255,255,255,0.03); border: 2px dashed rgba(255,255,255,0.1); border-radius: 10px; padding: 24px; text-align: center; cursor: pointer; transition: all 0.3s ease; }
.file-upload:hover { border-color: #00d9ff; background: rgba(0, 217, 255, 0.05); }
.file-input { display: none; }
.file-content i { font-size: 32px; color: rgba(255,255,255,0.3); margin-bottom: 8px; display: block; }
.file-text { display: block; color: rgba(255,255,255,0.7); font-size: 14px; margin-bottom: 4px; }
.file-hint { display: block; color: rgba(255,255,255,0.4); font-size: 12px; }
.btn-submit { background: linear-gradient(135deg, #00d9ff 0%, #00ff88 100%); border: none; border-radius: 10px; padding: 12px 24px; font-size: 14px; font-weight: 600; color: #0f0f23; display: flex; align-items: center; gap: 8px; transition: all 0.3s ease; }
.btn-submit:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(0, 217, 255, 0.3); }
.btn-cancel { background: transparent; border: 1px solid rgba(255,255,255,0.1); border-radius: 10px; padding: 12px 24px; font-size: 14px; color: rgba(255,255,255,0.7); transition: all 0.3s ease; }
.btn-cancel:hover { border-color: rgba(255,255,255,0.3); color: #ffffff; }
.btn-close-white { filter: invert(1); opacity: 0.5; }
.btn-close-white:hover { opacity: 1; }
</style>
@endpush

@push("scripts")
<script>
function updateFileName(input) {
    const fileText = input.parentElement.querySelector(".file-text");
    if (input.files.length > 0) {
        fileText.textContent = input.files[0].name;
    } else {
        fileText.textContent = "Drag and drop or click to upload";
    }
}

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
