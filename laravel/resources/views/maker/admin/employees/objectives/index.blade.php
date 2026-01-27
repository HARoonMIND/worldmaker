@extends("la.layouts.app")

@section("contentheader_title", "Objectives")

@section("headerElems")
    <button class="btn btn-success btn-sm pull-right"
            data-toggle="modal"
            onclick="openUrl('{{url(config('laraadmin.adminRoute'). '/hr/admin/exportBulkObjective')}}')">
        <i class="fa fa-bullseye" aria-hidden="true"></i>
        {{'Download Bulk Objective'}}
    </button>

    <button class="btn btn-success btn-sm pull-right"
            data-toggle="modal"
            onclick="openUrl('{{url(config('laraadmin.adminRoute'). '/hr/admin/lockObjective')}}')">
        <i class="fa fa-bullseye" aria-hidden="true"></i>
        {{'Lock Objective'}}
    </button>


    <button class="btn btn-success btn-sm pull-right"
            data-toggle="modal"
            onclick="openUrl('{{url(config('laraadmin.adminRoute'). '/hr/admin/importObjective')}}')">
        <i class="fa fa-download" aria-hidden="true"></i>
        {{'Import Objective'}}
    </button>

    <button class="btn btn-success btn-sm pull-right"
            data-toggle="modal"
            onclick="openUrl('{{url(config('laraadmin.adminRoute'). '/hr/admin/exportObjective')}}')">
        <i class="fa fa-file-excel-o" aria-hidden="true"></i>
        {{'Export Objective'}}
    </button>
{{--Create new Route here Send email for Employee Complete Their Objectives--}}
    <button class="btn btn-success btn-sm pull-right"
            data-toggle="modal"
            onclick="openUrl('{{url(config('laraadmin.adminRoute'). '/hr/admin/email-notification-objective-all')}}')">
        <i class="fa fa-file-excel-o" aria-hidden="true"></i>
        {{'Send Notification To Employee'}}
    </button>
@endsection

@section("main-content")
    @include("hr.message")
    <div class="box box-success">
        <!--<div class="box-header"></div>-->
        <div class="box-body">
            <table id="example1" class="table table-bordered">
                <thead>
                <tr class="success">
                    @foreach( $listing_column_label as $col => $label)
                        <th>{{ $label }}</th>
                    @endforeach
                    @if($show_actions)
                        <th><i class="fa fa-unlock"></i>&nbsp;{{'Unlock Objective'}}</th>
                    @endif
                </tr>
                </thead>
                <tbody>

                </tbody>
            </table>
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
                ajax: "{{ url(config('laraadmin.adminRoute') . '/hr/admin/objective_data_ajax') }}",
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

        function setObjective(empCode) {
            window.location.href = '{{url(config('laraadmin.adminRoute') . '/hr/admin/employees/viewObjective')}}' + '/' + empCode;
        }

        function unlockObjective(id, unlockLevel) {
            window.location.href = '{{url(config('laraadmin.adminRoute') . '/hr/admin/unlockObjective')}}' + '/' + id + '/' + unlockLevel;
        }

        function sendEmailPendingObjective(id) {
            window.location.href = '{{url(config('laraadmin.adminRoute') . '/hr/admin/email-notification-objective')}}' + '/' + id ;
        }
    </script>
@endpush
