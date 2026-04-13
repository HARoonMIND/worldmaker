@extends('maker.layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="mb-0">Applications for: {{ $job->title }}</h4>
                            <small class="text-muted">{{ $job->company_name }}</small>
                        </div>
                        <a href="{{ route('jobs.my-jobs') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back to My Jobs
                        </a>
                    </div>

                    <div class="card-body">
                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show">
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        @if(session('error'))
                            <div class="alert alert-danger alert-dismissible fade show">
                                {{ session('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <div class="mb-4">
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="card bg-light">
                                        <div class="card-body text-center">
                                            <h3 class="mb-0">{{ $applications->where('status', 'pending')->count() }}</h3>
                                            <small class="text-muted">Pending</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="card bg-light">
                                        <div class="card-body text-center">
                                            <h3 class="mb-0">{{ $applications->where('status', 'shortlisted')->count() }}</h3>
                                            <small class="text-muted">Shortlisted</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="card bg-light">
                                        <div class="card-body text-center">
                                            <h3 class="mb-0">{{ $applications->where('status', 'hired')->count() }}</h3>
                                            <small class="text-muted">Hired</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="card bg-light">
                                        <div class="card-body text-center">
                                            <h3 class="mb-0">{{ $applications->total() }}</h3>
                                            <small class="text-muted">Total</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @if($applications->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Applicant</th>
                                            <th>Email</th>
                                            <th>Applied Date</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($applications as $application)
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center me-2" style="width: 40px; height: 40px;">
                                                            {{ strtoupper(substr($application->full_name ?? $application->user->name ?? 'U', 0, 1)) }}
                                                        </div>
                                                        <div>
                                                            <strong>{{ $application->full_name ?? $application->user->name ?? 'Unknown' }}</strong>
                                                            @if($application->resume_path)
                                                                <br>
                                                                <a href="{{ route('jobs.application.download', $application) }}" class="text-primary small">
                                                                    <i class="fas fa-download"></i> Download CV
                                                                </a>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>{{ $application->email ?? $application->user->email ?? 'N/A' }}</td>
                                                <td>{{ $application->applied_at ? $application->applied_at->format('M d, Y') : 'N/A' }}</td>
                                                <td>
                                                    <span class="badge {{ $application->status_badge_class }}">
                                                        {{ $application->status_label }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <a href="{{ route('jobs.application.view', $application) }}" class="btn btn-sm btn-info mb-1">
                                                        <i class="fas fa-eye"></i> View
                                                    </a>
                                                    <button type="button" class="btn btn-sm btn-primary mb-1" data-bs-toggle="modal" data-bs-target="#statusModal{{ $application->id }}">
                                                        <i class="fas fa-edit"></i> Update Status
                                                    </button>
                                                </td>
                                            </tr>

                                            <!-- Status Update Modal -->
                                            <div class="modal fade" id="statusModal{{ $application->id }}" tabindex="-1" aria-hidden="true">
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
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            {{ $applications->links() }}
                        @else
                            <div class="text-center py-5">
                                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                <h5>No Applications Yet</h5>
                                <p class="text-muted">No one has applied for this job yet.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
