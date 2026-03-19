@extends('home.layouts.master')

@section('title', 'Supplier Registration')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow-lg border-0 rounded-lg mt-5 mb-5">
                    <div class="card-header bg-primary text-white">
                        <h3 class="text-center font-weight-light my-2">
                            <i class="fas fa-industry"></i> Supplier Registration
                        </h3>
                    </div>
                    <div class="card-body p-4">
                        <p class="text-muted text-center mb-4">Register as a supplier to showcase your products and services to
                            Civil Engineering companies</p>

                        <form method="POST" action="/register/supplier/submit">
                            @csrf

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <input type="text" name="name" class="form-control" id="name"
                                               placeholder="Full Name" required>
                                        <label for="name">Full Name <span class="text-danger">*</span></label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <input type="email" name="email" class="form-control" id="email"
                                               placeholder="Email" required>
                                        <label for="email">Email Address <span class="text-danger">*</span></label>
                                    </div>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <input type="text" name="phone" class="form-control" id="phone"
                                               placeholder="Phone" required>
                                        <label for="phone">Phone Number <span class="text-danger">*</span></label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <input type="text" name="company_name" class="form-control" id="company_name"
                                               placeholder="Company Name">
                                        <label for="company_name">Company Name (Optional)</label>
                                    </div>
                                </div>
                            </div>

                            <div class="form-floating mb-3">
                                <textarea name="address" class="form-control" id="address" placeholder="Address"
                                          style="height: 100px"></textarea>
                                <label for="address">Address</label>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <input type="text" name="category" class="form-control" id="category"
                                               placeholder="Category">
                                        <label for="category">Product Category</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <input type="text" name="gst_number" class="form-control" id="gst_number"
                                               placeholder="GST Number">
                                        <label for="gst_number">GST Number (Optional)</label>
                                    </div>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <input type="password" name="password" class="form-control" id="password"
                                               placeholder="Password" required>
                                        <label for="password">Password <span class="text-danger">*</span></label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <input type="password" name="password_confirmation" class="form-control"
                                               id="password_confirmation" placeholder="Confirm Password" required>
                                        <label for="password_confirmation">Confirm Password <span
                                                    class="text-danger">*</span></label>
                                    </div>
                                </div>
                            </div>

                            <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                                <a href="/" class="btn btn-secondary btn-lg me-2">
                                    <i class="fas fa-times"></i> Cancel
                                </a>
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="fas fa-user-plus"></i> Register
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
            padding: 20px;
        }

        .form-floating > .form-control:focus ~ label {
            color: #3498db;
        }

        .form-floating > .form-control:focus {
            border-color: #3498db;
            box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
        }
    </style>
@endsection
