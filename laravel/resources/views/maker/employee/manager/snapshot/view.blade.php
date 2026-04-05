@extends("maker.layouts.app")

@section("contentheader_title", "Snapshot")
@section("headerElems")
    <button class="btn btn-success btn-sm pull-right"
            data-toggle="modal"
            onclick="openUrl('{{url(config('laraadmin.route'). '/hr/student/viewOldSnapshot')}}?id={{$employee->id}}')">
        <i class="fa fa-file-excel-o" aria-hidden="true"></i>
        {{'View Old Snapshots'}}
    </button>
@endsection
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
            <form action="{{url('hr/student/snapshotSubmit')}}" method="post" autocomplete="off">
                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                <input type="hidden" name="employee_id" value="{{$employee->id}}">
                <table class="table w-100" id="objectivesTable">
                    <thead>
                    <tr>
                        <th scope="col">Objectives
                            <i class="fa fa-question-circle tooltipsy" aria-hidden="true">
                                    <span class="tooltiptext">
                                        The objectives should answer the question of what and how much to be accomplished.<br>
                                        It should be clear, unambiguous and easy to understand.<br>
                                        The objectives can be derived from your department objectives or from your job description.<br>
                                        Always start the objective with an action verb <br>
                                        (example: To increase the customer base through delivering better customer service).
                                    </span>
                            </i>
                        </th>
                        <th scope="col">Measure
                            <i class="fa fa-question-circle tooltipsy" aria-hidden="true">
                                    <span class="tooltiptext">
                                        Here you should add the measures and KPIs that will indicate how and when you should achieve the objective.<br>
                                        The measure should state the success criteria of your objective.<br>
                                        For example if the objectives is “To increase the customer base through delivering better customer service”,<br>
                                        the measure should be as the following:<br>
                                        “10% increment in customer base by end of Q2. 15% increment by end of the year.”
                                    </span>
                            </i>
                        </th>
                        <th scope="col">Weight(%)
                            <i class="fa fa-question-circle tooltipsy" aria-hidden="true">
                                    <span class="tooltiptext weights">
                                        Weight is very important to make a comparison between your objectives when it comes to the importance and value.<br>
                                        You should give more weight to the objectives which you consider to be more critical to the success of the company;<br>
                                        and will take extra time and efforts from you.<br>
                                        Total of objectives should be 100%. Maximum weight for 1 objective is 50% and the minimum is 5%.
                                    </span>
                            </i>
                        </th>
                        <th scope="col">Performance Snapshot Status</th>
                    </tr>
                    </thead>
                    <tbody style="background-color: #f7f7f7; color: #696969">
                    <?php
                        $onTrack = 0;
                        $offTrack = 0;
                    ?>
                    @if ($employeeObjectives)
                        <?php
                            $snapshot_status = json_decode($snapshot_status, true);
                        ?>
                        @foreach ($employeeObjectives as $key => $value)
                            <?php
                                
                                if(isset($snapshot_status[$value['objective_id']]) && $snapshot_status[$value['objective_id']] == "on_track"){
                                    $onTrack += $value['weight'];
                                }else{
                                    $offTrack += $value['weight'];
                                }
                            ?>
                            <tr id="objectives-{{$key}}" name="objectives-{{$key}}">
                                <td>
                                    <?= $value['objective']; ?>
                                </td>
                                <td>
                                    <?= $value['measure']; ?>
                                </td>
                                <td>
                                    <?= $value['weight'] . '%'; ?>
                                </td>
                                <td>
                                    <select class="metemp" id="snapshot_status"
                                            name="snapshot_status[<?= $value['objective_id'];?>]"
                                            required @if ($objectivesSubmittedby > 0)
                                        {{'disabled'}}
                                            @endif>
                                        <option value="">Please select</option>
                                        <option value="on_track" <?= isset($snapshot_status[$value['objective_id']]) && $snapshot_status[$value['objective_id']] == "on_track"?'selected':''?>>
                                            On Track
                                        </option>
                                        <option value="off_track" <?= isset($snapshot_status[$value['objective_id']]) && $snapshot_status[$value['objective_id']] == "off_track"?'selected':''?>>
                                            Off Track
                                        </option>
                                    </select>
                                </td>
                            </tr>
                        @endforeach
                    @endif
                    </tbody>
                </table>
                <table class="table w-100">
                    <tbody>
                    <tr>
                        <th scope="col" class="text-center">
                            <h4>
                                Manager Comments
                            </h4>
                        </th>
                        <th scope="col" colspan="2">
                            <div class="input-group">
                                <div class="input-group mb-3">
                                        <textarea rows="4"
                                                  cols="200"
                                                  class="form-control"
                                                  name="manager_comment"
                                                  required @if ($objectivesSubmittedby > 1)
                                            {{'disabled'}}
                                                @endif>@if ($manager_comment)
                                                {{$manager_comment}}
                                            @endif</textarea>
                                </div>
                            </div>
                        </th>
                    </tr>
                    <tr>
                        <td colspane="2">
                            <label>Have you met the student and discussed the performance feedback ?</label>
                        </td>
                        <td>
                            <select class="metemp" id="is_met_employee" name="is_met_employee"
                                    required @if ($objectivesSubmittedby > 1)
                                {{'disabled'}}
                                    @endif>
                                <option value="">Please select</option>
                                <option value="1" <?= isset($is_met_employee) && $is_met_employee == "1"?'selected':''?>>
                                    Yes
                                </option>
                                <option value="0" <?= isset($is_met_employee) && $is_met_employee == "0"?'selected':''?>>
                                    No
                                </option>
                            </select>
                        </td>
                    </tr>
                    </tbody>
                </table>
                @if (!($objectivesSubmittedby > 1))
                    <div class="text-center" style="margin:0 auto">
                        <button id="manager_snapshot_submit" name="manager_snapshot_submit" type="submit" value="1"
                                class="btn btn-primary">
                            Submit
                        </button>
                    </div>
                @endif
            </form>
        </div>
        <div id="pie-chart"></div>
    </div>

