@extends("hr.layouts.app")

@section("contentheader_title", "Assigned Employees")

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
                ajax: "{{ url('/hr/employee/employee_data_ajax') }}",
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

        function viewResponse(id) {
            window.location.href = '{{url('/hr/employee/viewPerformance')}}' + '/' + id;
        }

        function viewSnapshot(id) {
            window.location.href = '{{url('/hr/employee/viewSnapshot')}}' + '/' + id;
        }

        function setObjective(id) {
            window.location.href = '{{url('/hr/employee/viewObjective')}}' + '/' + id;
        }

        function setObservation(id) {
            window.location.href = '{{url('/hr/employee/viewObservation')}}' + '/' + id;
        }
    </script>
@endpush
