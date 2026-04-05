@extends("la.layouts.app")

@section("contentheader_title", "Job Assignment Survey")

<?php
$surveyCounter = 1;
$totalWorkedHours = 0;
$numberOfWorkingHoursPerMonth = 176;
$pieChartUnUtilizedValue = 100;
$pieChartUtilizedValue = 0;
$pieChartUtilizedLabel = 'Under-utilized';
$pieChartUtilizedColor = 'blue';
?>
@section("main-content")
    @include("maker.message")
    <div class="box box-success">
        <!--<div class="box-header"></div>-->
        <div class="box-body">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <tbody>
                    <tr>
                        <th>Name of Student</th>
                        <td class="text-center">{{$employee->name}}</td>
                        <th>Company/BU</th>
                        <td class="text-center">{{$employee->company_bu}}</td>
                    </tr>
                    <tr>
                        <th>Job Title</th>
                        <td class="text-center">{{$employee->job_title}}</td>
                        <th>Department</th>
                        <td class="text-center">{{$employee->department}}</td>
                    </tr>
                    <tr>
                        <th>No. of Work Hours/day</th>
                        <td class="text-center">8</td>
                        <th>Work Location</th>
                        <td class="text-center">{{$employee->work_location}}</td>
                    </tr>
                    </tbody>
                </table>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead class="thead-dark">
                    <tr>
                        <th class="data-number">No.</th>
                        <th class="data-text">Job Assignments/Tasks</th>
                        <th class="data-text">Expected Work Output</th>
                        <th class="data-number">Ave. Completion Time per Task (Minutes)</th>
                        <th class="data-number">No. of Daily Load</th>
                        <th class="data-number">Total No. of Minutes Workes in a Month</th>
                        <th class="data-number">No. of Hours Needed to Complete the Task per Month</th>
                    </tr>
                    </thead>
                    <tbody>
                    @if (count($employeeSurveyData))
                        @foreach($employeeSurveyData as $data)
                            <tr>
                                <td><?php echo $surveyCounter; $surveyCounter++; ?></td>
                                <td><?= nl2br($data->job_assignment); ?></td>
                                <td><?= nl2br($data->expected_work_output); ?></td>
                                <td>{{$data->avg_completion_time_per_task}}</td>
                                <td><?= round($data->number_of_daily_load, 2); ?></td>
                                <td><?= round($data->number_of_monthly_load, 2); ?></td>
                                <td>
                                    <?php
                                    if (isset($data->number_of_hours_needed_to_complete_task) && $data->number_of_hours_needed_to_complete_task)  {
                                        $totalWorkedHours += round($data->number_of_hours_needed_to_complete_task, 2);
                                        echo round($data->number_of_hours_needed_to_complete_task, 2);
                                    } else {
                                        echo "";
                                    }
                                    ?>
                                </td>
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
            <div class="table-responsive" style="margin-top: 15px;">
                <table class="table table-bordered">
                    <thead class="thead-dark">
                    <tr>
                        <th colspan="6" class="text-center">ANALYSIS</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr>
                        <th>Total No. of Hours Worked per Month</th>
                        <td><?= round($totalWorkedHours, 2); ?></td>
                        <th>No. of Working Hours per Month</th>
                        <td><?= $numberOfWorkingHoursPerMonth; ?></td>
                        <th>Monthly Utilization %</th>
                        <td>
                            <?php
                            $percentageWork = (($totalWorkedHours / $numberOfWorkingHoursPerMonth) * 100);
                            $percentageWork = round($percentageWork, 2);
                            echo $percentageWork.' %';
                            ?>
                        </td>
                    </tr>
                    <tr>
                        <th colspan="4"></th>
                        <th>Interpretation</th>
                        <td>
                            <?php
                            if ($percentageWork <= 75) {
                                $pieChartUnUtilizedValue = 100 - $percentageWork;
                                $pieChartUtilizedValue = $percentageWork;
                                $pieChartUtilizedLabel = 'Under-utilized';
                                $pieChartUtilizedColor = 'blue';
                                echo "Under-utilized";
                            } elseif ($percentageWork > 75 && $percentageWork <= 100) {
                                $pieChartUnUtilizedValue = 100 - $percentageWork;
                                $pieChartUtilizedValue = $percentageWork;
                                $pieChartUtilizedLabel = 'Utilized';
                                $pieChartUtilizedColor = 'green';
                                echo "Utilized";
                            } else {
                                $pieChartUnUtilizedValue = 0;
                                $pieChartUtilizedValue = $percentageWork;
                                $pieChartUtilizedLabel = 'Over-utilized';
                                $pieChartUtilizedColor = 'red';
                                echo "Over-utilized";
                            }
                            ?>
                        </td>
                    </tr>
                    </tbody>
                </table>
            </div>
            <div id="pie-chart"></div>
        </div>
    </div>

@endsection

@push('styles')
    <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/morris.js/0.5.1/morris.css">
@endpush

@push('scripts')
    <script src="//cdnjs.cloudflare.com/ajax/libs/raphael/2.1.0/raphael-min.js"></script>
    <script src="//cdnjs.cloudflare.com/ajax/libs/morris.js/0.5.1/morris.min.js"></script>
    <script type="text/javascript">
        var utilizedValue = parseFloat('<?= $pieChartUtilizedValue; ?>');
        var unUtilizedValue = parseFloat('<?= $pieChartUnUtilizedValue; ?>');
        Morris.Donut({
            element: 'pie-chart',
            formatter: function (x) {
                return x + "%"
            },
            data: [
                {
                    label: '<?= $pieChartUtilizedLabel; ?>',
                    value: utilizedValue,
                    color: "<?= $pieChartUtilizedColor; ?>"
                },
                {label: 'Un-utilized', value: unUtilizedValue, color: "red"},
            ]
        });
    </script>
@endpush