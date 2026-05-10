@extends('layouts.app')

@section('title', 'Students Management - WorldMakers.in')

@section('main-content')

    <div class="box">
        <div class="box-header with-border">
            <h3 class="box-title">All Students</h3>
            <div class="box-tools pull-right">
                <a href="{{ route('students.create') }}" class="btn btn-success btn-sm">
                    <i class="fa fa-plus"></i> Add New Student
                </a>
            </div>
        </div>

        <div class="box-body">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                    {{ session('success') }}
                </div>
            @endif

            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                    <tr>
                        <th>ID</th>
                        <th>Photo</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Mobile</th>
                        <th>Course</th>
                        <th>City</th>
                        <th>Status</th>
                        <th>Registered On</th>
                        <th>Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($students as $student)
                        <tr>
                            <td>{{ $student->id }}</td>
                            <td>
                                @if($student->photo)
                                    <img src="{{ asset('storage/' . $student->photo) }}"
                                         alt="Photo" class="img-circle" width="40" height="40">
                                @else
                                    <img src="https://via.placeholder.com/40"
                                         alt="No Photo" class="img-circle" width="40" height="40">
                                @endif
                            </td>
                            <td>{{ $student->student_name }}</td>
                            <td>{{ $student->email }}</td>
                            <td>{{ $student->mobile }}</td>
                            <td>{{ $student->course ?? 'N/A' }}</td>
                            <td>{{ $student->city ?? 'N/A' }}</td>
                            <td>
                                @if($student->status == 'active')
                                    <span class="label label-success">Active</span>
                                @else
                                    <span class="label label-danger">Inactive</span>
                                @endif
                            </td>
                            <td>{{ $student->created_at->format('d M Y') }}</td>
                            <td>
                                <div class="btn-group">
                                    <a href="{{ route('students.show', $student->id) }}"
                                       class="btn btn-info btn-sm" title="View">
                                        <i class="fa fa-eye"></i>
                                    </a>
                                    <a href="{{ route('students.edit', $student->id) }}"
                                       class="btn btn-warning btn-sm" title="Edit">
                                        <i class="fa fa-edit"></i>
                                    </a>
                                    <form action="{{ route('students.destroy', $student->id) }}"
                                          method="POST" style="display:inline;"
                                          onsubmit="return confirm('Are you sure you want to delete this student?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" title="Delete">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center">No students found.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <div class="text-center">
                {{ $students->links() }}
            </div>
        </div>
    </div>

@endsection