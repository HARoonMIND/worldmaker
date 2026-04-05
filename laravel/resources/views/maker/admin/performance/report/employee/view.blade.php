@extends("la.layouts.app")

@section("contentheader_title", "Performance")

@section("main-content")
    @include("maker.message")
    <div class="box box-success">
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

                    <tr>
                        <th>Final Rating</th>
                        <td>{{$overall_rating}}</td>

                    </tr>
                    </tbody>
                </table>
            </div>
            <form id="performanceForm"
                  @if($is_manager_submit)
                      action="{{url(config('laraadmin.adminRoute') . '/hr/student/employeePerformanceSubmit')}}"
                  @else
                      action="{{url(config('laraadmin.adminRoute') . '/hr/employee/performanceSubmit')}}"
                  @endif
                  method="POST"
                  autocomplete="off">
                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                @if($is_manager_submit)
                    <input type="hidden" name="emp_id" value="{{$employee->id}}">
                    @if($closing_date_id)
                        <input type="hidden" name="closing_date_id" value="{{$closing_date_id}}">
                    @endif
                @endif
                <legend>Behavioral competencies</legend>
                @foreach($performancearray as $key => $performance)
                    @if($performance['key'] == 'objectives')
                        <legend> Objectives</legend>
                    @endif
                    <div class="table-wrapper">
                        <table class="table w-100">
                            <tbody style="background-color: #f7f7f7; color: #696969">
                            <tr>
                                @if($performance['key'] == 'objectives')
                                    <th scope="col">{{1}}</th>
                                @else
                                    <th scope="col">{{$key+1}}</th>
                                @endif
                                <th scope="col">
                                    @if($performance['key'] == 'objectives')
                                        <button class="btn btn-primary"
                                                style="min-width: 350px; max-width: 350px"
                                                type="button">
                                            {{$performance['heading']}}
                                        </button>
                                    @else
                                        <button class="btn btn-primary"
                                                style="min-width: 350px; max-width: 350px"
                                                type="button"
                                                data-toggle="collapse"
                                                data-target="#collapse-{{$performance['key']}}"
                                                aria-expanded="false"
                                                aria-controls="collapse-{{$performance['key']}}">
                                            {{$performance['heading']}}
                                        </button>
                                    @endif
                                </th>
                                <th scope="col" colspan="2">
                                    <div class="input-group float-right" style="min-width: 350px; max-width: 350px">
                                        <div class="input-group-prepend">
                                            <label class="input-group-text"
                                                   for="{{$performance['key']}}-end-year-addon">End Year
                                                Rating(1-5)</label>
                                        </div>
                                        @if($performance['key'] == 'objectives')
                                            <input type="text"
                                                   class="form-control emp-rating-field"
                                                   value="{{$performance['end_year_rating']}}"
                                                   aria-label="goals-avg"
                                                   aria-describedby="goals-avg-addon"
                                                   {{$disabled}}
                                                   name="{{'performance'.'['.$performance['key'].'][end_year_rating]'}}"
                                                   readonly/>
                                        @else
                                            <select class="custom-select top-ratings emp-rating-field"
                                                    name="{{'performance'.'['.$performance['key'].'][end_year_rating]'}}"
                                                    @if(!$is_manager_submit)
                                                        required
                                                    @endif
                                                    {{$disabled}}
                                            >
                                                <option value="" selected="">Choose...</option>
                                                @for($i = 1; $i <= 5; $i++)
                                                    <option value="{{$i}}" @if ($performance['end_year_rating'] == $i)
                                                        {{'selected'}}
                                                            @endif>{{$i}}</option>
                                                @endfor
                                            </select>
                                        @endif
                                    </div>
                                </th>
                                @if($is_manager_submit)
                                    <th scope="col" colspan="2">
                                        <div class="input-group float-right" style="min-width: 350px; max-width: 350px">
                                            <div class="input-group-prepend">
                                                <label class="input-group-text"
                                                       for="{{$performance['key']}}-end-year-addon">Final Year
                                                    Rating(1-5)</label>
                                            </div>
                                            @if($performance['key'] == 'objectives')
                                                <input type="text"
                                                       class="form-control"
                                                       value="{{$performance['final_year_rating']}}"
                                                       aria-label="goals-avg"
                                                       aria-describedby="goals-avg-addon"
                                                       {{$manager_disable}}
                                                       name="{{'performance'.'['.$performance['key'].'][final_year_rating]'}}"
                                                       readonly/>
                                            @else
                                                <select class="custom-select top-ratings"
                                                        name="{{'performance'.'['.$performance['key'].'][final_year_rating]'}}"
                                                        required
                                                        {{$manager_disable}}
                                                >
                                                    <option value="" selected="">Choose...</option>
                                                    @for($i = 1; $i <= 5; $i++)
                                                        <option value="{{$i}}" @if ($performance['final_year_rating'] == $i)
                                                            {{'selected'}}
                                                                @endif>{{$i}}</option>
                                                    @endfor
                                                </select>
                                            @endif
                                        </div>
                                    </th>
                                @endif
                            </tr>
                            </tbody>
                        </table>
                    </div>
                    <div id="collapse-{{$performance['key']}}"
                         @if($performance['key'] != 'objectives')
                             class="collapse"
                            @endif
                    >
                        <div class="table-wrapper">
                            <table class="table w-100">
                                <tbody>
                                @foreach($performance['points'] as $pos => $posValue)
                                    <tr>
                                        <th scope="row">{{$posValue['serial']}}</th>
                                        <td style="width: 100%; white-space: unset;">
                                            @if(isset($posValue['measure']) && isset($posValue['weight']))
                                                <p>{{$posValue['eval_point']}}</br>
                                                    <span>{{$posValue['measure']." - ".$posValue['weight']}}</span>
                                                </p>
                                            @else
                                                <p>{{$posValue['eval_point']}}</p>
                                            @endif
                                        </td>
                                        @if($performance['key'] == 'objectives')
                                            <td class="w-100" style="padding-right: 0">
                                                <div class="input-group float-right"
                                                     style="min-width: 350px; max-width: 350px">
                                                    <div class="input-group-prepend">
                                                        <label class="input-group-text"
                                                               for="{{$performance['key']."-".$pos."-end-year-addon"}}">
                                                            End Year Rating(1-5)
                                                        </label>
                                                    </div>
                                                    <select class="custom-select objective-rating emp-rating-field"
                                                            name="{{'performance'.'['.$performance['key'].'][points]['.$posValue['objective_id'].'][end_year_rating]'}}"
                                                            @if(!$is_manager_submit)
                                                                required
                                                            @endif
                                                            data-weight="{{$posValue['weight']}}"
                                                            {{$disabled}}
                                                    >
                                                        <option value="" selected="">Choose...</option>
                                                        @for($i = 1; $i <= 5; $i++)
                                                            <option value="{{$i}}" @if ($posValue['end_year_rating'] && $posValue['end_year_rating'] == $i)
                                                                {{'selected'}}
                                                                    @endif>{{$i}}</option>
                                                        @endfor
                                                    </select>
                                                </div>
                                            </td>
                                            @if($is_manager_submit)
                                                <td class="w-100" style="padding-right: 0">
                                                    <div class="input-group float-right"
                                                         style="min-width: 350px; max-width: 350px">
                                                        <div class="input-group-prepend">
                                                            <label class="input-group-text"
                                                                   for="{{$performance['key']."-".$pos."-end-year-addon"}}">
                                                                Final Year Rating(1-5)
                                                            </label>
                                                        </div>
                                                        <select class="custom-select final-objective-rating"
                                                                name="{{'performance'.'['.$performance['key'].'][points]['.$posValue['objective_id'].'][final_year_rating]'}}"
                                                                required
                                                                data-weight="{{$posValue['weight']}}"
                                                                {{$manager_disable}}
                                                        >
                                                            <option value="" selected="">Choose...</option>
                                                            @for($i = 1; $i <= 5; $i++)
                                                                <option value="{{$i}}" @if ($posValue['final_year_rating'] && $posValue['final_year_rating'] == $i)
                                                                    {{'selected'}}
                                                                        @endif>{{$i}}</option>
                                                            @endfor
                                                        </select>
                                                    </div>
                                                </td>
                                            @endif
                                        @endif
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endforeach
                <div class="table-wrapper">
                    <table class="table w-100">
                        <tbody style="background-color: #f7f7f7; color: #696969">
                        <tr>
                            <th scope="col" class="text-center">
                                <h4>
                                    @if($is_manager_submit)
                                        employee Comments
                                    @else
                                        Comments
                                    @endif

                                </h4>
                            </th>
                            <th scope="col">
                                <div class="input-group float-right" style="min-width: 500px; max-width: 500px">
                                    <div class="input-group mb-3">
                                        <textarea rows="4"
                                                  cols="200"
                                                  class="form-control"
                                                  id="empcomment"
                                                  name="emp_comment"
                                                  aria-describedby="employeecomment"
                                                  @if(!$is_manager_submit)
                                                      required
                                                  @endif
                                                {{$disabled}}
                                                >@if($emp_comment)
                                                {{$emp_comment}}
                                            @endif</textarea>
                                    </div>
                                </div>
                            </th>
                        </tr>
                        @if($is_manager_submit)
                            <tr>
                                <th scope="col" class="text-center">
                                    <h4>
                                        Manager Comments
                                    </h4>
                                </th>
                                <th scope="col">
                                    <div class="input-group float-right" style="min-width: 500px; max-width: 500px">
                                        <div class="input-group mb-3">
                                            <textarea rows="4"
                                                      cols="200"
                                                      class="form-control"
                                                      id="empcomment"
                                                      name="admin_comment"
                                                      aria-describedby="employeecomment"
                                                      required
                                                      {{$manager_disable}}
                                                    >@if($admin_comment)
                                                    {{$admin_comment}}
                                                @endif</textarea>
                                        </div>
                                    </div>
                                </th>
                            </tr>
                        @endif
                        </tbody>
                    </table>
                    @if($is_manager_submit)
                        <table class="table w-100">
                            <tbody style="background-color: #f7f7f7; color: #696969">
                            <tr>
                                <th scope="col">
                                    <div class="input-group ">
                                        <div class="input-group mb-1">
                                            <div class="row w-100">
                                                <div class="col-12 mb-2">
                                                    <div class="input-group-prepend">
                                                        <label class="input-group-text" for="suggestion">Training
                                                            needs</label>
                                                        <select class="custom-select"
                                                                name="suggestion"
                                                                required
                                                                {{$manager_disable}}
                                                        >
                                                            <option value="">Choose..</option>
                                                            @foreach($suggestion_options as $value => $label)
                                                                <option value="{{$value}}"
                                                                        @if($value == $suggestion)
                                                                            selected
                                                                        @endif
                                                                >{{$label}}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                                <div id="other-comment-div"
                                                     class="col-12"
                                                     @if($suggestion != 'others')
                                                         style="display: none;"
                                                        @endif
                                                >
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text">Suggestion</span>
                                                        <textarea rows="4"
                                                                  cols="50"
                                                                  class="form-control"
                                                                  name="other"
                                                                  required
                                                                  {{$manager_disable}}
                                                                  aria-describedby="other-comment">{{$others}}</textarea>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </th>
                            </tr>
                            </tbody>
                        </table>
                </div>
                @endif
                @if($is_manager_submit)
                    @if(!$manager_disable)
                        <div class="text-center" style="margin:0 auto">
                            <button id="formsubmitbutton" name="admin_submit" type="button" class="btn btn-primary">
                                Submit
                            </button>
                        </div>
                    @endif
                @else
                    @if(!$disabled)
                        <div class="text-center" style="margin:0 auto">
                            <button id="formsubmitbutton" name="emp_submit" type="button" class="btn btn-primary">Submit
                            </button>
                        </div>
                    @endif
                @endif
            </form>
        </div>
    </div>

