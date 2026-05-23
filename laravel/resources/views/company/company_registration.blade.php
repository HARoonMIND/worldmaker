@extends('layouts.app')

@section('title', 'Company Registration')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card shadow-lg border-0 rounded-lg mt-5 mb-5">
                    <div class="card-header text-white" style="background: linear-gradient(135deg, #368ba2 0%, #00b19e 100%);">
                        <h3 class="text-center font-weight-light my-2">
                            <i class="fas fa-building"></i> Company Registration
                        </h3>
                    </div>
                    <div class="card-body p-4">
                        <p class="text-muted text-center mb-4">Register your company to connect with civil engineering professionals</p>

                        @if(session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif
                        @if(session('error'))
                            <div class="alert alert-danger">{{ session('error') }}</div>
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

                        <form method="POST" action="/register/company/submit" enctype="multipart/form-data">
                            @csrf

                            <!-- Company Type -->
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <select name="company_type" class="form-select @error('company_type') is-invalid @enderror" id="company_type" required>
                                            <option value="">Select Company Type</option>
                                            <option value="other_companies" {{ old('company_type') == 'other_companies' ? 'selected' : '' }}>Other Companies</option>
                                            <option value="contractors" {{ old('company_type') == 'contractors' ? 'selected' : '' }}>Contractors</option>
                                            <option value="builders" {{ old('company_type') == 'builders' ? 'selected' : '' }}>Builders</option>
                                            <option value="valuers" {{ old('company_type') == 'valuers' ? 'selected' : '' }}>Valuers</option>
                                            <option value="designers_planners" {{ old('company_type') == 'designers_planners' ? 'selected' : '' }}>Designers & Planners</option>
                                            <option value="tender" {{ old('company_type') == 'tender' ? 'selected' : '' }}>Tender</option>
                                            <option value="property_dealers" {{ old('company_type') == 'property_dealers' ? 'selected' : '' }}>Property Dealers</option>
                                            <option value="other" {{ old('company_type') == 'other' ? 'selected' : '' }}>Other</option>
                                        </select>
                                        <label for="company_type">Company Type <span class="text-danger">*</span></label>
                                        @error('company_type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <input type="text" name="company_name" class="form-control @error('company_name') is-invalid @enderror" id="company_name"
                                               placeholder="Company Name" value="{{ old('company_name') }}" required>
                                        <label for="company_name">Company Name <span class="text-danger">*</span></label>
                                        @error('company_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- Company Status & Age -->
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <select name="is_active" class="form-select @error('is_active') is-invalid @enderror" id="is_active" required>
                                            <option value="1" {{ old('is_active') == '1' ? 'selected' : '' }}>Active</option>
                                            <option value="0" {{ old('is_active') == '0' ? 'selected' : '' }}>Inactive</option>
                                        </select>
                                        <label for="is_active">Company Status <span class="text-danger">*</span></label>
                                        @error('is_active')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <input type="text" name="age_of_company" class="form-control @error('age_of_company') is-invalid @enderror" id="age_of_company"
                                               placeholder="Age of Company" value="{{ old('age_of_company') }}">
                                        <label for="age_of_company">Age of the Company</label>
                                        @error('age_of_company')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- Number of Members & City -->
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <input type="number" name="number_of_members" class="form-control @error('number_of_members') is-invalid @enderror" id="number_of_members"
                                               placeholder="Number of Members" value="{{ old('number_of_members') }}">
                                        <label for="number_of_members">Number of Members</label>
                                        @error('number_of_members')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <input type="text" name="city" class="form-control @error('city') is-invalid @enderror" id="city"
                                               placeholder="City" value="{{ old('city') }}" required>
                                        <label for="city">City <span class="text-danger">*</span></label>
                                        @error('city')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- Address -->
                            <div class="form-floating mb-3">
                                <textarea name="address" class="form-control @error('address') is-invalid @enderror" id="address" placeholder="Company Address"
                                          style="height: 80px" required>{{ old('address') }}</textarea>
                                <label for="address">Company Address <span class="text-danger">*</span></label>
                                @error('address')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Pincode & Telephone -->
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <input type="text" name="pincode" class="form-control @error('pincode') is-invalid @enderror" id="pincode"
                                               placeholder="Pincode" value="{{ old('pincode') }}" required>
                                        <label for="pincode">Pincode <span class="text-danger">*</span></label>
                                        @error('pincode')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <input type="text" name="telephone" class="form-control @error('telephone') is-invalid @enderror" id="telephone"
                                               placeholder="Telephone" value="{{ old('telephone') }}">
                                        <label for="telephone">Telephone</label>
                                        @error('telephone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- Office Hours -->
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <input type="time" name="opening_time" class="form-control @error('opening_time') is-invalid @enderror" id="opening_time"
                                               value="{{ old('opening_time') }}">
                                        <label for="opening_time">Office Opening Time</label>
                                        @error('opening_time')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <input type="time" name="closing_time" class="form-control @error('closing_time') is-invalid @enderror" id="closing_time"
                                               value="{{ old('closing_time') }}">
                                        <label for="closing_time">Office Closing Time</label>
                                        @error('closing_time')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- Working Days -->
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <select name="working_days_from" class="form-select @error('working_days_from') is-invalid @enderror" id="working_days_from">
                                            <option value="">Select Days</option>
                                            <option value="sunday" {{ old('working_days_from') == 'sunday' ? 'selected' : '' }}>Sunday</option>
                                            <option value="monday" {{ old('working_days_from') == 'monday' ? 'selected' : '' }}>Monday</option>
                                            <option value="tuesday" {{ old('working_days_from') == 'tuesday' ? 'selected' : '' }}>Tuesday</option>
                                            <option value="wednesday" {{ old('working_days_from') == 'wednesday' ? 'selected' : '' }}>Wednesday</option>
                                            <option value="thursday" {{ old('working_days_from') == 'thursday' ? 'selected' : '' }}>Thursday</option>
                                            <option value="friday" {{ old('working_days_from') == 'friday' ? 'selected' : '' }}>Friday</option>
                                            <option value="saturday" {{ old('working_days_from') == 'saturday' ? 'selected' : '' }}>Saturday</option>
                                        </select>
                                        <label for="working_days_from">Working Days From</label>
                                        @error('working_days_from')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <select name="working_days_to" class="form-select @error('working_days_to') is-invalid @enderror" id="working_days_to">
                                            <option value="">Select Days</option>
                                            <option value="sunday" {{ old('working_days_to') == 'sunday' ? 'selected' : '' }}>Sunday</option>
                                            <option value="monday" {{ old('working_days_to') == 'monday' ? 'selected' : '' }}>Monday</option>
                                            <option value="tuesday" {{ old('working_days_to') == 'tuesday' ? 'selected' : '' }}>Tuesday</option>
                                            <option value="wednesday" {{ old('working_days_to') == 'wednesday' ? 'selected' : '' }}>Wednesday</option>
                                            <option value="thursday" {{ old('working_days_to') == 'thursday' ? 'selected' : '' }}>Thursday</option>
                                            <option value="friday" {{ old('working_days_to') == 'friday' ? 'selected' : '' }}>Friday</option>
                                            <option value="saturday" {{ old('working_days_to') == 'saturday' ? 'selected' : '' }}>Saturday</option>
                                        </select>
                                        <label for="working_days_to">Working Days To</label>
                                        @error('working_days_to')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- Fax & Mobile -->
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <input type="text" name="fax" class="form-control @error('fax') is-invalid @enderror" id="fax"
                                               placeholder="Fax" value="{{ old('fax') }}">
                                        <label for="fax">Fax</label>
                                        @error('fax')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <input type="text" name="mobile" class="form-control @error('mobile') is-invalid @enderror" id="mobile"
                                               placeholder="Mobile Number" value="{{ old('mobile') }}" required>
                                        <label for="mobile">Mobile Number <span class="text-danger">*</span></label>
                                        @error('mobile')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- Overview -->
                            <div class="form-floating mb-3">
                                <textarea name="overview" class="form-control @error('overview') is-invalid @enderror" id="overview" placeholder="Overview"
                                          style="height: 100px">{{ old('overview') }}</textarea>
                                <label for="overview">Overview</label>
                                @error('overview')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- User Account Info -->
                            <h5 class="mt-4 mb-3 text-muted border-bottom pb-2">Account Information</h5>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <input type="text" name="username" class="form-control @error('username') is-invalid @enderror" id="username"
                                               placeholder="Username" value="{{ old('username') }}" required>
                                        <label for="username">Your Username <span class="text-danger">*</span></label>
                                        @error('username')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" id="email"
                                               placeholder="Email" value="{{ old('email') }}" required>
                                        <label for="email">Email <span class="text-danger">*</span></label>
                                        @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <div class="form-floating mb-1">
                                        <div class="pwd-wrapper">
                                            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" id="password"
                                                   placeholder="Password" required>
                                            <label for="password">Password <span class="text-danger">*</span></label>
                                        </div>
                                        @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    @include('partials.password-strength', ['inputId' => 'password'])
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <input type="password" name="password_confirmation" class="form-control"
                                               id="password_confirmation" placeholder="Confirm Password" required>
                                        <label for="password_confirmation">Confirm Password <span class="text-danger">*</span></label>
                                    </div>
                                </div>
                            </div>

                            <!-- Website & Logo -->
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <input type="url" name="website" class="form-control @error('website') is-invalid @enderror" id="website"
                                               placeholder="Website" value="{{ old('website') }}">
                                        <label for="website">Website</label>
                                        @error('website')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="logo" class="form-label">Logo (Optional)</label>
                                        <input type="file" name="logo" class="form-control @error('logo') is-invalid @enderror" id="logo" accept="image/*">
                                        @error('logo')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- Terms -->
                            <div class="form-check mb-3">
                                <input class="form-check-input @error('terms_accepted') is-invalid @enderror" type="checkbox" name="terms_accepted" id="terms_accepted" required {{ old('terms_accepted') ? 'checked' : '' }}>
                                <label class="form-check-label" for="terms_accepted">
                                    I Agree With <a href="{{ route('terms.conditions') }}" target="_blank" style="color: #368ba2;">Terms & Conditions</a> <span class="text-danger">*</span>
                                </label>
                                @error('terms_accepted')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                                <a href="/" class="btn btn-secondary btn-lg me-2">
                                    <i class="fas fa-times"></i> Cancel
                                </a>
                                <button type="submit" class="btn btn-lg text-white" style="background: linear-gradient(135deg, #368ba2 0%, #00b19e 100%);">
                                    <i class="fas fa-building"></i> REGISTER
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

        .form-floating > .form-control:focus ~ label,
        .form-floating > .form-select:focus ~ label {
            color: #368ba2;
        }

        .form-floating > .form-control:focus,
        .form-floating > .form-select:focus {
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