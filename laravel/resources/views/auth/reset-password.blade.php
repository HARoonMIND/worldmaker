<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - WorldMakers.in</title>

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
        }

        .reset-password-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            overflow: hidden;
            max-width: 450px;
            width: 100%;
            margin: 20px;
        }

        .reset-password-header {
            background: linear-gradient(135deg, #00b19e 0%, #368ba2 100%);
            padding: 40px 30px;
            text-align: center;
            color: white;
        }

        .reset-password-header .logo {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .reset-password-header .logo span {
            color: #00b19e;
        }

        .reset-password-header h2 {
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .reset-password-header p {
            font-size: 14px;
            opacity: 0.9;
        }

        .reset-password-body {
            padding: 40px 30px;
        }

        .form-group {
            margin-bottom: 25px;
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

        .password-strength {
            margin-top: 8px;
            font-size: 12px;
        }

        .password-strength .strength-bar {
            height: 4px;
            background: #ecf0f1;
            border-radius: 2px;
            margin-top: 5px;
            overflow: hidden;
        }

        .password-strength .strength-fill {
            height: 100%;
            border-radius: 2px;
            transition: width 0.3s ease;
        }

        .password-strength.weak .strength-fill {
            width: 33%;
            background: #ef5350;
        }

        .password-strength.medium .strength-fill {
            width: 66%;
            background: #ffa726;
        }

        .password-strength.strong .strength-fill {
            width: 100%;
            background: #66bb6a;
        }

        .btn-reset {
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

        .btn-reset:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(54, 139, 162, 0.4);
        }

        .back-to-login {
            text-align: center;
            margin-top: 30px;
        }

        .back-to-login a {
            color: #368ba2;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s;
        }

        .back-to-login a:hover {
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

        .password-requirements {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 25px;
        }

        .password-requirements h4 {
            color: #2c3e50;
            font-size: 16px;
            margin-bottom: 15px;
        }

        .requirements-list {
            margin: 0;
            padding-left: 20px;
        }

        .requirements-list li {
            color: #666;
            font-size: 14px;
            margin-bottom: 8px;
            transition: color 0.3s;
        }

        .requirements-list li.valid {
            color: #66bb6a;
        }

        .requirements-list li i {
            margin-right: 8px;
            width: 16px;
        }

        @media (max-width: 480px) {
            .reset-password-container {
                margin: 10px;
            }
            
            .reset-password-header,
            .reset-password-body {
                padding: 30px 20px;
            }
        }
    </style>
</head>
<body>
    <div class="reset-password-container">
        <div class="reset-password-header">
            <div class="logo">World<span>Makers</span>.in</div>
            <h2>Reset Password</h2>
            <p>Create your new password</p>
        </div>
        
        <div class="reset-password-body">
            @if (session('status'))
                <div class="alert alert-success">
                    {{ session('status') }}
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

            <div class="password-requirements">
                <h4><i class="fas fa-shield-alt me-2"></i>Password Requirements:</h4>
                <ul class="requirements-list">
                    <li id="length"><i class="fas fa-times"></i>At least 8 characters</li>
                    <li id="uppercase"><i class="fas fa-times"></i>One uppercase letter</li>
                    <li id="lowercase"><i class="fas fa-times"></i>One lowercase letter</li>
                    <li id="number"><i class="fas fa-times"></i>One number</li>
                    <li id="match"><i class="fas fa-times"></i>Passwords match</li>
                </ul>
            </div>

            <form action="{{ route('password.update') }}" method="POST">
                @csrf
                
                <input type="hidden" name="token" value="{{ $token }}">
                
                <div class="form-group">
                    <label for="email" class="form-label">
                        <i class="fas fa-envelope me-2"></i>Email Address
                    </label>
                    <input type="email" 
                           id="email" 
                           name="email" 
                           class="form-control" 
                           placeholder="Enter your email"
                           value="{{ request('email') }}"
                           required>
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">
                        <i class="fas fa-lock me-2"></i>New Password
                    </label>
                    <input type="password" 
                           id="password" 
                           name="password" 
                           class="form-control" 
                           placeholder="Enter new password"
                           required>
                    <div class="password-strength">
                        <div class="strength-bar">
                            <div class="strength-fill"></div>
                        </div>
                        <span class="strength-text">Password strength: <span id="strength-text">Weak</span></span>
                    </div>
                </div>

                <div class="form-group">
                    <label for="password_confirmation" class="form-label">
                        <i class="fas fa-lock me-2"></i>Confirm New Password
                    </label>
                    <input type="password" 
                           id="password_confirmation" 
                           name="password_confirmation" 
                           class="form-control" 
                           placeholder="Confirm new password"
                           required>
                </div>

                <button type="submit" class="btn-reset">
                    <i class="fas fa-key me-2"></i>Reset Password
                </button>
            </form>

            <div class="back-to-login">
                <a href="{{ route('login') }}">
                    <i class="fas fa-arrow-left me-2"></i>Back to Login
                </a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const password = document.getElementById('password');
            const passwordConfirmation = document.getElementById('password_confirmation');
            const strengthFill = document.querySelector('.strength-fill');
            const strengthText = document.getElementById('strength-text');
            const strengthContainer = document.querySelector('.password-strength');

            // Password validation
            function validatePassword() {
                const value = password.value;
                const requirements = {
                    length: value.length >= 8,
                    uppercase: /[A-Z]/.test(value),
                    lowercase: /[a-z]/.test(value),
                    number: /[0-9]/.test(value),
                    match: value === passwordConfirmation.value && value.length > 0
                };

                // Update requirement indicators
                Object.keys(requirements).forEach(req => {
                    const element = document.getElementById(req);
                    const icon = element.querySelector('i');
                    if (requirements[req]) {
                        element.classList.add('valid');
                        icon.className = 'fas fa-check';
                    } else {
                        element.classList.remove('valid');
                        icon.className = 'fas fa-times';
                    }
                });

                // Calculate strength
                let strength = 0;
                if (requirements.length) strength++;
                if (requirements.uppercase) strength++;
                if (requirements.lowercase) strength++;
                if (requirements.number) strength++;
                if (value.length >= 12) strength++;

                // Update strength indicator
                strengthContainer.className = 'password-strength';
                if (strength <= 2) {
                    strengthContainer.classList.add('weak');
                    strengthText.textContent = 'Weak';
                } else if (strength <= 4) {
                    strengthContainer.classList.add('medium');
                    strengthText.textContent = 'Medium';
                } else {
                    strengthContainer.classList.add('strong');
                    strengthText.textContent = 'Strong';
                }
            }

            // Event listeners
            password.addEventListener('input', validatePassword);
            passwordConfirmation.addEventListener('input', validatePassword);
        });
    </script>
</body>
</html>
