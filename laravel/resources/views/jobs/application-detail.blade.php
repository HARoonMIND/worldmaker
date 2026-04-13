@extends('maker.layouts.app')

@section('content')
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
