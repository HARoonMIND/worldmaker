@extends("maker.layouts.app")

@section("contentheader_title", "Corporate Objectives")

@section("headerElems")
    {{-- <button class="btn btn-success btn-sm pull-right"
             data-toggle="modal"
             onclick="openUrl('{{url(config('laraadmin.adminRoute'). '/hr/admin/exportCorporateObjectives')}}')">
         <i class="fa fa-file-excel-o" aria-hidden="true"></i>
         {{'Export Corporate Objective'}}
     </button>
     <button class="btn btn-success btn-sm pull-right"
             data-toggle="modal"
             onclick="openUrl('{{url(config('laraadmin.adminRoute'). '/hr/admin/corporate-obj/import')}}')">
         <i class="fa fa-download" aria-hidden="true"></i>
         {{'Import Corporate Objective'}}
     </button>

     <button class="btn btn-success btn-sm pull-right"
             data-toggle="modal"
             onclick="openUrl('{{url(config('laraadmin.adminRoute'). '/hr/admin/corporate-obj/assignEmployee')}}')">
         <i class="fa fa-plus-square" aria-hidden="true"></i>
         {{'Assign to Manager'}}
     </button>--}}
@endsection

@section("main-content")
    @include("maker.message")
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
                ajax: "{{ url( 'hr/student/corporate_obj_data_ajax') }}",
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


    </script>
@endpush
