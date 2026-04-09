@extends("layouts.app")

@section("page_title", "Super Admin Dashboard")
@section("breadcrumb", "System Overview")

@section("content")
<div class="dashboard-header">
    <div class="header-content">
        <h2>Super Admin Dashboard</h2>
        <p class="text-muted">Monitor all users and incidents</p>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="stat-card stat-users">
            <div class="stat-icon"><i class="bi bi-people"></i></div>
            <div class="stat-content">
                <span class="stat-number">{{ $stats["total_users"] }}</span>
                <span class="stat-label">Total Users</span>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card stat-resolved">
            <div class="stat-icon"><i class="bi bi-check-circle"></i></div>
            <div class="stat-content">
                <span class="stat-number">{{ $stats["resolved_incidents"] }}</span>
                <span class="stat-label">Resolved</span>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card stat-incidents">
            <div class="stat-icon"><i class="bi bi-shield"></i></div>
            <div class="stat-content">
                <span class="stat-number">{{ $stats["total_incidents"] }}</span>
                <span class="stat-label">Total Incidents</span>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card stat-open">
            <div class="stat-icon"><i class="bi bi-exclamation-triangle"></i></div>
            <div class="stat-content">
                <span class="stat-number">{{ $stats["open_incidents"] }}</span>
                <span class="stat-label">Open Incidents</span>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-6">
        <div class="card-modern">
            <div class="card-header-modern">
                <h5><i class="bi bi-pie-chart me-2"></i>Status Distribution</h5>
            </div>
            <div class="card-body-modern p-4">
                <div id="statusChart" class="chart-container"></div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card-modern">
            <div class="card-header-modern">
                <h5><i class="bi bi-bar-chart me-2"></i>Category Distribution</h5>
            </div>
            <div class="card-body-modern p-4">
                <div id="categoryChart" class="chart-container"></div>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-4">
        <div class="card-modern">
            <div class="card-header-modern">
                <h5><i class="bi bi-timer me-2"></i>Avg Resolution Time</h5>
            </div>
            <div class="card-body-modern p-4 text-center">
                <div class="avg-time-display">
                    <span class="avg-time-number">{{ $avgResolutionHours }}</span>
                    <span class="avg-time-unit">hours</span>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card-modern">
            <div class="card-header-modern">
                <h5><i class="bi bi-clock-history me-2"></i>Recent Incidents</h5>
            </div>
            <div class="card-body-modern p-0">
                <div class="table-responsive">
                    <table class="table-modern">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Title</th>
                                <th>Reporter</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentIncidents as $incident)
                                <tr>
                                    <td class="id-cell">#{{ str_pad($incident->id, 4, "0", STR_PAD_LEFT) }}</td>
                                    <td class="title-cell">{{ Str::limit($incident->title, 25) }}</td>
                                    <td class="reporter-cell">
                                        <span class="reporter-avatar">{{ substr($incident->reporter->name ?? 'N', 0, 1) }}</span>
                                        <span>{{ $incident->reporter->name ?? 'N/A' }}</span>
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
                                        <a href="{{ route("admin.incidents.index") }}" class="btn-action btn-view"><i class="bi bi-eye"></i></a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5">
                                        <div class="empty-state">
                                            <i class="bi bi-inbox"></i>
                                            <p>No recent incidents</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.dashboard-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
