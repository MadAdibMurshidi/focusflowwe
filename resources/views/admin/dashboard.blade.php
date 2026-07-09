@extends('layouts.app')

@section('content')
<!-- Full Screen Aesthetic Overhaul -->
<style>
    /* 1. Force the page body background to match the dark color completely */
    body {
        background-color: #111827 !important;
    }

    /* 2. Style the top navbar to match the theme cleanly */
    nav.navbar {
        background-color: #1f2937 !important;
        border-bottom: 1px solid #374151 !important;
        margin-bottom: 0 !important; /* Eliminates the gap under the bar */
    }
    
    /* 3. Make all navbar text elements modern light grey/white */
    nav.navbar a.navbar-brand, 
    nav.navbar .nav-link, 
    nav.navbar #navbarDropdown {
        color: #f3f4f6 !important;
        font-weight: 600;
    }
    
    /* 4. Fix dropdown arrow and text inside the user option */
    .dropdown-menu {
        background-color: #1f2937 !important;
        border: 1px solid #374151 !important;
    }
    .dropdown-menu a {
        color: #f3f4f6 !important;
    }
    .dropdown-menu a:hover {
        background-color: #374151 !important;
    }
</style>

<!-- Your existing wrapper div follows below... -->
<div class="w-100 min-vh-100 py-4 px-3" style="background-color: #111827; color: #f3f4f6;">
...
<!-- We inject a full-width dark background style matching your dashboard look -->
<div class="w-100 min-vh-100 py-4 px-3" style="background-color: #111827; color: #f3f4f6;">
    <div class="container">
        
        <!-- HEADER -->
        <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom border-secondary">
            <h2 class="text-white font-weight-bold">🛠️ Admin Control Center</h2>
            <span class="badge bg-primary px-3 py-2 text-white shadow-sm">Total Managed Profiles: {{ $totalUsers }}</span>
        </div>

        <!-- ROW 1: STUDY METRICS (DYNAMIC PROGRESS BARS) -->
        <div class="card border-0 p-4 mb-4 shadow text-white" style="background-color: #1f2937;">
            <h5 class="mb-3 text-light"><i class="bi bi-graph-up text-primary me-2"></i> Study Metrics</h5>
            
            <div class="mb-3">
                <div class="d-flex justify-content-between mb-1 small text-light">
                    <span>Session Completion Rate (Live Timer Data)</span>
                    <strong>{{ $systemMetrics['session_completion'] }}%</strong>
                </div>
                <div class="progress" style="height: 8px; background-color: #374151;">
                    <div class="progress-bar bg-success" role="progressbar" style="width: {{ $systemMetrics['session_completion'] }}%"></div>
                </div>
            </div>

            <div class="mb-3">
                <div class="d-flex justify-content-between mb-1 small text-light">
                    <span>Task Completion Rate (Live Platform Data)</span>
                    <strong>{{ $taskCompletionRate }}%</strong>
                </div>
                <div class="progress" style="height: 8px; background-color: #374151;">
                    <div class="progress-bar bg-info" role="progressbar" style="width: {{ $taskCompletionRate }}%"></div>
                </div>
            </div>

            <div>
                <div class="d-flex justify-content-between mb-1 small text-light">
                    <span>User Retention</span>
                    <strong>{{ $systemMetrics['user_retention'] }}%</strong>
                </div>
                <div class="progress" style="height: 8px; background-color: #374151;">
                    <div class="progress-bar" role="progressbar" style="width: {{ $systemMetrics['user_retention'] }}%; background-color: #a855f7;"></div>
                </div>
            </div>
        </div>

        <!-- ROW 2: SYSTEM STATUS CARD -->
        <div class="card border-0 p-4 mb-4 shadow text-white" style="background-color: #1f2937;">
            <h5 class="mb-4 text-light"><i class="bi bi-gear-fill text-warning me-2"></i> System Status</h5>
            
            <div class="d-flex justify-content-between align-items-center border-bottom border-secondary py-2">
                <span class="text-light">Server Status</span>
                <span class="text-success" style="font-weight: 600;">● {{ $systemMetrics['server_status'] }}</span>
            </div>
            <div class="d-flex justify-content-between align-items-center border-bottom border-secondary py-2">
                <span class="text-light">Database</span>
                <span class="text-success" style="font-weight: 600;">● {{ $systemMetrics['database_status'] }}</span>
            </div>
            <div class="d-flex justify-content-between align-items-center border-bottom border-secondary py-2">
                <span class="text-light">API Response</span>
                <strong class="text-white">{{ $systemMetrics['api_response'] }}</strong>
            </div>
            <div class="d-flex justify-content-between align-items-center border-bottom border-secondary py-2">
                <span class="text-light">Uptime</span>
                <strong class="text-white">{{ $systemMetrics['uptime'] }}</strong>
            </div>
            <div class="d-flex justify-content-between align-items-center pt-2">
                <span class="text-light">Data Synced</span>
                <span class="text-muted small">Just now</span>
            </div>
        </div>

        <!-- ROW 3: INTERACTIVE SYSTEM CONTROLS -->
        <div class="card border-0 p-4 shadow text-white" style="background-color: #1f2937;">
            <h5 class="mb-3 text-light"><i class="bi bi-sliders me-2 text-danger"></i> Manage Core Configurations</h5>
            
            <form action="{{ route('admin.system.update') }}" method="POST" class="row g-3">
                @csrf
                <div class="col-md-6">
                    <label class="form-label small text-muted">Modify Server Health Indicator</label>
                    <select name="server_status" class="form-select bg-dark text-white border-secondary">
                        <option value="Operational" {{ $systemMetrics['server_status'] == 'Operational' ? 'selected' : '' }}>Operational</option>
                        <option value="Degraded Performance" {{ $systemMetrics['server_status'] == 'Degraded Performance' ? 'selected' : '' }}>Degraded Performance</option>
                        <option value="Maintenance Mode" {{ $systemMetrics['server_status'] == 'Maintenance Mode' ? 'selected' : '' }}>Maintenance Mode</option>
                    </select>
                </div>
                
                <div class="col-md-6">
                    <label class="form-label small text-muted">Modify Database Health Status</label>
                    <select name="database_status" class="form-select bg-dark text-white border-secondary">
                        <option value="Healthy" {{ $systemMetrics['database_status'] == 'Healthy' ? 'selected' : '' }}>Healthy</option>
                        <option value="Overloaded" {{ $systemMetrics['database_status'] == 'Overloaded' ? 'selected' : '' }}>Overloaded</option>
                    </select>
                </div>

                <div class="col-12 mt-3 text-end">
                    <button type="submit" class="btn btn-primary px-4 btn-sm shadow-sm">Commit Infrastructure Changes</button>
                </div>
            </form>
        </div>

    </div>
</div>
@endsection