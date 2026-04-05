@extends("la.layouts.app")

@section("contentheader_title", "Users")

@section("headerElems")
    <button class="btn btn-success btn-sm pull-right" data-toggle="modal" onclick="addUser()">
        <i class="fa fa-plus-square" aria-hidden="true"></i>
        Add New User
    </button>
@endsection

@section("main-content")

    @if (count($errors) > 0)
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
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
                        <th>Actions</th>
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
@endpush

@push('scripts')
    <script src="{{ asset('la-assets/plugins/datatables/datatables.min.js') }}"></script>
    <script>
        $(function () {
            $("#example1").DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ url(config('laraadmin.adminRoute') . '/hr/admin/user_data_ajax') }}",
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
            window.location.href = '{{url(config('laraadmin.adminRoute'). '/hr/admin/addUser')}}';
        }

        function deleteUser($id) {
            window.location.href = '{{url(config('laraadmin.adminRoute'). '/hr/admin/deleteUser')}}' + '/' + $id;
        }
    </script>
@endpush