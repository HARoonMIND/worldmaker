@extends("maker.layouts.app")

@section("contentheader_title", "Old Performance Report")

@section("main-content")
    @include("maker.message")
    <div class="box box-success">
        <!--<div class="box-header"></div>-->
        <div class="box-body">
            <table id="example1" class="table table-bordered">
                <thead>
                <tr class="success">
                    @foreach( $performance_report_listing_column_label as $col => $label)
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


            var ajaxUrl = "{{ url(config('laraadmin.route') . '/hr/student/old_performance_report_data_ajax') }}";
            <?php if(isset($_GET['id'])):?>
            var ajaxUrl = "{{ url(config('laraadmin.route') . '/hr/student/old_performance_report_data_ajax') }}?id={{$_GET['id']}}";
            <?php endif;?>


            $("#example1").DataTable({
                processing: true,
                serverSide: true,
                ajax: ajaxUrl,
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
