<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield("title", "CyberTrack RBAC")</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        html, body { height: 100%; }
        body { font-family: "Inter", sans-serif; background: #0f0f23; color: #ffffff; padding-left: 290px; }
        ::-webkit-scrollbar { width: 8px; height: 8px; }
        ::-webkit-scrollbar-track { background: #1a1a2e; }
        ::-webkit-scrollbar-thumb { background: #00d9ff; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #00ff88; }
        .main-content { width: 100%; min-height: 100vh; display: flex; flex-direction: column; }
        .page-content { flex: 1; padding: 20px 32px; background: #0f0f23; }
        
        /* Global Select Dropdown Fix */
        select, .form-select, select.form-select { 
            background-color: #1a1a2e !important; 
            color: #ffffff !important; 
            border-color: rgba(255,255,255,0.1) !important;
        }
        select:focus, .form-select:focus, select.form-select:focus { 
            border-color: #00d9ff !important; 
            box-shadow: 0 0 0 3px rgba(0, 217, 255, 0.1) !important;
        }
        select option, .form-select option { 
            background-color: #1a1a2e !important; 
            color: #ffffff !important; 
        }
        
        /* Bootstrap Dropdown Dark Theme Fix */
        .dropdown-menu {
            background-color: #1a1a2e !important;
            border: 1px solid rgba(255,255,255,0.1) !important;
            border-radius: 12px !important;
            padding: 8px !important;
            box-shadow: 0 10px 40px rgba(0,0,0,0.3) !important;
        }
        .dropdown-menu a, .dropdown-item {
            color: rgba(255,255,255,0.8) !important;
            border-radius: 8px !important;
            padding: 10px 16px !important;
            font-size: 14px !important;
        }
        .dropdown-menu a:hover, .dropdown-item:hover {
            background-color: rgba(0, 217, 255, 0.1) !important;
            color: #00d9ff !important;
        }
        .dropdown-divider {
            border-color: rgba(255,255,255,0.1) !important;
        }
        
        /* ApexCharts Dropdown Fix */
        .apexcharts-menu {
            background: #1a1a2e !important;
            border: 1px solid rgba(255,255,255,0.1) !important;
            border-radius: 8px !important;
            box-shadow: 0 10px 40px rgba(0,0,0,0.3) !important;
        }
        .apexcharts-menu-item {
            color: rgba(255,255,255,0.8) !important;
        }
        .apexcharts-menu-item:hover {
            background: rgba(0, 217, 255, 0.1) !important;
            color: #00d9ff !important;
        }
        .apexcharts-tooltip {
            background: #1a1a2e !important;
            border: 1px solid rgba(255,255,255,0.1) !important;
            border-radius: 8px !important;
            box-shadow: 0 10px 40px rgba(0,0,0,0.3) !important;
        }
        .apexcharts-tooltip-title {
            background: rgba(0,0,0,0.2) !important;
            border-bottom: 1px solid rgba(255,255,255,0.1) !important;
            color: #ffffff !important;
        }
        .apexcharts-tooltip-text {
            color: rgba(255,255,255,0.8) !important;
        }
        .apexcharts-xaxistooltip {
            background: #1a1a2e !important;
            border: 1px solid rgba(255,255,255,0.1) !important;
            border-radius: 8px !important;
            color: #ffffff !important;
        }
        .apexcharts-legend-text {
            color: rgba(255,255,255,0.7) !important;
        }
    </style>
    @stack("styles")
</head>
<body>
    @include("layouts.sidebar")
    <div class="main-content">
        @include("layouts.topnav")
        <main class="page-content">
            @if(session("success"))
                <div class="alert alert-success-modern alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>{{ session("success") }}
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session("error"))
                <div class="alert alert-danger-modern alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-circle-fill me-2"></i>{{ session("error") }}
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @yield("content")
        </main>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack("scripts")
</body>
</html>
