@extends('layouts.app')

@section('title', 'My Posted Jobs - WorldMakers.in')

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
        background: #f8f9fa;
        padding: 15px 20px;
        border-bottom: 1px solid #e9ecef;
        border-radius: 8px 8px 0 0;
    }
    
    .box-body {
        padding: 20px;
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
            <h3 class="box-title">My Posted Jobs</h3>
            <a href="{{ route('jobs.create') }}" class="btn btn-primary btn-sm pull-right">
                <i class="fa fa-plus"></i> Post New Job
            </a>
        </div>
        <div class="box-body">
            @if($jobs->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Job Title</th>
                                <th>Category</th>
                                <th>Applications</th>
                                <th>Status</th>
                                <th>Posted Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($jobs as $job)
                                <tr>
                                    <td>
                                        <a href="{{ route('jobs.show', $job) }}">{{ $job->title }}</a>
                                        @if($job->is_urgent)
                                            <span class="label label-danger">Urgent</span>
                                        @endif
                                    </td>
                                    <td>{{ $job->supplierCategory->name ?? 'N/A' }}</td>
                                    <td>
                                        <span class="badge bg-blue">{{ $job->applications_count ?? 0 }}</span>
                                    </td>
                                    <td>
                                        @if($job->is_active)
                                            <span class="label label-success">Active</span>
                                        @else
                                            <span class="label label-warning">Inactive</span>
                                        @endif
                                    </td>
                                    <td>{{ $job->created_at->format('M d, Y') }}</td>
                                    <td>
                                        <div class="btn-group">
                                            <a href="{{ route('jobs.edit', $job) }}" class="btn btn-xs btn-info">
                                                <i class="fa fa-edit"></i>
                                            </a>
                                            <a href="{{ route('jobs.show', $job) }}" class="btn btn-xs btn-primary">
                                                <i class="fa fa-eye"></i>
                                            </a>
                                            @if($job->applications_count > 0)
                                                <a href="#" class="btn btn-xs btn-success" title="View Applications">
                                                    <i class="fa fa-users"></i>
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
                    {{ $jobs->links() }}
                </div>
            @else
                <div class="alert alert-info">
                    <i class="fa fa-info-circle"></i>
                    You haven't posted any jobs yet. 
                    <a href="{{ route('jobs.create') }}" class="btn btn-primary btn-sm">Post Your First Job</a>
                </div>
            @endif
        </div>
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
