@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4>Dashboard</h4>
                </div>
                <div class="card-body">
                    <h5>Welcome to WorldMakers.in!</h5>
                    <p>You are successfully logged in.</p>
                    
                    @if(auth()->user())
                        <p>Logged in as: <strong>{{ auth()->user()->name }}</strong></p>
                        <p>Email: {{ auth()->user()->email }}</p>
                    @endif
                    
                    <div class="mt-3">
                        <a href="{{ route('logout') }}" class="btn btn-danger">Logout</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
