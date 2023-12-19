@extends('la.layouts.auth')

@section('htmlheader_title')
    Forgot Password
@endsection

@section('content')
    <body class="hold-transition login-page">
    @include("hr.message")
    <div class="login-box">
        <div class="login-box-body">
            <p class="login-box-msg"><img src="https://img0cf.b8cdn.com/images/logo/14/1853414_20161121130049.png"
                                          alt="Blue Group"></p>
            <p>Enter your registered email address to reset password.</p>
            <form action="{{ url('/hr/employee/forgotPasswordSubmit') }}" method="post">
                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                <div class="form-group has-feedback">
                    <input type="email" required class="form-control" placeholder="Enter Email Address" name="email"/>
                    <span class="glyphicon glyphicon-envelope form-control-feedback"></span>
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
