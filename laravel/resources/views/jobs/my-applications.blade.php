@extends('maker.layouts.app')

@section('contentheader_title')
    My Job Applications
@endsection

@section('main-content')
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
