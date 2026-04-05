@extends("maker.layouts.app")

@section("contentheader_title")
    {{'Final Results'}}
@endsection

@section("main-content")
    @include("maker.message")
    <div class="box">
        <div class="box-header">
        </div>
        <div class="box-body">
            <div class="table-responsive">
                <table class="table table-bordered text-center">
                    <tbody>
                    <tr>
                        <th>Student Id</th>
                        <td>{{$employee->emp_code}}</td>
                        <th>Name</th>
                        <td>{{$employee->name}}</td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td>{{$employee->email}}</td>
                        <th>Job Title</th>
                        <td>{{$employee->job_title}}</td>
                    </tr>
                    <tr>
                        <th>Hiring Date</th>
                        <td>{{$employee->date_hire}}</td>
                        <th>Work Location</th>
                        <td>{{$employee->work_location}}</td>
                    </tr>
                    <tr>
                        <th>Company/BU</th>
                        <td>{{$employee->company_bu}}</td>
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
            <div class="evaluation-wrapper HELLO">
                <table class="table appeal-ack-table text-center w-100">
                    <tr>
                        <th colspan="2">2024 End-Year Evaluation Final Rating</th>
                    </tr>
                    <tr>
                        <td style="border-right:1px solid #ccc; vertical-align:middle; font-size:50px; font-weight:bold">
                            @if(!in_array($employee->emp_code, $not_applicable_employees))
                                @if($evaluation_data && $evaluation_data->final_rating)
                                    {{(int)$evaluation_data->final_rating}}
                                @else
                                    {{0}}
                                @endif
                            @else
                                {{'N/A'}}
                            @endif
                        </td>
                        <td style="text-align:left">
                            @if(!in_array($employee->emp_code, $not_applicable_employees))
                                @if($evaluation_data && $evaluation_data->final_rating && $evaluation_data->final_rating > 0)
                                    <?= nl2br($description[(int)$evaluation_data->final_rating]); ?>
                                @else
                                    {{''}}
                                @endif
                            @else
                                <?= nl2br($description['N/A']); ?>
                            @endif
                        </td>
                    </tr>
                    @if(!in_array($employee->emp_code, $not_applicable_employees))
                        @if(!($evaluation_data && in_array($evaluation_data->appeal_ack, [1,2])))
                            <tr>
                                <td>
                                    <button class="btn btn-primary acknowledge-button"
                                            onclick="acknowledgeSubmit()">Accept
                                    </button>
                                </td>
                                <td>
                                    <button class="btn btn-primary" onclick="appealClick()">Appeal</button>
                                </td>
                            </tr>
                        @endif
                    @endif
                </table>
                <form id="appeal-form"
                      action="{{url('/hr/student/appealSubmit')}}"
                      method="POST"
                      enctype="multipart/form-data"
                      autocomplete="off"
                      style="display: none;">
                    <table class="table apeal-form-table w-100">
                        <tr>
                            <td colspan="2">
                                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                <textarea placeholder="Write your appeal here." required name="appeal_comment"
                                          rows="5"></textarea>
                            </td>
                        </tr>
                        <tr>
                            <td><input type="file" name="document[]" multiple/></td>
                            <td>
                                <button class="btn btn-primary appeal-submit" type="button">Submit</button>
                            </td>
                        </tr>
                    </table>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .evaluation-wrapper {
            display: block;
            padding: 50px;
            border: 1px solid #ccc;
            background-color: #e5e5e5;
        }

        .evaluation-wrapper table th {
            border: none;
        }

        .evaluation-wrapper table {
            background-color: unset;
        }

        textarea {
            width: 100%;
        }
    </style>
@endpush

@push('scripts')
    <script>
        function appealClick() {
            $('#appeal-form').toggle();
        }

        $('.appeal-submit').on('click', function () {
            if ($('#appeal-form').valid()) {
                if ($('#appeal-form').find('textarea').val()) {
                    $('#appeal-form').submit();
                }
            }
        });

        function acknowledgeSubmit() {
            $('.acknowledge-button').attr('disabled', true);
            window.location.href = '{{url('/hr/student/acknowledgeSubmit')}}';
        }
    </script>
@endpush
