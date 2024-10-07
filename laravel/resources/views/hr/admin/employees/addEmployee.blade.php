@extends("la.layouts.app")

@section("contentheader_title")
    @if(isset($employee))
        {{$employee->name}}
    @else
        {{'Add New Employee'}}
    @endif
@endsection

@section("main-content")

    @include("hr.message")
    <div class="box">
        <div class="box-header">
        </div>
        <div class="box-body">
            <div class="row">
                <div class="col-md-8 col-md-offset-2">
                    <form method="POST" autocomplete="off"
                          action="{{url(config('laraadmin.adminRoute') . '/hr/admin/employeeSubmit')}}"
                          id='user-add-form' accept-charset="UTF-8">
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                        <div class="form-group">
                            <label for="name" class="form-control-label">Employee Id</label>
                            <input type="text"
                                   class="form-control"
                                   name="emp_code"
                                   @if(isset($employee))
                                       value="{{$employee->emp_code}}"
                                   @else
                                       value=""
                                   @endif
                                   placeholder="Enter Employee Id"
                                   required="">
                        </div>
                        <div class="form-group">
                            <label for="name" class="form-control-label">Employee Name</label>
                            <input type="text"
                                   class="form-control"
                                   name="name"
                                   @if(isset($employee))
                                       value="{{$employee->name}}"
                                   @else
                                       value=""
                                   @endif
                                   placeholder="Enter Employee Name"
                                   required="">
                        </div>
                        <div class="form-group">
                            <label for="email" class="form-control-label">Email</label>
                            <input type="email"
                                   id="email"
                                   placeholder="Enter Email"
                                   class="form-control"
                                   name="email"
                                   @if(isset($employee))
                                       value="{{$employee->email}}"
                                   @else
                                       value=""
                                   @endif
                                   required="">
                        </div>
                        <div class="form-group">
                            <label for="name" class="form-control-label">Job Title</label>
                            <input type="text"
                                   class="form-control"
                                   name="job_title"
                                   @if(isset($employee))
                                       value="{{$employee->job_title}}"
                                   @else
                                       value=""
                                   @endif
                                   placeholder="Enter Job Title"
                                   required="">
                        </div>
                        <div class="form-group">
                            <label for="name" class="form-control-label">Hiring Date</label>
                            <input type="date"
                                   class="form-control"
                                   name="date_hire"
                                   @if(isset($employee))
                                       value="{{$employee->date_hire}}"
                                   @else
                                       value=""
                                   @endif
                                   placeholder="Enter Hiring Date"
                                   required="">
                        </div>
                        <div class="form-group">
                            <label for="name" class="form-control-label">Work Location</label>
                            <input type="text"
                                   class="form-control"
                                   name="work_location"
                                   @if(isset($employee))
                                       value="{{$employee->work_location}}"
                                   @else
                                       value=""
                                   @endif
                                   placeholder="Enter Work Location"
                            >
                        </div>
                        <div class="form-group">
                            <label for="name" class="form-control-label">Company/BU</label>
                            <input type="text"
                                   class="form-control"
                                   name="company_bu"
                                   @if(isset($employee))
                                       value="{{$employee->company_bu}}"
                                   @else
                                       value=""
                                   @endif
                                   placeholder="Enter Company/BU"
                                   required="">
                        </div>
                        <div class="form-group">
                            <label for="name" class="form-control-label">Department</label>
                            <input type="text"
                                   class="form-control"
                                   name="department"
                                   @if(isset($employee))
                                       value="{{$employee->department}}"
                                   @else
                                       value=""
                                   @endif
                                   placeholder="Enter Department"
                            >
                        </div>

                        <div class="form-group">
                            <label for="name" class="form-control-label">Section</label>
                            <input type="text"
                                   class="form-control"
                                   name="section"
                                   @if(isset($employee))
                                       value="{{$employee->section}}"
                                   @else
                                       value=""
                                   @endif
                                   placeholder="Enter Section"
                            >
                        </div>


                        <div class="form-group">
                            <label for="active" class="form-control-label">Assign Manager</label>
                            <select name="manager_emp_code" class="form-control" required="">
                                <?php asort($managers); ?>
                                @foreach($managers as $key => $value)
                                    @if(isset($employee) && $employee->emp_code == $key)
                                        @continue;
                                    @endif
                                    <option value="{{$key}}"
                                            @if(isset($employee) && $key == $employee->manager_emp_code)
                                                selected
                                            @endif
                                    >{{$value}}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="active" class="form-control-label">Is Active</label>
                            <select name="is_active" class="form-control" required="">
                                <option value="1"
                                        @if(isset($employee) && 1 == $employee->is_active)
                                            selected
                                        @endif
                                >Yes
                                </option>
                                <option value="0"
                                        @if(isset($employee) && 0 == $employee->is_active)
                                            selected
                                        @endif
                                >No
                                </option>
                            </select>
                        </div>


                        @if(isset($employee))
                            <input type="hidden" name="id" value="{{$employee->id}}">
                        @else
                            <div class="form-group">
                                <label for="password" class="form-control-label">Password</label>
                                <input type="password"
                                       id="password"
                                       placeholder="Enter Password"
                                       class="form-control"
                                       name="password"
                                       value=""
                                       required="">
                            </div>
                        @endif
                        <br>
                        <div class="form-group">
                            {!! Form::submit( 'Submit', ['class'=>'btn btn-success']) !!}
                            <button class="btn btn-default pull-right"><a
                                        href="{{ url(config('laraadmin.adminRoute') . '/hr/admin/employees') }}">Cancel</a>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
    <script>
        $(function () {
            $("#user-add-form").validate({});
        });
    </script>
@endpush