@endsection

@push('styles')
    <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/morris.js/0.5.1/morris.css">
    <style>
        .tooltipsy {
            position: relative;
            display: inline-block;
            border-bottom: 1px dotted black;
        }

        .tooltipsy .tooltiptext {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol";
            visibility: hidden;
            background-color: #555;
            color: #fff;
            text-align: left;
            border-radius: 6px;
            padding: 15px;
            position: absolute;
            z-index: 1;
            bottom: 125%;
            left: 50%;
            margin-left: -60px;
            opacity: 0;
            transition: opacity 0.3s;
        }

        .tooltipsy .tooltiptext::after {
            content: "";
            position: absolute;
            top: 100%;
            left: 50%;
            margin-left: -5px;
            border-width: 5px;
            border-style: solid;
            border-color: #555 transparent transparent transparent;
        }

        .tooltipsy:hover .tooltiptext {
            visibility: visible;
            opacity: 1;
            width: 500px;
        }

        span.tooltiptext.weights {
            margin-left: -550px;
        }
    </style>
@endpush

@push('scripts')
    <script>

    </script>
@endpush

@push('scripts')
    <script src="//cdnjs.cloudflare.com/ajax/libs/raphael/2.1.0/raphael-min.js"></script>
    <script src="//cdnjs.cloudflare.com/ajax/libs/morris.js/0.5.1/morris.min.js"></script>
    <script type="text/javascript">

        var offtrack = parseFloat('<?= $offTrack; ?>%');
        var ontrack = parseFloat('<?= $onTrack; ?>%');
        Morris.Donut({
            element: 'pie-chart',
            formatter: function (x) {
                return x + "%"
            },
            data: [
                {label: 'On Track', value: ontrack, color: "green"},
                {label: 'Off Track', value: offtrack, color: "red"},
            ]
        });

        function openUrl($url) {
            window.location.href = $url;
        }
    </script>
@endpush
