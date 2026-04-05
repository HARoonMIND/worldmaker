@extends("la.layouts.app")

@section("contentheader_title", "Snapshot Closing Dates")

@section("headerElems")
    <button class="btn btn-success btn-sm pull-right" data-toggle="modal" onclick="addUser()">
        <i class="fa fa-plus-square" aria-hidden="true"></i>
        Add New Closing Date
    </button>
    <button class="btn btn-success notify-mnagers btn-sm pull-right" data-toggle="modal"
            onclick="sendEmailToManagers()">
        <i class="fa fa-envelope" aria-hidden="true"></i>
        Notify Managers
    </button>
@endsection

@section("main-content")
    @include("maker.message")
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
                        <th>Extend Date</th>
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
        .btn.btn-success.notify-mnagers.btn-sm.pull-right {
            margin-right: 5px;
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
                ajax: "{{ url(config('laraadmin.adminRoute') . '/hr/admin/snapshot_closing_date_data_ajax') }}",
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

        function addUser() {
            window.location.href = '{{url(config('laraadmin.adminRoute'). '/hr/admin/snapshot/addDate')}}';
        }

        function sendEmailToManagers() {
            window.location.href = '{{url(config('laraadmin.adminRoute'). '/hr/admin/snapshot/sendEmailToManagers')}}';
        }


    </script>
@endpush