@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4>Company Registration</h4>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('company.registration.submit') }}">
                        @csrf
                        
                        <div class="form-group mb-3">
                            <label for="company_name" class="form-label">Company Name</label>
                            <input type="text" class="form-control" id="company_name" name="company_name" required>
                        </div>
                        
                        <div class="form-group mb-3">
                            <label for="industry" class="form-label">Industry</label>
                            <select class="form-control" id="industry" name="industry" required>
                                <option value="">Select Industry</option>
                                <option value="construction">Construction</option>
                                <option value="engineering">Engineering</option>
                                <option value="manufacturing">Manufacturing</option>
                                <option value="technology">Technology</option>
                            </select>
                        </div>
                        
                        <div class="form-group mb-3">
                            <label for="email" class="form-label">Email Address</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                        
                        <div class="form-group mb-3">
                            <label for="phone" class="form-label">Phone Number</label>
                            <input type="tel" class="form-control" id="phone" name="phone" required>
                        </div>
                        
                        <div class="form-group mb-3">
                            <label for="address" class="form-label">Address</label>
                            <textarea class="form-control" id="address" name="address" rows="3" required></textarea>
                        </div>
                        
                        <div class="form-group mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="terms_accepted" id="terms_accepted" required>
                                <label class="form-check-label" for="terms_accepted">
                                    I Agree With <a href="{{ route('terms.conditions') }}" target="_blank" class="text-primary">Terms & Conditions</a> <span class="text-danger">*</span>
                                </label>
                            </div>
                        </div>
                        
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">Register</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