@endsection

@push('styles')
    <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/morris.js/0.5.1/morris.css">
    @if($is_manager_submit)
        <style>
            .emp-rating-field {
                pointer-events: none;
            }
        </style>
    @endif
@endpush

@push('scripts')
    <script>
        $('#formsubmitbutton').on('click', function () {
            if ($('#performanceForm').valid()) {
                $('#performanceForm').submit();
            }
        });
        $('.objective-rating').on('change', function () {
            var finalObjectiveRating = 0;
            $(".objective-rating").each(function (index) {
                if ($(this).val()) {
                    var weight = parseFloat($(this).data('weight'));
                    var percentage = (weight / 100);
                    finalObjectiveRating += parseFloat($(this).val()) * percentage;
                }
            });
            $('input[name="performance[objectives][end_year_rating]"]').val(Math.round(finalObjectiveRating));
        });
        $('.final-objective-rating').on('change', function () {
            var finalObjectiveRating = 0;
            $(".final-objective-rating").each(function (index) {
                if ($(this).val()) {
                    var weight = parseFloat($(this).data('weight'));
                    var percentage = (weight / 100);
                    finalObjectiveRating += parseFloat($(this).val()) * percentage;
                }
            });
            $('input[name="performance[objectives][final_year_rating]"]').val(Math.round(finalObjectiveRating));
        });
        $('select[name="suggestion"]').on('change', function () {
            if ($(this).val() == 'others') {
                $('#other-comment-div').show();
            } else {
                $('#other-comment-div').hide();
            }
        });
    </script>
@endpush
