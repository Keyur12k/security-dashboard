@extends("layouts.app")

@section("page_title", "Incident Details")

@section("content")
@php
    $backRoute = auth()->user()->hasAnyRole(['admin', 'super_admin']) ? 'admin.incidents.index' : 'incidents.index';
@endphp

<div class="page-header">
    <a href="{{ route($backRoute) }}" class="back-btn">
        <i class="bi bi-arrow-left"></i> Back to Incidents
    </a>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card-detail">
            <div class="card-detail-header">
                <div class="incident-id">#{{ str_pad($incident->id, 4, "0", STR_PAD_LEFT) }}</div>
                <h3>{{ $incident->title }}</h3>
                <div class="incident-badges">
                    <span class="badge-category">{{ ucfirst(str_replace("_", " ", $incident->category)) }}</span>
                    @if($incident->priority == "critical")
                        <span class="badge-priority badge-critical">Critical</span>
                    @elseif($incident->priority == "high")
                        <span class="badge-priority badge-high">High</span>
                    @elseif($incident->priority == "medium")
                        <span class="badge-priority badge-medium">Medium</span>
                    @else
                        <span class="badge-priority badge-low">Low</span>
                    @endif
                    @if($incident->status == "open")
                        <span class="badge-status badge-open">Open</span>
                    @elseif($incident->status == "in_progress")
                        <span class="badge-status badge-in_progress">In Progress</span>
                    @elseif($incident->status == "resolved")
                        <span class="badge-status badge-resolved">Resolved</span>
                    @else
                        <span class="badge-status badge-closed">Closed</span>
                    @endif
                </div>
            </div>
            <div class="card-detail-body">
                <div class="detail-section">
                    <h5><i class="bi bi-file-text"></i> Description</h5>
                    <p>{{ $incident->description }}</p>
                </div>
                @if($incident->evidence_path)
                    <div class="detail-section">
                        <h5><i class="bi bi-paperclip"></i> Evidence</h5>
                        <a href="{{ Storage::url($incident->evidence_path) }}" class="btn-evidence" target="_blank">
                            <i class="bi bi-download"></i> View Evidence
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card-info">
            <h5><i class="bi bi-info-circle"></i> Incident Details</h5>
            <div class="info-list">
                <div class="info-item">
                    <span class="info-label">Reported By</span>
                    <span class="info-value">{{ $incident->reporter->name ?? 'N/A' }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Reported Date</span>
                    <span class="info-value">{{ $incident->created_at->format("M d, Y - H:i") }}</span>
                </div>
                @if($incident->resolved_at)
                    <div class="info-item">
                        <span class="info-label">Resolved Date</span>
                        <span class="info-value">{{ $incident->resolved_at->format("M d, Y - H:i") }}</span>
                    </div>
                @endif
                @if($incident->assignee)
                    <div class="info-item">
                        <span class="info-label">Assigned To</span>
                        <span class="info-value">{{ $incident->assignee->name }}</span>
                    </div>
                @endif
                <div class="info-item">
                    <span class="info-label">Priority</span>
                    <span class="info-value">
                        @if($incident->priority == "critical")
                            <span class="badge-priority badge-critical">Critical</span>
                        @elseif($incident->priority == "high")
                            <span class="badge-priority badge-high">High</span>
                        @elseif($incident->priority == "medium")
                            <span class="badge-priority badge-medium">Medium</span>
                        @else
                            <span class="badge-priority badge-low">Low</span>
                        @endif
                    </span>
                </div>
                <div class="info-item">
                    <span class="info-label">Category</span>
                    <span class="info-value">
                        <span class="badge-category">{{ ucfirst(str_replace("_", " ", $incident->category)) }}</span>
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>

@push("styles")
<style>
.page-header { margin-bottom: 24px; }
.back-btn { display: inline-flex; align-items: center; gap: 8px; color: rgba(255,255,255,0.5); text-decoration: none; font-size: 14px; transition: color 0.3s ease; }
.back-btn:hover { color: #00d9ff; }
.card-detail { background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.05); border-radius: 16px; overflow: hidden; }
.card-detail-header { padding: 24px; border-bottom: 1px solid rgba(255,255,255,0.05); }
.incident-id { font-family: monospace; font-size: 13px; color: rgba(255,255,255,0.4); margin-bottom: 8px; }
.card-detail-header h3 { font-size: 22px; font-weight: 700; margin-bottom: 16px; }
.incident-badges { display: flex; flex-wrap: wrap; gap: 10px; }
.card-detail-body { padding: 24px; }
.detail-section { margin-bottom: 24px; }
.detail-section:last-child { margin-bottom: 0; }
.detail-section h5 { font-size: 14px; font-weight: 600; color: rgba(255,255,255,0.5); margin-bottom: 12px; display: flex; align-items: center; gap: 8px; }
.detail-section p { font-size: 15px; line-height: 1.7; color: rgba(255,255,255,0.85); }
.btn-evidence { display: inline-flex; align-items: center; gap: 8px; background: rgba(0, 217, 255, 0.1); border: 1px solid rgba(0, 217, 255, 0.3); border-radius: 10px; padding: 10px 20px; color: #00d9ff; font-size: 14px; text-decoration: none; transition: all 0.3s ease; }
.btn-evidence:hover { background: rgba(0, 217, 255, 0.2); color: #00d9ff; }
.card-info { background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.05); border-radius: 16px; padding: 24px; }
.card-info h5 { font-size: 16px; font-weight: 600; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; color: #00d9ff; }
.info-list { display: flex; flex-direction: column; gap: 16px; }
.info-item { display: flex; justify-content: space-between; align-items: center; padding-bottom: 16px; border-bottom: 1px solid rgba(255,255,255,0.05); }
.info-item:last-child { border-bottom: none; padding-bottom: 0; }
.info-label { font-size: 13px; color: rgba(255,255,255,0.5); }
.info-value { font-size: 14px; font-weight: 500; color: #ffffff; }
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
</style>
@endpush
@endsection
