@extends("maker.layouts.app")

@section("contentheader_title", "Observations")

@section("main-content")
    @include("maker.message")
    <div class="box box-success">
        <!--<div class="box-header"></div>-->
        <div class="box-body">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <tbody>
                    <tr>
                        <th>Student Id</th>
                        <td>{{$employee->emp_code}}</td>
                        <th>Name</th>
                        <td>{{$employee->name}}</td>
                    </tr>
                    <tr>
                        <th>Department</th>
                        <td>{{$employee->department}}</td>
                        <th>Job Title</th>
                        <td>{{$employee->job_title}}</td>
                    </tr>
                    <tr>
                        <th>Hiring Date</th>
                        <td>{{$employee->date_hire}}</td>
                        @if($manager)
                            <th>Manager</th>
                            <td>{{$manager}}</td>
                        @endif
                    </tr>
                    </tbody>
                </table>
            </div>


            <?php foreach($employeeObservations as $observation): ?>
            <h3><?php //echo 'List Name- '. $observation['name'];  ?></h3>
            <form onsubmit="return validate(this);" action="{{url('hr/student/observationSubmit')}}" method="post"
                  autocomplete="off">
                <table class="table w-100" id="observationTable">
                    <thead>
                    <tr>
                        <th scope="col">Observations</th>
                        <th scope="col">Observation Type</th>
                    </tr>
                    </thead>
                    <tbody style="background-color: #f7f7f7; color: #696969">
                    <tr>
                        <td>
                            Choose Date
                        </td>
                        <td>
                            <input type="date" name="observation_date" required/>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            Choose Observation
                        </td>
                        <td>


                            <input type="hidden" name="_token" value="{{ csrf_token() }}">
                            <input type="hidden" name="employee_id" value="{{$employee->id}}">
                            <select name="point_id">
                                <option value='' disabled selected>Choose</option>
                                <?php foreach($observation['points'] as $pointId => $pointLabel):?>

                                <option value="{{$pointId}}"> <?php     echo $pointLabel;  ?></option>
                                <?php endforeach;?>

                            </select>


                        </td>
                    </tr>


                    <tr>
                        <td>
                            Comment
                        </td>
                        <td>
                            <textarea name="comment" rows="4" cols="55" required></textarea>
                        </td>
                    </tr>
                    <tr>
                        <td></td>
                        <td>
                            <button name="manager_observation_submit" type="submit pull-right" value="1"
                                    class="btn btn-primary" style="
                                            width: 50% !important;
                                            margin-top: 15px;
                                        ">Submit
                            </button>

                        </td>
                    </tr>

                    </tbody>
                </table>
            </form>
            <?php endforeach; ?>

        </div>
    </div>

@endsection

@push('styles')
    <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/morris.js/0.5.1/morris.css">

@endpush

@push('scripts')
    <script>
        function validate(form) {
            return confirm('Do you really want to submit the observation?');
        }
    </script>
@endpush
