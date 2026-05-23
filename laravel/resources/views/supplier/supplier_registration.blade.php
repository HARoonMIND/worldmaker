@extends('layouts.app')

@section('title', 'Supplier Registration')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow-lg border-0 rounded-lg mt-5 mb-5">
                    <div class="card-header text-white" style="background: linear-gradient(135deg, #368ba2 0%, #00b19e 100%);">
                        <h3 class="text-center font-weight-light my-2">
                            <i class="fas fa-industry"></i> Supplier Registration
                        </h3>
                    </div>
                    <div class="card-body p-4">
                        <p class="text-muted text-center mb-4">Register as a supplier to showcase your products and services to
                            Civil Engineering companies</p>

                        @if(session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif

                        @if(session('error'))
                            <div class="alert alert-danger">
                                {{ session('error') }}
                            </div>
                        @endif

                        @if($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST" action="/register/supplier/submit" enctype="multipart/form-data">
                            @csrf

                            <div class="row mb-3">
                                <div class="col-md-12">
                                    <div class="form-floating mb-3">
                                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" id="name"
                                               placeholder="Company Name, Firm Name, Shop Name etc...." value="{{ old('name') }}" required>
                                        <label for="name">Material Suppliers Name <span class="text-danger">*</span></label>
                                        @error('name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <select name="supplier_category_id" class="form-control @error('supplier_category_id') is-invalid @enderror" id="supplier_category_id" required>
                                            <option value="">Select Supplier Type</option>
                                            @if(isset($categories))
                                                @foreach($categories as $category)
                                                    <option value="{{ $category->id }}" {{ old('supplier_category_id') == $category->id ? 'selected' : '' }}>
                                                        {{ $category->name }}
                                                    </option>
                                                @endforeach
                                            @endif
                                        </select>
                                        <label for="supplier_category_id">Supplier Category <span class="text-danger">*</span></label>
                                        @error('supplier_category_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <input type="email" name="email" class="form-control" id="email"
                                               placeholder="Enter an active email" required>
                                        <label for="email">Email <span class="text-danger">*</span></label>
                                    </div>
                                </div>
                            </div>

                            <div class="form-floating mb-3">
                                <textarea name="address" class="form-control" id="address" placeholder="Enter Address"
                                          style="height: 80px" required></textarea>
                                <label for="address">Company Address <span class="text-danger">*</span></label>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <input type="text" name="pincode" class="form-control" id="pincode"
                                               placeholder="Enter CityPin" required>
                                        <label for="pincode">Pincode <span class="text-danger">*</span></label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <input type="text" name="phone" class="form-control" id="phone"
                                               placeholder="Enter the mobile number" required>
                                        <label for="phone">Mobile Number <span class="text-danger">*</span></label>
                                    </div>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <input type="text" name="city" class="form-control" id="city"
                                               placeholder="Select city" required>
                                        <label for="city">City <span class="text-danger">*</span></label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <input type="time" name="opening_time" class="form-control" id="opening_time"
                                               value="--:-- --">
                                        <label for="opening_time">Office Opening Time</label>
                                    </div>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <input type="time" name="closing_time" class="form-control" id="closing_time"
                                               value="--:-- --">
                                        <label for="closing_time">Office Closing Time</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <input type="text" name="username" class="form-control" id="username"
                                               placeholder="Enter Username" required>
                                        <label for="username">Your Username <span class="text-danger">*</span></label>
                                    </div>
                                </div>
                            </div>

                            <div class="form-floating mb-3">
                                <textarea name="description" class="form-control" id="description" placeholder="Write something....."
                                          style="height: 100px"></textarea>
                                <label for="description">Description</label>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <div class="form-floating mb-1">
                                        <div class="pwd-wrapper">
                                            <input type="password" name="password" class="form-control" id="password"
                                                   placeholder="Enter Password" required>
                                            <label for="password">Password <span class="text-danger">*</span></label>
                                        </div>
                                    </div>
                                    @include('partials.password-strength', ['inputId' => 'password'])
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <input type="password" name="password_confirmation" class="form-control"
                                               id="password_confirmation" placeholder="Enter Password Again" required>
                                        <label for="password_confirmation">Confirm Password <span
                                                    class="text-danger">*</span></label>
                                    </div>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="logo" class="form-label">Logo (Optional)</label>
                                        <input type="file" name="logo" class="form-control" id="logo" accept="image/*">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check mt-4">
                                        <input class="form-check-input" type="checkbox" name="terms_accepted" id="terms_accepted" required>
                                        <label class="form-check-label" for="terms_accepted">
                                            I Agree With <a href="{{ route('terms.conditions') }}" target="_blank" style="color: #368ba2;">Terms & Conditions</a> <span class="text-danger">*</span>
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                                <a href="/" class="btn btn-secondary btn-lg me-2">
                                    <i class="fas fa-times"></i> Cancel
                                </a>
                                <button type="submit" class="btn btn-lg text-white" style="background: linear-gradient(135deg, #368ba2 0%, #00b19e 100%);">
                                    <i class="fas fa-user-plus"></i> REGISTER
                                </button>
                            </div>
                        </form>
                    </div>
                    <div class="card-footer text-center py-3">
                        <div class="small">Already have an account? <a href="/login" style="color: #368ba2;">Login here</a></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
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
            color: #368ba2;
        }

        .form-floating > .form-control:focus {
            border-color: #368ba2;
            box-shadow: 0 0 0 0.2rem rgba(54, 139, 162, 0.25);
        }

        .btn:hover {
            opacity: 0.9;
            transform: translateY(-1px);
            transition: all 0.3s ease;
        }
    </style>
@endpush
