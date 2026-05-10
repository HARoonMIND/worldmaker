@extends('layouts.app')

@section('title', 'Application Details - WorldMakers.in')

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
    
    /* Card styles for better frontend integration */
    .card {
        border: none;
        border-radius: 10px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        margin-bottom: 20px;
    }
    
    .card-header {
        background: linear-gradient(135deg, #368ba2 0%, #00b19e 100%);
        color: white;
        border-radius: 10px 10px 0 0 !important;
        border: none;
        padding: 20px;
    }
    
    .card-header h4 {
        margin: 0;
        font-weight: 600;
    }
    
    .card-header h6 {
        margin: 0;
        font-weight: 500;
    }
    
    .card-header .btn-secondary {
        background: rgba(255,255,255,0.2);
        border: 1px solid rgba(255,255,255,0.3);
        color: white;
    }
    
    .card-header .btn-secondary:hover {
        background: rgba(255,255,255,0.3);
        color: white;
    }
    
    .card.bg-light {
        background: #f8f9fa !important;
        border: 1px solid #e9ecef;
    }
    
    .badge {
        padding: 8px 16px;
        border-radius: 20px;
        font-weight: 500;
        font-size: 14px;
    }
    
    .badge.bg-warning {
        background: #ffc107 !important;
        color: #212529;
    }
    
    .badge.bg-info {
        background: #17a2b8 !important;
    }
    
    .badge.bg-success {
        background: #28a745 !important;
    }
    
    .badge.bg-danger {
        background: #dc3545 !important;
    }
    
    .badge.bg-primary {
        background: #3c8dbc !important;
    }
    
    /* Form styles */
    .form-label {
        font-weight: 600;
        color: #333;
        margin-bottom: 8px;
    }
    
    .form-control, .form-select {
        border: 1px solid #e9ecef;
        border-radius: 8px;
        padding: 10px 15px;
    }
    
    .form-control:focus, .form-select:focus {
        border-color: #3c8dbc;
        box-shadow: 0 0 0 0.2rem rgba(60, 141, 188, 0.25);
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
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="mb-0">Application Details</h4>
                            <small class="text-muted">{{ $job->title }}</small>
                        </div>
                        <a href="{{ route('jobs.applications', $job) }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back to Applications
                        </a>
                    </div>

                    <div class="card-body">
                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show">
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <div class="row">
                            <div class="col-md-4">
                                <div class="card bg-light mb-3">
                                    <div class="card-body text-center">
                                        <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 80px; height: 80px; font-size: 32px;">
                                            {{ strtoupper(substr($application->full_name ?? $application->user->name ?? 'U', 0, 1)) }}
                                        </div>
                                        <h5 class="mb-1">{{ $application->full_name ?? $application->user->name ?? 'Unknown' }}</h5>
                                        <p class="text-muted mb-0">{{ $application->email ?? $application->user->email ?? 'N/A' }}</p>
                                        <hr>
                                        <span class="badge {{ $application->status_badge_class }} fs-6">
                                            {{ $application->status_label }}
                                        </span>
                                    </div>
                                </div>

                                <div class="card mb-3">
                                    <div class="card-header">
                                        <h6 class="mb-0"><i class="fas fa-info-circle"></i> Application Info</h6>
                                    </div>
                                    <div class="card-body">
                                        <p class="mb-1"><strong>Applied:</strong> {{ $application->applied_at ? $application->applied_at->format('M d, Y H:i') : 'N/A' }}</p>
                                        <p class="mb-1"><strong>Reviewed:</strong> {{ $application->reviewed_at ? $application->reviewed_at->format('M d, Y H:i') : 'Not yet' }}</p>
                                        @if($application->resume_path)
                                            <p class="mb-0">
                                                <a href="{{ route('jobs.application.download', $application) }}" class="btn btn-outline-primary btn-sm w-100">
                                                    <i class="fas fa-download"></i> Download CV
                                                </a>
                                            </p>
                                        @endif
                                    </div>
                                </div>

                                <button type="button" class="btn btn-primary w-100" data-bs-toggle="modal" data-bs-target="#statusModal">
                                    <i class="fas fa-edit"></i> Update Status
                                </button>
                            </div>

                            <div class="col-md-8">
                                <div class="card">
                                    <div class="card-header">
                                        <h6 class="mb-0"><i class="fas fa-envelope"></i> Cover Letter / Message</h6>
                                    </div>
                                    <div class="card-body">
                                        @if($application->cover_letter)
                                            <p style="white-space: pre-wrap;">{{ $application->cover_letter }}</p>
                                        @else
                                            <p class="text-muted fst-italic">No cover letter provided.</p>
                                        @endif
                                    </div>
                                </div>

                                @if($application->admin_notes)
                                    <div class="card mt-3">
                                        <div class="card-header bg-light">
                                            <h6 class="mb-0"><i class="fas fa-sticky-note"></i> Your Notes</h6>
                                        </div>
                                        <div class="card-body">
                                            <p class="mb-0">{{ $application->admin_notes }}</p>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Status Update Modal -->
    <div class="modal fade" id="statusModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('jobs.application.update-status', $application) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <div class="modal-header">
                        <h5 class="modal-title">Update Application Status</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Applicant</label>
                            <input type="text" class="form-control" value="{{ $application->full_name ?? $application->user->name }}" disabled>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select" required>
                                <option value="pending" {{ $application->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="reviewing" {{ $application->status == 'reviewing' ? 'selected' : '' }}>Under Review</option>
                                <option value="shortlisted" {{ $application->status == 'shortlisted' ? 'selected' : '' }}>Shortlisted</option>
                                <option value="rejected" {{ $application->status == 'rejected' ? 'selected' : '' }}>Rejected</option>
                                <option value="hired" {{ $application->status == 'hired' ? 'selected' : '' }}>Hired</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Notes / Reason</label>
                            <textarea name="admin_notes" class="form-control" rows="3" placeholder="Add notes or reason for approval/rejection...">{{ $application->admin_notes }}</textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                    </div>
                </form>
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
    
            </div>
        </div>
    </div>
@endsection
