@extends('la.layouts.auth')

@section('htmlheader_title')
    Reset Password
@endsection
@section('content')
    <body class="hold-transition login-page">
    @include("maker.message")
    <div class="login-box">
        <div class="login-box-body">
            <form action="{{ url('/hr/student/resetPasswordSubmit') }}" method="post">
                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                <input type="hidden" name="token" value="{{$token}}">
                <div class="form-group has-feedback">
                    <input type="password" required class="form-control" placeholder="Enter New Password"
                           name="new_password"/>
                    <span class="glyphicon glyphicon-lock form-control-feedback"></span>
                </div>
                <div class="form-group has-feedback">
                    <input type="password" required class="form-control" placeholder="Confirm Password"
                           name="confirm_password"/>
                    <span class="glyphicon glyphicon-lock form-control-feedback"></span>
                </div>
                <div class="row">
                    <div class="col-xs-12 pull-right">
                        <button type="submit" class="btn btn-primary btn-block btn-flat">Submit</button>
                    </div><!-- /.col -->
                </div>
            </form>

            @include('auth.partials.social_login')
        </div><!-- /.login-box-body -->

    </div><!-- /.login-box -->

    @include('la.layouts.partials.scripts_auth')

    <script>
        $(function () {
            $('input').iCheck({
                checkboxClass: 'icheckbox_square-blue',
                radioClass: 'iradio_square-blue',
                increaseArea: '20%' // optional
            });
        });
    </script>
    </body>

@endsection
