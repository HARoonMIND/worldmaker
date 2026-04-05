@extends("la.layouts.app")

@section("contentheader_title", "Survey Report")

@section("headerElems")
    <button class="btn btn-success btn-sm pull-right" data-toggle="modal" onclick="lockSurvey()"><i class="fa fa-lock"
                                                                                                    aria-hidden="true"></i>
        Lock Survey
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
                ajax: "{{ url(config('laraadmin.adminRoute') . '/hr/admin/survey_report_data_ajax') }}",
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

        function lockSurvey() {
            window.location.href = '{{url(config('laraadmin.adminRoute'). '/hr/admin/survey/report/lock')}}';
        }
    </script>
@endpush