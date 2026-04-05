@extends("la.layouts.app")

@section("contentheader_title")
    @if(isset($closingDate))
        {{'Edit Date'}}
    @else
        {{'Add New Date'}}
    @endif
@endsection

@section("main-content")

    @include("maker.message")
    <div class="box">
        <div class="box-header">
        </div>
        <div class="box-body">
            <div class="row">
                <div class="col-md-8 col-md-offset-2">
                    <form method="POST" autocomplete="off"
                          action="{{url(config('laraadmin.adminRoute') . '/hr/admin/observation/closingDateSubmit')}}"
                          id='user-add-form' accept-charset="UTF-8">
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                        <div class="form-group">
                            <label for="name" class="form-control-label">Closing date</label>
                            <input type="date"
                                   class="form-control"
                                   name="closing_date"
                                   @if(isset($closingDate))
                                       value="{{$closingDate->closing_date}}"
                                   @else
                                       value=""
                                   @endif
                                   placeholder="Enter Hiring Date"
                                   required="">
                        </div>
                        @if(isset($closingDate))
                            <input type="hidden" name="id" value="{{$closingDate->id}}">
                        @endif
                        <div class="form-group">
                            {!! Form::submit( 'Submit', ['class'=>'btn btn-success']) !!}
                            <button class="btn btn-default pull-right"><a
                                        href="{{ url(config('laraadmin.adminRoute') . '/hr/admin/observationClosingDates') }}">Cancel</a>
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
    </script>
@endpush
