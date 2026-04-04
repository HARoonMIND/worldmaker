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
                    <p>You are successfully logged in as a Company.</p>
                    
                    @if(auth()->user())
                        <p>Logged in as: <strong>{{ auth()->user()->name }}</strong></p>
                        <p>Email: {{ auth()->user()->email }}</p>
                        <p>Account Type: <span class="badge bg-success">Company</span></p>
                    @endif
                    
                    <div class="mt-4">
                        <h6>Quick Actions:</h6>
                        <div class="row">
                            <div class="col-md-6 mb-2">
                                <a href="#" class="btn btn-outline-primary btn-block">Post Jobs</a>
                            </div>
                            <div class="col-md-6 mb-2">
                                <a href="#" class="btn btn-outline-success btn-block">Manage Applications</a>
                            </div>
                            <div class="col-md-6 mb-2">
                                <a href="#" class="btn btn-outline-info btn-block">Company Profile</a>
                            </div>
                            <div class="col-md-6 mb-2">
                                <a href="#" class="btn btn-outline-warning btn-block">Find Candidates</a>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-3">
                        <a href="{{ route('logout') }}" class="btn btn-danger">Logout</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
