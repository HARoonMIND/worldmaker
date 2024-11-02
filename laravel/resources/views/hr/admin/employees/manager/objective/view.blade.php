@extends("la.layouts.app")

@section("contentheader_title", "Objectives")

@section("headerElems")

    <select class="objective-year" name="objective-year">

        <option value="0">Select Year</option>
        <option value="" @if ((double)$value['weight'] == (2.5*$i)  )
            {{'selected'}}
                @endif> {{2.5*$i}} %
        </option>

        @for ($i = 1; $i <= 40; $i++)
            <option value="{{ (2.5*$i) }}" @if ((double)$value['weight'] == (2.5*$i)  )
                {{'selected'}}
                    @endif> {{2.5*$i}} %
            </option>
        @endfor
    </select>

    <a href="{{url(config('laraadmin.adminRoute') . '/hr/admin/employees/printObjective/' . $employee->id)}}"
       class="pull-right"
       target="_blank" style="color: #000;font-size: 18px;"><i class="fa fa-print" aria-hidden="true"></i> {{'Print'}}
    </a>
@endsection

@section("main-content")
    @include("hr.message")
    <div class="box box-success">
        <!--<div class="box-header"></div>-->
        <div class="box-body">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <tbody>
                    <tr>
                        <th>Employee Id</th>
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
                    <tr>
                        <th>End Year Rating</th>
                        <td>0</td>
                    </tr>
                    </tbody>
                </table>
            </div>
            @if ($objectivesSubmittedby == 0)
                <legend style="color: red;">* Total weight of all the objectives must be 100%.</legend>
            @endif
            <form action="{{url(config('laraadmin.adminRoute') . '/hr/admin/employees/objectiveSubmit')}}" method="post"
                  autocomplete="off">
                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                <input type="hidden" name="emp_code" value="{{$employee->emp_code}}">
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
                        @if (!$ismanager || !($objectivesSubmittedby == 3))
                            <th scope="col">Actions</th>
                        @endif
                    </tr>
                    </thead>
                    <tbody style="background-color: #f7f7f7; color: #696969">
                    @if ($employeeObjectivesComment)
                        @foreach ($employeeObjectives as $key => $value)
                            <tr id="objectives-{{$key}}" name="objectives-{{$key}}">
                                <td>
                                    <textarea type="text" class="form-control" name="objectives[{{$key}}][objective]" @if (!$ismanager || $objectivesSubmittedby == 3)
                                        {{'disabled'}}
                                            @endif><?= $value['objective']; ?></textarea>
                                </td>
                                <td>
                                    <textarea type="text" class="form-control" name="objectives[{{$key}}][measure]" @if (!$ismanager || $objectivesSubmittedby == 3)
                                        {{'disabled'}}
                                            @endif><?= $value['measure']; ?></textarea>
                                </td>
                                <td>
                                    <select class="weight"
                                            name="objectives[{{$key}}][weight]" @if (!$ismanager || $objectivesSubmittedby == 3)
                                        {{'disabled'}}
                                            @endif >
                                        <option value="0">Please select weight</option>
                                        @for ($i = 1; $i <= 40; $i++)
                                            <option value="{{ (2.5*$i) }}" @if ((double)$value['weight'] == (2.5*$i)  )
                                                {{'selected'}}
                                                    @endif> {{2.5*$i}} %
                                            </option>
                                        @endfor
                                    </select>
                                </td>
                                @if ($ismanager && !($objectivesSubmittedby == 3))
                                    <td>
                                        <a class="nav-link" onclick="deleteobjective('objectives-{{$key}}')"><i
                                                    class="fa fa-trash"></i></a>
                                    </td>
                                @endif
                            </tr>
                        @endforeach
                    @else
                        @for ($rows = 0; $rows <= 3; $rows++)
                            <tr id="objectives-{{$rows}}" name="objectives-{{$rows}}">
                                <td>
                                    <textarea type="text" class="form-control" name="objectives[{{$rows}}][objective]"
                                              required @if (!$ismanager || $objectivesSubmittedby == 3)
                                        {{'disabled'}}
                                            @endif></textarea>
                                </td>
                                <td>
                                <textarea type="text" class="form-control"
                                          name="objectives[{{$rows}}][measure]" required @if (!$ismanager || $objectivesSubmittedby == 3)
                                    {{'disabled'}}
                                        @endif></textarea>
                                </td>
                                <td>
                                    <select class="weight" name="objectives[{{$rows}}][weight]"
                                            required @if (!$ismanager || $objectivesSubmittedby == 3)
                                        {{'disabled'}}
                                            @endif>
                                        <option value="0">Please select weight</option>
                                        @for ($i = 1; $i <= 40; $i++)
                                            <option value="{{ (2.5*$i) }}" @if ((double)$value['weight'] == (2.5*$i)  )
                                                {{'selected'}}
                                                    @endif> {{2.5*$i}} %
                                            </option>
                                        @endfor
                                    </select>
                                </td>
                                @if ($ismanager && !($objectivesSubmittedby == 3))
                                    <td>
                                        <a class="nav-link" onclick="deleteobjective('objectives-{{$rows}}')"><i
                                                    class="fa fa-trash"></i></a>
                                    </td>
                                @endif
                            </tr>
                        @endfor
                    @endif
                    </tbody>
                </table>
                <table class="table w-100">
                    <tbody>
                    @if ($ismanager && !($objectivesSubmittedby == 3))
                        <tr>
                            <td scope="col" colspan="3">
                                <div class="text-center">
                                    <a href="" id="emp_add_objectives" class="btn btn-primary">
                                        Add more Objectives
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endif
                    <tr>
                        <th scope="col" class="text-center">
                            <h4>
                                Employee Comments
                            </h4>
                        </th>
                        <th scope="col" colspan="2">
                            <div class="input-group">
                                <div class="input-group mb-3">
                                            <textarea rows="4" cols="200"
                                                      class="form-control"
                                                      name="emp_objectives_comment"
                                                      required  {{'disabled'}} >@if($employeeObjectivesComment)
                                                    <?= nl2br($employeeObjectivesComment->emp_comment)?>
                                                @endif</textarea>
                                </div>
                            </div>
                        </th>
                    </tr>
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
                                                  name="manager_objectives_comment"
                                                  required @if (!$ismanager || $objectivesSubmittedby == 3)
                                            {{'disabled'}}
                                                @endif>@if ($employeeObjectivesComment)
                                                {{$employeeObjectivesComment->admin_comment}}
                                            @endif</textarea>
                                </div>
                            </div>
                        </th>
                    </tr>
                    <tr>
                        <td colspane="2">
                            <label>Have you met the employee and discussed these objectives?</label>
                        </td>
                        <td>
                            <select class="metemp" id="met_employee" name="met_employee"
                                    required @if (!$ismanager || $objectivesSubmittedby == 3)
                                {{'disabled'}}
                                    @endif>
                                <option value="not_selected">Please select</option>
                                <option value="1" <?= isset($employeeObjectivesComment['met_employee']) && $employeeObjectivesComment['met_employee'] == "1"?'selected':''?>>
                                    Yes
                                </option>
                                <option value="0" <?= isset($employeeObjectivesComment['met_employee']) && $employeeObjectivesComment['met_employee'] == "0"?'selected':''?>>
                                    No
                                </option>
                            </select>
                        </td>
                    </tr>
                    </tbody>
                </table>
                @if ($ismanager && !($objectivesSubmittedby == 3))
                    <div class="text-center" style="margin:0 auto">
                        <button id="manager_objectives_submit" name="manager_objectives_submit" type="submit" value="1"
                                class="btn btn-primary">
                            Submit Objectives
                        </button>
                    </div>
                @endif
            </form>
        </div>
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
        // $('#emp_objectives_submit').hide();
        $('#manager_objectives_submit').prop('disabled', true);
        $('#emp_add_objectives').click(function () {
                $('#manager_objectives_submit').prop('disabled', true);
                // $('#manager_objectives_submit').hide();
                let count = $('#objectivesTable tbody').children('tr').length;

                if (count <= 7) {
                    let objectivesHtml = '<tr id="objectives-' + count + '" name="objectives-' + count + '">\n' +
                        '                                    <td>\n' +
                        '                                        <textarea type="text" class="form-control" name="objectives[' + count + '][objective]" required></textarea>\n' +
                        '                                    </td>\n' +
                        '                                    <td>\n' +
                        '                                        <textarea type="text" class="form-control" name="objectives[' + count + '][measure]" required></textarea>\n' +
                        '                                    </td>\n' +
                        '                                    <td>\n' +
                        '                                        <select class="weight" name="objectives[' + count + '][weight]" required>\n' +
                        '                                            <option>Please select weight</option>\n' +
                        '                                            <?php for($i = 1; $i <= 40; $i++){?>\n' +
                        '                                                <option value="<?= 2.5*$i;?>"><?= 2.5*$i;?>%</option>\n' +
                        '                                            <?php } ?>\n' +
                        '                                        </select>\n' +
                        '                                    </td>\n' +
                        '                                    <td>\n' +
                        '                                        <a class="nav-link" onclick=deleteobjective("objectives-' + count + '")><i class="fa fa-trash"></i></a>\n' +
                        '                                    </td>\n' +
                        '                                </tr>';
                    $('#objectivesTable tr:last').after(objectivesHtml);
                    if (count == 7) {
                        $('#emp_add_objectives').hide();
                        return false;
                    }
                    return false;
                }
            }
        );

        $('body').on('change', '.weight, .metemp', function () {
            // $('#manager_objectives_submit').hide();
            $('#manager_objectives_submit').prop('disabled', true);
            let sum = 0;
            $(".weight").each(function (index) {
                sum += parseInt($(this).val());
            });
            let metEmployee = $("#met_employee").val();
            if (sum === 100 && metEmployee == "1") {
                $('#manager_objectives_submit').prop('disabled', false);
                // $('#manager_objectives_submit').show();
            } else {
                // $('#manager_objectives_submit').hide();
                $('#manager_objectives_submit').prop('disabled', true);
            }
        });

        function reinstateForm() {
            let sum = 0;
            $(".weight").each(function (index) {
                sum += parseInt($(this).val());
            });
            let metEmployee = $("#met_employee").val();
            if (sum === 100 && metEmployee == "1") {
                $('#manager_objectives_submit').prop('disabled', false);
                // $('#manager_objectives_submit').show();
            } else {
                $('#manager_objectives_submit').prop('disabled', true);
                // $('#manager_objectives_submit').hide();
            }
        }

        function deleteobjective(index) {
            $('table#objectivesTable tr#' + index).remove();
            reinstateForm();
        }

        $(document).ready(function () {
            reinstateForm();
        });
    </script>
@endpush
