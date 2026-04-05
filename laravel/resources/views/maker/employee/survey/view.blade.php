@extends("maker.layouts.app")

@section("contentheader_title", "Job Assignment Survey")

<?php
$surveyCounter = 1;
?>
@section("main-content")
    @include("maker.message")
    <div class="box box-success">
        <!--<div class="box-header"></div>-->
        <div class="box-body">
            <!--            <div class="table-responsive">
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
                            <th>No. of Work Hours/day</th>
                            <td>{{8}}</td>
                        </tr>
                        <tr>
                            <th>Company/BU</th>
                            <td>{{$employee->company_bu}}</td>
                            <th>Work Location</th>
                            <td>{{$employee->work_location}}</td>
                        </tr>
                    </tbody>
                </table>
            </div>-->
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead class="thead-dark">
                    <tr>
                        <th class="data-number">No.</th>
                        <th class="data-text">Job Assignments/Tasks</th>
                        <th class="data-text">Expected Work Output</th>
                        <th class="data-number">Ave. Completion Time per Task (Minutes)</th>
                        <th class="data-number">No. of Daily Load</th>
                    </tr>
                    </thead>
                    <tbody>
                    @if (count($employeeSurveyData))
                        @foreach($employeeSurveyData as $data)
                            <tr>
                                <td><?php echo $surveyCounter; $surveyCounter++; ?></td>
                                <td><?= nl2br($data->job_assignment); ?></td>
                                <td><?= nl2br($data->expected_work_output); ?></td>
                                <td><?= $data->avg_completion_time_per_task; ?></td>
                                <td><?= $data->number_of_daily_load; ?></td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="7" class="text-center"><?= "No survey data available."; ?></td>
                        </tr>
                    @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>

@endsection

@push('styles')
    <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/morris.js/0.5.1/morris.css">
@endpush
