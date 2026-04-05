@extends("la.layouts.app")

@section("contentheader_title", "Appeal - " . $employee->name . ' ( ' . $employee->emp_code . ' ) ')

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
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <tbody>
                <tr>
                    <th style="width:10%">Comment</th>

                    <td><?= nl2br($appeal_data->employee_comment); ?></td>
                </tr>
                </tbody>
            </table>

			<?php if ($appeal_data->is_resolved === 0): ?>
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <tbody>
                <tr>
                    <th style="width:10%">Admin Comment</th>
                    <td>
                        <form id="appeal_form"
                              action="{{url(config('laraadmin.adminRoute') . '/hr/admin/observation/appealResponseSubmit')}}"
                              method="post" autocomplete="off" style="
                            display: inline-block;
                            float: left;
                            padding-right: 15px;">


                            <input type="hidden" name="_token" value="{{ csrf_token() }}">

                            <input type="hidden" name="employee_id" value="{{$employee->id}}">
                            <input type="hidden" name="appeal_id" value="{{$appeal_data->id}}">
                            <input type="hidden" name="action" value="accept">
                            <textarea name="admin_comment" required></textarea>


                </tr>
                <tr>
                    <td colspan="2">
                        <button type="submit" class="btn btn-primary"
                                style="width: 100px !important;background-color:green" value="accept">Accept
                        </button>
                        <button type="submit" class="btn btn-primary"
                                style="width: 100px !important;background-color:red" value="reject">Reject
                        </button>
                    </td>
                </tr>
                </form>
                </tbody>
            </table>
			<?php endif; ?>

        </div>
    </div>

@endsection


@push('scripts')
    <script>
        $("form").on("click", "button", function (e) {
            if ($(this).val() == 'accept') {
                $('input[name=action]').val('accept');
            } else {
                $('input[name=action]').val('reject');
            }
        });

    </script>
@endpush