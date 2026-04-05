@extends("maker.layouts.app")

@section("contentheader_title")
    {{'Change Password'}}
@endsection

@section("main-content")

    @include("maker.message")
    <div class="box">
        <div class="box-header">
        </div>
        <div class="box-body">
            <div class="row">
                <div class="col-md-8 col-md-offset-2">
                    <form method="POST" autocomplete="off" action="{{url('/hr/student/changePasswordSubmit')}}"
                          accept-charset="UTF-8">
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                        <div class="form-group">
                            <label for="password" class="form-control-label">Old Password</label>
                            <input type="password"
                                   id="old_password"
                                   placeholder="Enter Old Password"
                                   class="form-control"
                                   name="old_password"
                                   value=""
                                   required="">
                        </div>
                        <div class="form-group">
                            <label for="password" class="form-control-label">New Password</label>
                            <input type="password"
                                   id="new_password"
                                   placeholder="Enter New Password"
                                   class="form-control"
                                   name="new_password"
                                   value=""
                                   required="">
                        </div>
                        <div class="form-group">
                            <label for="password" class="form-control-label">Confirm Password</label>
                            <input type="password"
                                   id="confirm_password"
                                   placeholder="Confirm Password"
                                   class="form-control"
                                   name="confirm_password"
                                   value=""
                                   required="">
                        </div>
                        <br>
                        <div class="form-group">
                            {!! Form::submit( 'Submit', ['class'=>'btn btn-success']) !!}
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