.header-content h2 { font-size: 28px; font-weight: 700; margin-bottom: 8px; }
.header-content p { font-size: 14px; color: rgba(255,255,255,0.5); margin: 0; }
.stat-card { background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.05); border-radius: 16px; padding: 24px; display: flex; align-items: center; gap: 20px; transition: all 0.3s ease; }
.stat-card:hover { transform: translateY(-4px); box-shadow: 0 10px 30px rgba(0,0,0,0.2); }
.stat-icon { width: 56px; height: 56px; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 24px; }
.stat-users .stat-icon { background: rgba(0, 217, 255, 0.2); color: #00d9ff; }
.stat-resolved .stat-icon { background: rgba(40, 167, 69, 0.2); color: #28a745; }
.stat-incidents .stat-icon { background: rgba(255, 159, 67, 0.2); color: #ff9f43; }
.stat-open .stat-icon { background: rgba(255, 71, 87, 0.2); color: #ff4757; }
.stat-content { display: flex; flex-direction: column; }
.stat-number { font-size: 32px; font-weight: 700; line-height: 1; }
.stat-label { font-size: 13px; color: rgba(255,255,255,0.5); margin-top: 4px; }
.card-modern { background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.05); border-radius: 16px; overflow: hidden; margin-bottom: 24px; }
.card-header-modern { padding: 20px 24px; border-bottom: 1px solid rgba(255,255,255,0.05); }
.card-header-modern h5 { font-size: 16px; font-weight: 600; margin: 0; display: flex; align-items: center; }
.card-body-modern { padding: 0; }
.avg-time-display { display: flex; flex-direction: column; align-items: center; padding: 20px; }
.avg-time-number { font-size: 48px; font-weight: 700; color: #00d9ff; line-height: 1; }
.avg-time-unit { font-size: 14px; color: rgba(255,255,255,0.5); margin-top: 8px; }
.chart-container { height: 285px !important; }
.badge-category { background: rgba(0, 217, 255, 0.15); color: #00d9ff; padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 500; white-space: normal; word-break: break-word; max-width: 120px; display: inline-block; }
.table-modern { width: 100%; border-collapse: collapse; }
.table-modern th { padding: 14px 16px; text-align: left; font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; color: rgba(255,255,255,0.4); background: rgba(0,0,0,0.2); }
.table-modern td { padding: 14px 16px; border-bottom: 1px solid rgba(255,255,255,0.03); font-size: 13px; vertical-align: middle; }
.table-modern tr:hover td { background: rgba(0, 217, 255, 0.03); }
.id-cell { font-family: monospace; color: rgba(255,255,255,0.4); }
.title-cell { font-weight: 500; }
.reporter-cell { display: flex; align-items: center; gap: 10px; }
.reporter-avatar { width: 28px; height: 28px; background: linear-gradient(135deg, #00d9ff 0%, #00ff88 100%); border-radius: 6px; display: flex; align-items: center; justify-content: center; font-size: 11px; font-weight: 600; color: #0f0f23; }
.date-cell { color: rgba(255,255,255,0.5); font-size: 12px; white-space: nowrap; }
.badge-status { padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 500; display: inline-block; }
.badge-open { background: rgba(0, 123, 255, 0.15); color: #007bff; }
.badge-in_progress { background: rgba(255, 159, 67, 0.15); color: #ff9f43; }
.badge-resolved { background: rgba(40, 167, 69, 0.15); color: #28a745; }
.badge-closed { background: rgba(108, 117, 125, 0.15); color: #6c757d; }
.btn-action { width: 32px; height: 32px; border-radius: 8px; border: none; display: inline-flex; align-items: center; justify-content: center; transition: all 0.3s ease; text-decoration: none; }
.btn-view { background: rgba(0, 217, 255, 0.1); color: #00d9ff; }
.btn-view:hover { background: #00d9ff; color: #0f0f23; }
.empty-state { padding: 30px; text-align: center; }
.empty-state i { font-size: 40px; color: rgba(255,255,255,0.2); margin-bottom: 12px; }
.empty-state p { color: rgba(255,255,255,0.4); margin: 0; font-size: 13px; }
</style>

@push("scripts")
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
var statusChart, categoryChart;
var apiToken = '{{ $apiToken ?? "" }}';

function fetchApi(url, callback) {
    fetch(url, {
        headers: {
            'Authorization': 'Bearer ' + apiToken,
            'Accept': 'application/json',
        }
    }).then(response => response.json()).then(callback);
}

function updateCharts() {
    fetchApi('/api/charts/status', function(data) {
        if (statusChart) {
            statusChart.updateSeries(data.data);
        }
    });
    fetchApi('/api/charts/category', function(data) {
        if (categoryChart) {
            categoryChart.updateOptions({ xaxis: { categories: data.labels } });
            categoryChart.updateSeries([{ name: 'Incidents', data: data.data }]);
        }
    });
}

document.addEventListener('DOMContentLoaded', function() {
    statusChart = new ApexCharts(document.getElementById("statusChart"), {
        series: {!! json_encode($statusChart['data']) !!},
        chart: { type: 'donut', height: 285, background: 'transparent', foreColor: 'rgba(255,255,255,0.7)', toolbar: { show: false }, events: {} },
        labels: {!! json_encode($statusChart['labels']) !!},
        colors: ['#007bff', '#ffc107', '#28a745', '#6c757d'],
        legend: { position: 'bottom', labels: { colors: 'rgba(255,255,255,0.7)' } },
        dataLabels: { enabled: false },
        plotOptions: { pie: { donut: { size: '70%' } } }
    });
    statusChart.render();

    categoryChart = new ApexCharts(document.getElementById("categoryChart"), {
        series: [{ name: 'Incidents', data: {!! json_encode($categoryData) !!} }],
        chart: { type: 'bar', height: 285, background: 'transparent', foreColor: 'rgba(255,255,255,0.7)', toolbar: { show: false }, events: {} },
        plotOptions: { bar: { borderRadius: 8, horizontal: false, columnWidth: '50%' } },
        colors: ['#00d9ff'],
        xaxis: { categories: {!! json_encode($categoryLabels) !!}, labels: { style: { colors: 'rgba(255,255,255,0.7)' } } },
        yaxis: { labels: { style: { colors: 'rgba(255,255,255,0.7)' } } },
        grid: { borderColor: 'rgba(255,255,255,0.05)' },
        tooltip: { theme: 'dark' }
    });
    categoryChart.render();

    setInterval(updateCharts, 120000);
});
</script>
@endpush
@endsection
