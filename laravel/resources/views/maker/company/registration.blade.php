@extends('layouts.app')

@section('title', 'Company Registration')

@section('content')
    <!-- Page Header -->
    <section style="background: linear-gradient(135deg, #368ba2 0%, #00b19e 100%); color: white; padding: 40px 0; text-align: center;">
        <div class="container">
            <h1 style="font-size: 36px; font-weight: 700; margin-bottom: 10px;">
                <i class="fas fa-building me-2"></i>Company Registration
            </h1>
            <p style="font-size: 16px; opacity: 0.9;">Register your company to post jobs and find talent</p>
        </div>
    </section>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-lg border-0 rounded-lg">
                    <div class="card-header text-white" style="background: #368ba2; padding: 20px;">
                        <h3 class="text-center font-weight-light my-2">
                            <i class="fas fa-industry"></i> Company Registration Form
                        </h3>
                    </div>
                    <div class="card-body p-4">
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        @if(session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif

                        <form method="POST" action="{{ route('company.registration.submit') }}">
                            @csrf
                            
                            <div class="form-group mb-3">
                                <label for="company_name" class="form-label" style="font-weight: 500; color: #2c3e50;">Company Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="company_name" name="company_name" required
                                       style="border: 2px solid #e9ecef; padding: 12px 15px; border-radius: 8px;">
                            </div>
                            
                            <div class="form-group mb-3">
                                <label for="industry" class="form-label" style="font-weight: 500; color: #2c3e50;">Industry <span class="text-danger">*</span></label>
                                <select class="form-control" id="industry" name="industry" required
                                        style="border: 2px solid #e9ecef; padding: 12px 15px; border-radius: 8px;">
                                    <option value="">Select Industry</option>
                                    <option value="construction">Construction</option>
                                    <option value="engineering">Engineering</option>
                                    <option value="manufacturing">Manufacturing</option>
                                    <option value="technology">Technology</option>
                                </select>
                            </div>
                            
                            <div class="form-group mb-3">
                                <label for="email" class="form-label" style="font-weight: 500; color: #2c3e50;">Email Address <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" id="email" name="email" required
                                       style="border: 2px solid #e9ecef; padding: 12px 15px; border-radius: 8px;">
                            </div>
                            
                            <div class="form-group mb-3">
                                <label for="phone" class="form-label" style="font-weight: 500; color: #2c3e50;">Phone Number <span class="text-danger">*</span></label>
                                <input type="tel" class="form-control" id="phone" name="phone" required
                                       style="border: 2px solid #e9ecef; padding: 12px 15px; border-radius: 8px;">
                            </div>
                            
                            <div class="form-group mb-3">
                                <label for="address" class="form-label" style="font-weight: 500; color: #2c3e50;">Address <span class="text-danger">*</span></label>
                                <textarea class="form-control" id="address" name="address" rows="3" required
                                          style="border: 2px solid #e9ecef; padding: 12px 15px; border-radius: 8px;"></textarea>
                            </div>
                            
                            <div class="form-group mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="terms_accepted" id="terms_accepted" required>
                                    <label class="form-check-label" for="terms_accepted">
                                        I Agree With <a href="{{ route('terms') }}" target="_blank" style="color: #368ba2;">Terms & Conditions</a> <span class="text-danger">*</span>
                                    </label>
                                </div>
                            </div>
                            
                            <div class="d-grid gap-2 d-md-flex justify-content-md-center mt-4">
                                <a href="/" class="btn btn-secondary btn-lg me-2">
                                    <i class="fas fa-times"></i> Cancel
                                </a>
                                <button type="submit" class="btn btn-lg" style="background: #00b19e; border: none; color: white;">
                                    <i class="fas fa-building"></i> Register
                                </button>
                            </div>
                        </form>
                    </div>
                    <div class="card-footer text-center py-3">
                        <div class="small">Already have an account? <a href="/login">Login here</a></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('styles')
    <style>
        .card {
            border-radius: 15px;
        }
        .card-header {
            border-top-left-radius: 15px !important;
            border-top-right-radius: 15px !important;
        }
        .form-control:focus {
            border-color: #368ba2;
            box-shadow: 0 0 0 0.2rem rgba(54, 139, 162, 0.25);
        }
    </style>
@endsection
