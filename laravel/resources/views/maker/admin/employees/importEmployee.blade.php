@extends("la.layouts.app")

@section("contentheader_title")
    {{'Import Employee'}}
@endsection

@section("headerElems")
    <button class="btn btn-success btn-sm pull-right" data-toggle="modal"
            onclick="openUrl('{{url(config('laraadmin.adminRoute'). '/hr/admin/employee/downloadSample')}}')">
        <i class="fa fa-download" aria-hidden="true"></i>
        {{'Download Sample File'}}
    </button>
@endsection

@section("main-content")
    @include("hr.message")
    <div class="box">
        <div class="box-header">
        </div>
        <div class="box-body">
            <div class="row">
                <div class="col-md-8 col-md-offset-2">
                    <form method="POST"
                          autocomplete="off"
                          action="{{url(config('laraadmin.adminRoute') . '/hr/admin/importEmployeeSubmit')}}"
                          id='user-add-form'
                          accept-charset="UTF-8"
                          enctype="multipart/form-data"
                    >
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                        <div class="form-group">
                            <label for="name" class="form-control-label">{{'Select File'}}</label>
                            <input type="file"
                                   class="form-control"
                                   name="import_file"
                                   placeholder="Select File"
                                   accept=".csv"
                                   required="">
                        </div>
                        <br>
                        <div class="form-group">
                            {!! Form::submit( 'Submit', ['class'=>'btn btn-success']) !!}
                            <button class="btn btn-default pull-right"><a
                                        href="{{ url(config('laraadmin.adminRoute') . '/hr/admin/employees') }}">Cancel</a>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
    <script>
        $(function () {
            $("#user-add-form").validate({});
        });

        function openUrl($url) {
            window.location.href = $url;
        }
    </script>
@endpush
