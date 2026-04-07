@extends('maker.layouts.app')

@section('contentheader_title')
    My Posted Jobs
@endsection

@section('main-content')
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
@endsection
