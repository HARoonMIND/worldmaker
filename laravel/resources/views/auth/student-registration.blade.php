<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration - WorldMakers.in</title>

    @include('partials.favicon')

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #368ba2 0%, #00b19e 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .registration-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            overflow: hidden;
            max-width: 1200px;
            width: 100%;
            display: flex;
            min-height: 600px;
        }

        .plan-section {
            background: linear-gradient(135deg, #00b19e 0%, #368ba2 100%);
            padding: 40px 30px;
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .plan-section::before {
            content: '';
            position: absolute;
            bottom: -100px;
            left: -100px;
            width: 400px;
            height: 400px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
        }

        .plan-section::after {
            content: '';
            position: absolute;
            top: -50px;
            right: -50px;
            width: 300px;
            height: 300px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
        }

        .company-logo {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 30px;
            z-index: 1;
            position: relative;
        }

        .selected-plan {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 30px;
            z-index: 1;
            position: relative;
        }

        .selected-plan h3 {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .selected-plan .price {
            font-size: 48px;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .selected-plan .price span {
            font-size: 20px;
            opacity: 0.8;
        }

        .plan-features {
            list-style: none;
            padding: 0;
        }

        .plan-features li {
            padding: 8px 0;
            font-size: 16px;
            display: flex;
            align-items: center;
        }

        .plan-features li i {
            margin-right: 10px;
            color: #00b19e;
        }

        .registration-section {
            flex: 1.5;
            padding: 40px 30px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .registration-header {
            margin-bottom: 30px;
        }

        .registration-header h2 {
            font-size: 32px;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 10px;
        }

        .registration-header p {
            color: #7f8c8d;
            font-size: 16px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            color: #2c3e50;
            font-weight: 500;
            font-size: 14px;
        }

        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #ecf0f1;
            border-radius: 8px;
            font-size: 15px;
            transition: all 0.3s;
            font-family: 'Poppins', sans-serif;
        }

        .form-control:focus {
            outline: none;
            border-color: #368ba2;
            box-shadow: 0 0 0 3px rgba(54, 139, 162, 0.1);
        }

        .btn-register {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #368ba2 0%, #00b19e 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(54, 139, 162, 0.4);
        }

        .back-to-home {
            text-align: center;
            margin-top: 20px;
        }

        .back-to-home a {
            color: #368ba2;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s;
        }

        .back-to-home a:hover {
            color: #00b19e;
        }

        .alert {
            border-radius: 8px;
            margin-bottom: 20px;
            padding: 12px 15px;
            font-size: 14px;
        }

        .alert-success {
            background-color: #e8f5e9;
            border: 1px solid #66bb6a;
            color: #2e7d32;
        }

        .alert-danger {
            background-color: #ffebee;
            border: 1px solid #ef5350;
            color: #c62828;
        }

        @media (max-width: 768px) {
            .registration-container {
                flex-direction: column;
                max-width: 100%;
            }

            .plan-section {
                padding: 30px 20px;
                min-height: 250px;
            }

            .selected-plan h3 {
                font-size: 24px;
            }

            .selected-plan .price {
                font-size: 36px;
            }

            .registration-section {
                padding: 30px 20px;
            }

            .registration-header h2 {
                font-size: 28px;
            }
        }
    </style>
</head>
<body>
    <div class="registration-container">
        <!-- Left Side - Selected Plan -->
        <div class="plan-section">
            <div class="company-logo">
                World<span>Makers</span>.in
            </div>
            
            <div class="selected-plan">
                <h3>{{ $selectedPlanDetails['name'] }} PLAN</h3>
                <div class="price">
                    ₹{{ $selectedPlanDetails['price'] }} <span>/month</span>
                </div>
                <p>You've selected this plan to start your career journey</p>
                
                <ul class="plan-features">
                    @foreach($selectedPlanDetails['features'] as $feature)
                        <li><i class="fas fa-check-circle"></i> {{ $feature }}</li>
                    @endforeach
                </ul>
            </div>
            
            <div class="text-center">
                <p><i class="fas fa-shield-alt me-2"></i>Secure & Trusted Platform</p>
                <p><i class="fas fa-users me-2"></i>1000+ Companies Registered</p>
            </div>
        </div>
        
        <!-- Right Side - Registration Form -->
        <div class="registration-section">
            <div class="registration-header">
                <h2>Create Your Account</h2>
                <p>Join thousands of civil engineering professionals</p>
            </div>

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('student.registration.submit') }}" method="POST">
                @csrf
                <input type="hidden" name="plan" value="{{ $selectedPlan }}">
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="name" class="form-label">
                                <i class="fas fa-user me-2"></i>Full Name
                            </label>
                            <input type="text" 
                                   id="name" 
                                   name="name" 
                                   class="form-control" 
                                   placeholder="Enter your full name"
                                   value="{{ old('name') }}"
                                   required>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="phone" class="form-label">
                                <i class="fas fa-phone me-2"></i>Phone Number
                            </label>
                            <input type="tel" 
                                   id="phone" 
                                   name="phone" 
                                   class="form-control" 
                                   placeholder="Enter your phone number"
                                   value="{{ old('phone') }}"
                                   required>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="email" class="form-label">
                        <i class="fas fa-envelope me-2"></i>Email Address
                    </label>
                    <input type="email" 
                           id="email" 
                           name="email" 
                           class="form-control" 
                           placeholder="Enter your email address"
                           value="{{ old('email') }}"
                           required>
                </div>

                <div class="form-group">
                    <label for="qualification" class="form-label">
                        <i class="fas fa-graduation-cap me-2"></i>Highest Qualification
                    </label>
                    <select id="qualification" name="qualification" class="form-control">
                        <option value="">Select your qualification</option>
                        <option value="B.Tech" {{ old('qualification') == 'B.Tech' ? 'selected' : '' }}>B.Tech</option>
                        <option value="B.Arch" {{ old('qualification') == 'B.Arch' ? 'selected' : '' }}>B.Arch</option>
                        <option value="Diploma" {{ old('qualification') == 'Diploma' ? 'selected' : '' }}>Diploma</option>
                        <option value="ITI" {{ old('qualification') == 'ITI' ? 'selected' : '' }}>ITI</option>
                        <option value="Other" {{ old('qualification') == 'Other' ? 'selected' : '' }}>Other</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="experience" class="form-label">
                        <i class="fas fa-briefcase me-2"></i>Experience (Years)
                    </label>
                    <select id="experience" name="experience" class="form-control">
                        <option value="">Select your experience</option>
                        <option value="Fresher" {{ old('experience') == 'Fresher' ? 'selected' : '' }}>Fresher</option>
                        <option value="0-1" {{ old('experience') == '0-1' ? 'selected' : '' }}>0-1 Years</option>
                        <option value="1-3" {{ old('experience') == '1-3' ? 'selected' : '' }}>1-3 Years</option>
                        <option value="3-5" {{ old('experience') == '3-5' ? 'selected' : '' }}>3-5 Years</option>
                        <option value="5+" {{ old('experience') == '5+' ? 'selected' : '' }}>5+ Years</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="skills" class="form-label">
                        <i class="fas fa-tools me-2"></i>Skills (Optional)
                    </label>
                    <textarea id="skills" 
                              name="skills" 
                              class="form-control" 
                              rows="3"
                              placeholder="Mention your key skills (e.g., AutoCAD, Revit, Project Management)">{{ old('skills') }}</textarea>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="password" class="form-label">
                                <i class="fas fa-lock me-2"></i>Password
                            </label>
                            <div class="pwd-wrapper">
                                <input type="password" 
                                       id="password" 
                                       name="password" 
                                       class="form-control" 
                                       placeholder="Create a password"
                                       required>
                            </div>
                            @include('partials.password-strength', ['inputId' => 'password'])
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="password_confirmation" class="form-label">
                                <i class="fas fa-lock me-2"></i>Confirm Password
                            </label>
                            <input type="password" 
                                   id="password_confirmation" 
                                   name="password_confirmation" 
                                   class="form-control" 
                                   placeholder="Confirm your password"
                                   required>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn-register">
                    <i class="fas fa-user-plus me-2"></i>Create Account
                </button>
            </form>

            <div class="back-to-home">
                <a href="{{ url('/') }}">
                    <i class="fas fa-arrow-left me-2"></i>Back to Home
                </a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
