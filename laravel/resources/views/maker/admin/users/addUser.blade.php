@extends("la.layouts.app")

@section("contentheader_title")
    @if(isset($user))
        {{$user->username}}
    @else
        {{'Add New User'}}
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
                          action="{{url(config('laraadmin.adminRoute') . '/hr/admin/userSubmit')}}" id='user-add-form'
                          accept-charset="UTF-8">
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                        <div class="form-group">
                            <label for="name" class="form-control-label">Name</label>
                            <input type="text"
                                   class="form-control"
                                   name="name"
                                   @if(isset($user))
                                       value="{{$user->name}}"
                                   @else
                                       value=""
                                   @endif
                                   placeholder="Enter Name"
                                   required="">
                        </div>
                        <div class="form-group">
                            <label for="username" class="form-control-label">Username</label>
                            <input type="text"
                                   id="username"
                                   name="username"
                                   class="form-control"
                                   placeholder="Enter Username"
                                   @if(isset($user))
                                       value="{{$user->username}}"
                                   @else
                                       value=""
                                   @endif
                                   required="">
                        </div>
                        <div class="form-group">
                            <label for="email" class="form-control-label">Email</label>
                            <input type="email"
                                   id="email"
                                   placeholder="Enter Email"
                                   class="form-control"
                                   name="email"
                                   @if(isset($user))
                                       value="{{$user->email}}"
                                   @else
                                       value=""
                                   @endif
                                   required="">
                        </div>
                        <div class="form-group">
                            <label for="allowed_resource" class="form-control-label">Allowed Resource</label>
                            <select name="allowed_resource[]" class="form-control" multiple="" required="">
                                @foreach($resource_options as $key => $value)
                                    <option value="{{$key}}"
                                            @if(isset($user) && in_array($key, $user->allowed_resource))
                                                selected
                                            @endif
                                    >{{$value}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="active" class="form-control-label">Status</label>
                            <select name="status" class="form-control" required="">
                                @foreach($status_options as $key => $value)
                                    <option value="{{$key}}"
                                            @if(isset($user) && $key == $user->status)
                                                selected
                                            @endif
                                    >{{$value}}</option>
                                @endforeach
                            </select>
                        </div>
                        @if(isset($user))
                            <div class="form-group">
                                <label for="password" class="form-control-label">Change Password</label>
                                <input type="password"
                                       id="password"
                                       placeholder="Enter New Password"
                                       class="form-control"
                                       name="password"
                                       value="">
                                <input type="hidden" name="id" value="{{$user->id}}">
                            </div>
                        @else
                            <div class="form-group">
                                <label for="password" class="form-control-label">Password</label>
                                <input type="password"
                                       id="password"
                                       placeholder="Enter Password"
                                       class="form-control"
                                       name="password"
                                       value=""
                                       required="">
                            </div>
                        @endif
                        <br>
                        <div class="form-group">
                            {!! Form::submit( 'Submit', ['class'=>'btn btn-success']) !!}
                            <button class="btn btn-default pull-right"><a
                                        href="{{ url(config('laraadmin.adminRoute') . '/hr/admin/users') }}">Cancel</a>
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
