@extends("la.layouts.app")

@section("contentheader_title", "Employees")

@section("headerElems")
    <button class="btn btn-success btn-sm pull-right"
            data-toggle="modal"
            onclick="openUrl('{{url(config('laraadmin.adminRoute'). '/hr/admin/exportEmployee')}}')">
        <i class="fa fa-file-excel-o" aria-hidden="true"></i>
        {{'Export Employee'}}
    </button>
    <button class="btn btn-success btn-sm pull-right"
            data-toggle="modal"
            onclick="openUrl('{{url(config('laraadmin.adminRoute'). '/hr/admin/importEmployee')}}')">
        <i class="fa fa-download" aria-hidden="true"></i>
        {{'Import Employee'}}
    </button>
    <button class="btn btn-success btn-sm pull-right"
            data-toggle="modal"
            onclick="openUrl('{{url(config('laraadmin.adminRoute'). '/hr/admin/addEmployee')}}')">
        <i class="fa fa-plus-square" aria-hidden="true"></i>
        {{'Add New Employee'}}
    </button>
    <button class="btn btn-success btn-sm pull-right"
            data-toggle="modal"
            onclick="openUrl('{{url(config('laraadmin.adminRoute'). '/hr/admin/employee/assign-manager')}}')">
        <i class="fa fa-plus-square" aria-hidden="true"></i>
        {{' Assign Manager'}}
    </button>

@endsection

@section("main-content")
    @include("hr.message")
    <div class="box box-success">
        <!--<div class="box-header"></div>-->
        <div class="box-body">
            <div class="table-wrap">
                <table id="example1" class="table table-bordered">
                    <thead>
                    <tr class="success">
                        @foreach( $listing_column_label as $col => $label)
                            <th>{{ $label }}</th>
                        @endforeach
                        @if($show_actions)
                            <th>Actions</th>
                        @endif
                    </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

@endsection

@push('styles')
    <link rel="stylesheet" type="text/css" href="{{ asset('la-assets/plugins/datatables/datatables.min.css') }}"/>
    <style>
        .btn.btn-success.btn-sm.pull-right {
            margin-left: 5px;
        }
    </style>
@endpush

@push('scripts')
    <script src="{{ asset('la-assets/plugins/datatables/datatables.min.js') }}"></script>
    <script>
        $(function () {
            $("#example1").DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ url(config('laraadmin.adminRoute') . '/hr/admin/employee_data_ajax') }}",
                language: {
                    lengthMenu: "_MENU_",
                    search: "_INPUT_",
                    searchPlaceholder: "Search"
                },
                @if($show_actions)
                columnDefs: [{orderable: false, targets: [-1]}],
                @endif
            });
            $("#user-add-form").validate({});
        });

        function openUrl($url) {
            window.location.href = $url;
        }

        function deleteUser($id) {
            window.location.href = '{{url(config('laraadmin.adminRoute') . '/hr/admin/deleteEmployee')}}' + '/' + $id;
        }

        function passwordUser($id) {
            window.location.href = '{{url(config('laraadmin.adminRoute') . '/hr/admin/passwordEmployee')}}' + '/' + $id;
        }

        function viewResponse(empCode) {
            window.location.href = '{{url(config('laraadmin.adminRoute') . '/hr/admin/employees/viewPerformance')}}' + '/' + empCode;
        }

        function setObjective(empCode) {
            window.location.href = '{{url(config('laraadmin.adminRoute') . '/hr/admin/employees/viewObjective')}}' + '/' + empCode;
        }

        function unlockObjective(id, unlockLevel) {
            window.location.href = '{{url(config('laraadmin.adminRoute') . '/hr/admin/unlockObjective')}}' + '/' + id + '/' + unlockLevel;
        }
    </script>
@endpush
