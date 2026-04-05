@extends("la.layouts.app")

@section("contentheader_title")
    @if(isset($corporateObjectives))
        {{$corporateObjectives->bsc_objective}}
    @else
        {{'Edit Corporate Objectives'}}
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
                          action="{{url(config('laraadmin.adminRoute') . '/hr/admin/corporate-obj/submit/')}}"
                          id='user-add-form' accept-charset="UTF-8">
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">

                        <div class="form-group">
                            <label for="name" class="form-control-label">BSC Objective</label>
                            <input type="text"
                                   class="form-control"
                                   name="bsc_objective"
                                   @if(isset($corporateObjectives))
                                       value="{{$corporateObjectives->bsc_objective}}"
                                   @else
                                       value=""
                                   @endif
                                   placeholder="Enter BSC Objective "
                                   required="">
                        </div>
                        <div class="form-group">
                            <label for="objective" class="form-control-label">Objective</label>
                            <input type="text"
                                   class="form-control"
                                   name="objective"
                                   @if(isset($corporateObjectives))
                                       value="{{$corporateObjectives->objective}}"
                                   @else
                                       value=""
                                   @endif
                                   placeholder="Enter Objective "
                                   required="">
                        </div>
                        <div class="form-group">
                            <label for="goal" class="form-control-label">Goal</label>
                            <input type="text"
                                   class="form-control"
                                   name="goal"
                                   @if(isset($corporateObjectives))
                                       value="{{$corporateObjectives->goal}}"
                                   @else
                                       value=""
                                   @endif
                                   placeholder="Enter Job Title"
                                   required="">
                        </div>
                        <div class="form-group">
                            <label for="measure" class="form-control-label">measure</label>
                            <input type="text"
                                   class="form-control"
                                   name="measure"
                                   @if(isset($corporateObjectives))
                                       value="{{$corporateObjectives->measure}}"
                                   @else
                                       value=""
                                   @endif
                                   placeholder="Enter Measure"
                                   required="">
                        </div>


                        @if(isset($corporateObjectives))
                            <input type="hidden" name="id" value="{{$corporateObjectives->objective_id}}">
                        @endif
                        <br>
                        <div class="form-group">
                            {!! Form::submit( 'Submit', ['class'=>'btn btn-success']) !!}
                            <button class="btn btn-default pull-right"><a
                                        href="{{ url(config('laraadmin.adminRoute') . '/hr/admin/corporate-objectives') }}">Cancel</a>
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
