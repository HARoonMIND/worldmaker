@extends('hr.layouts.app')

@section('contentheader_title', 'Student Details')

@section('main-content')

    <div class="box">
        <div class="box-header with-border">
            <h3 class="box-title">Student Profile: {{ $student->student_name }}</h3>
            <div class="box-tools pull-right">
                <a href="{{ route('students.edit', $student->id) }}" class="btn btn-warning btn-sm">
                    <i class="fa fa-edit"></i> Edit
                </a>
                <a href="{{ route('students.index') }}" class="btn btn-default btn-sm">
                    <i class="fa fa-arrow-left"></i> Back to List
                </a>
            </div>
        </div>

        <div class="box-body">
            <div class="row">
                <!-- Profile Photo -->
                <div class="col-md-3 text-center">
                    @if($student->photo)
                        <img src="{{ asset('storage/' . $student->photo) }}"
                             alt="Student Photo" class="img-responsive img-thumbnail" style="max-width: 250px;">
                    @else
                        <img src="https://via.placeholder.com/250x300"
                             alt="No Photo" class="img-responsive img-thumbnail">
                    @endif
                    <div class="mt-3">
                        @if($student->status == 'active')
                            <span class="label label-success label-lg">Active</span>
                        @else
                            <span class="label label-danger label-lg">Inactive</span>
                        @endif
                    </div>
                </div>

                <!-- Student Information -->
                <div class="col-md-9">
                    <h4 class="text-primary">Personal Information</h4>
                    <hr>

                    <div class="row">
                        <div class="col-md-6">
                            <dl class="dl-horizontal">
                                <dt>Student Name:</dt>
                                <dd>{{ $student->student_name }}</dd>

                                <dt>Mobile:</dt>
                                <dd>{{ $student->mobile }}</dd>

                                <dt>Email:</dt>
                                <dd>{{ $student->email }}</dd>

                                <dt>Username:</dt>
                                <dd>{{ $student->username }}</dd>

                                <dt>Gender:</dt>
                                <dd>{{ ucfirst($student->gender) }}</dd>

                                <dt>Date of Birth:</dt>
                                <dd>{{ $student->dob ? $student->dob->format('d M Y') : 'N/A' }}</dd>
                            </dl>
                        </div>

                        <div class="col-md-6">
                            <dl class="dl-horizontal">
                                <dt>Nationality:</dt>
                                <dd>{{ $student->nationality ?? 'N/A' }}</dd>

                                <dt>Marital Status:</dt>
                                <dd>{{ $student->marital_status ?? 'N/A' }}</dd>

                                <dt>City:</dt>
                                <dd>{{ $student->city ?? 'N/A' }}</dd>

                                <dt>Pincode:</dt>
                                <dd>{{ $student->pincode ?? 'N/A' }}</dd>

                                <dt>Language:</dt>
                                <dd>{{ $student->language ?? 'N/A' }}</dd>

                                <dt>Registered On:</dt>
                                <dd>{{ $student->created_at->format('d M Y, h:i A') }}</dd>
                            </dl>
                        </div>
                    </div>

                    <h4 class="text-primary mt-4">Educational Information</h4>
                    <hr>

                    <div class="row">
                        <div class="col-md-6">
                            <dl class="dl-horizontal">
                                <dt>Course:</dt>
                                <dd>{{ $student->course ?? 'N/A' }}</dd>

                                <dt>Qualification:</dt>
                                <dd>{{ $student->qualification ?? 'N/A' }}</dd>
                            </dl>
                        </div>

                        <div class="col-md-6">
                            <dl class="dl-horizontal">
                                <dt>Experience:</dt>
                                <dd>{{ $student->experience ?? 'N/A' }}</dd>
                            </dl>
                        </div>
                    </div>

                    <h4 class="text-primary mt-4">Documents</h4>
                    <hr>

                    <div class="row">
                        <div class="col-md-12">
                            <dl class="dl-horizontal">
                                <dt>Resume:</dt>
                                <dd>
                                    @if($student->resume)
                                        <a href="{{ asset('storage/' . $student->resume) }}"
                                           target="_blank" class="btn btn-sm btn-info">
                                            <i class="fa fa-download"></i> Download Resume
                                        </a>
                                    @else
                                        <span class="text-muted">Not uploaded</span>
                                    @endif
                                </dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="box-footer">
            <form action="{{ route('students.destroy', $student->id) }}" method="POST"
                  onsubmit="return confirm('Are you sure you want to delete this student?');" style="display: inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">
                    <i class="fa fa-trash"></i> Delete Student
                </button>
            </form>
            <a href="{{ route('students.edit', $student->id) }}" class="btn btn-warning">
                <i class="fa fa-edit"></i> Edit Student
            </a>
            <a href="{{ route('students.index') }}" class="btn btn-default">
                <i class="fa fa-arrow-left"></i> Back to List
            </a>
        </div>

    </div>
@endsection