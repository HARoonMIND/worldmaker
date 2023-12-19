@extends("hr.layouts.app")

@section("contentheader_title")
    {{'My Profile'}}
@endsection

@section("main-content")

    @include("hr.message")
    <div class="box">
        <div class="box-header">
        </div>
        <div class="box-body">
            <div class="table-responsive">
                <table class="table table-bordered text-center dashboard-table">
                    <tbody>
                    <tr>
                        <th>Employee Id</th>
                        <td>{{$employee->emp_code}}</td>

                    </tr>
                    <tr>
                        <th>Name</th>
                        <td>{{$employee->name}}</td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td>{{$employee->email}}</td>
                    </tr>
                    <tr>
                        <th>Job Title</th>
                        <td>{{$employee->job_title}}</td>
                    </tr>
                    <tr>
                        <th>Hiring Date</th>
                        <td>{{$employee->date_hire}}</td>
                    </tr>
                    <tr>
                        <th>Work Location</th>
                        <td>{{$employee->work_location}}</td>
                    </tr>
                    <tr>
                        <th>Company/BU</th>
                        <td>{{$employee->company_bu}}</td>
                    </tr>
                    <tr>
                        <th>Department</th>
                        <td>{{$employee->department}}</td>
                    </tr>
                    @if($manager)
                        <tr>
                            <th>Manager</th>
                            <td>{{$manager}}</td>
                        </tr>
                    @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
