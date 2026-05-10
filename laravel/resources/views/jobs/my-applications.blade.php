@extends('layouts.app')

@section('title', 'My Job Applications - WorldMakers.in')

@push('styles')
<style>
    /* Sidebar styles for frontend layout */
    .main-sidebar {
        position: sticky;
        top: 0;
        height: 100vh;
        overflow-y: auto;
        background: #222d32;
        min-height: 100vh;
    }
    
    .sidebar {
        padding-top: 20px;
    }
    
    .sidebar-menu {
        list-style: none;
        margin: 0;
        padding: 0;
    }
    
    .sidebar-menu > li {
        position: relative;
        margin: 0;
        padding: 0;
    }
    
    .sidebar-menu > li > a {
        padding: 12px 15px 12px 15px;
        display: block;
        color: #b8c7ce;
        text-decoration: none;
        border-left: 3px solid transparent;
    }
    
    .sidebar-menu > li > a:hover,
    .sidebar-menu > li.active > a {
        color: #fff;
        background: #1e282c;
        border-left-color: #3c8dbc;
    }
    
    .sidebar-menu > li > a > i {
        width: 20px;
        margin-right: 10px;
    }
    
    .sidebar-menu > li.header {
        padding: 10px 15px 10px 15px;
        background: #1a2226;
        color: #4b646f;
        font-size: 12px;
        font-weight: bold;
        text-transform: uppercase;
    }
    
    /* Override box styles for better frontend integration */
    .box {
        background: white;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        margin-bottom: 20px;
        border: none;
    }
    
    .box-header {
        background: linear-gradient(135deg, #368ba2 0%, #00b19e 100%);
        color: white;
        padding: 15px 20px;
        border-bottom: none;
        border-radius: 8px 8px 0 0;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .box-header h3 {
        margin: 0;
        font-weight: 600;
    }
    
    .box-header .btn-primary {
        background: rgba(255,255,255,0.2);
        border: 1px solid rgba(255,255,255,0.3);
        color: white;
    }
    
    .box-header .btn-primary:hover {
        background: rgba(255,255,255,0.3);
        color: white;
    }
    
    .box-body {
        padding: 20px;
    }
    
    /* Table styles */
    .table {
        background: white;
        border-radius: 8px;
        overflow: hidden;
        margin-bottom: 0;
    }
    
    .table thead th {
        background: #f8f9fa;
        border-bottom: 2px solid #e9ecef;
        font-weight: 600;
        color: #333;
    }
    
    .table tbody tr:hover {
        background: #f8f9fa;
    }
    
    .label {
        padding: 6px 12px;
        border-radius: 20px;
        font-weight: 500;
        font-size: 12px;
    }
    
    .label-warning {
        background: #ffc107;
        color: #212529;
    }
    
    .label-info {
        background: #17a2b8;
        color: white;
    }
    
    .label-danger {
        background: #dc3545;
        color: white;
    }
    
    .label-success {
        background: #28a745;
        color: white;
    }
    
    .label-primary {
        background: #3c8dbc;
        color: white;
    }
    
    /* Mobile sidebar toggle */
    .mobile-sidebar-toggle {
        display: none;
        position: fixed;
        top: 70px;
        left: 10px;
        z-index: 1000;
        background: #3c8dbc;
        color: white;
        border: none;
        padding: 10px;
        border-radius: 5px;
    }
    
    @media (max-width: 767px) {
        .mobile-sidebar-toggle {
            display: block;
        }
        
        .main-sidebar {
            position: fixed;
            top: 0;
            left: -250px;
            width: 250px;
            height: 100vh;
            z-index: 999;
            transition: left 0.3s ease;
        }
        
        .main-sidebar.show {
            left: 0;
        }
        
        .sidebar-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 998;
            display: none;
        }
        
        .sidebar-overlay.show {
            display: block;
        }
        
        .box-header {
            flex-direction: column;
            text-align: center;
            gap: 10px;
        }
    }
</style>
@endpush

@section('content')
    <!-- Mobile Sidebar Toggle -->
    <button class="mobile-sidebar-toggle" onclick="toggleSidebar()">
        <i class="fas fa-bars"></i>
    </button>
    
    <!-- Mobile Sidebar Overlay -->
    <div class="sidebar-overlay" onclick="toggleSidebar()"></div>
    
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 d-none d-md-block">
                @include('maker.layouts.partials.sidebar')
            </div>
            
            <!-- Mobile Sidebar -->
            <div class="main-sidebar d-md-none" id="mobileSidebar">
                @include('maker.layouts.partials.sidebar')
            </div>
            
            <!-- Main Content -->
            <div class="col-md-9 col-lg-10">
    <div class="box">
        <div class="box-header">
            <h3 class="box-title">My Job Applications</h3>
            <a href="{{ route('jobs.index') }}" class="btn btn-primary btn-sm pull-right">
                <i class="fa fa-search"></i> Browse More Jobs
            </a>
        </div>
        <div class="box-body">
            @if($applications->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Job Title</th>
                                <th>Company</th>
                                <th>Applied Date</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($applications as $application)
                                <tr>
                                    <td>
                                        <a href="{{ route('jobs.show', $application->job) }}">{{ $application->job->title }}</a>
                                        @if($application->job->is_urgent)
                                            <span class="label label-danger">Urgent</span>
                                        @endif
                                    </td>
                                    <td>{{ $application->job->supplier->company_name ?? 'N/A' }}</td>
                                    <td>{{ $application->applied_at->format('M d, Y') }}</td>
                                    <td>
                                        @switch($application->status)
                                            @case('pending')
                                                <span class="label label-warning">Under Review</span>
                                                @break
                                            @case('shortlisted')
                                                <span class="label label-info">Shortlisted</span>
                                                @break
                                            @case('rejected')
                                                <span class="label label-danger">Rejected</span>
                                                @break
                                            @case('accepted')
                                                <span class="label label-success">Accepted</span>
                                                @break
                                            @default
                                                <span class="label label-default">{{ $application->status }}</span>
                                        @endswitch
                                    </td>
                                    <td>
                                        <div class="btn-group">
                                            <a href="{{ route('jobs.show', $application->job) }}" class="btn btn-xs btn-primary">
                                                <i class="fa fa-eye"></i> View Job
                                            </a>
                                            @if($application->resume_path)
                                                <a href="{{ asset('storage/' . $application->resume_path) }}" 
                                                   target="_blank" 
                                                   class="btn btn-xs btn-success" 
                                                   title="View Resume">
                                                    <i class="fa fa-file"></i>
                                                </a>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <div class="pull-right">
                    {{ $applications->links() }}
                </div>
            @else
                <div class="alert alert-info">
                    <i class="fa fa-info-circle"></i>
                    You haven't applied to any jobs yet. 
                    <a href="{{ route('jobs.index') }}" class="btn btn-primary btn-sm">Browse Jobs</a>
                </div>
            @endif
        </div>
    </div>
@endsection

@push('scripts')
<script>
function toggleSidebar() {
    const sidebar = document.getElementById('mobileSidebar');
    const overlay = document.querySelector('.sidebar-overlay');
    
    sidebar.classList.toggle('show');
    overlay.classList.toggle('show');
}

// Close sidebar when clicking outside
document.addEventListener('click', function(event) {
    const sidebar = document.getElementById('mobileSidebar');
    const overlay = document.querySelector('.sidebar-overlay');
    const toggle = document.querySelector('.mobile-sidebar-toggle');
    
    if (!sidebar.contains(event.target) && !toggle.contains(event.target) && sidebar.classList.contains('show')) {
        sidebar.classList.remove('show');
        overlay.classList.remove('show');
    }
});
</script>
@endpush
    
            </div>
        </div>
    </div>
@endsection
