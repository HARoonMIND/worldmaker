<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - WorldMakers.in</title>

    @include('partials.favicon')

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #368ba2 0%, #00b19e 100%);
            min-height: 100vh;
        }
        .login-container {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 20px;
        }
        .login-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            overflow: hidden;
            max-width: 900px;
            width: 100%;
            display: flex;
            min-height: 550px;
        }
        .welcome-section {
            background: linear-gradient(135deg, #00b19e 0%, #368ba2 100%);
            padding: 60px 50px;
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            color: white;
            position: relative;
            overflow: hidden;
        }
        .login-section {
            flex: 1;
            padding: 60px 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .btn-login {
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
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(54, 139, 162, 0.4);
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
        .form-check {
            display: flex;
            align-items: center;
            margin-bottom: 25px;
        }
        .form-check-input {
            width: 18px;
            height: 18px;
            margin-right: 8px;
            cursor: pointer;
            border: 2px solid #ddd;
            border-radius: 4px;
        }
        .form-check-input:checked {
            background-color: #368ba2;
            border-color: #368ba2;
        }
        .form-check-label {
            color: #7f8c8d;
            font-size: 14px;
            cursor: pointer;
            user-select: none;
        }
        .form-footer {
            margin-top: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 14px;
        }
        .form-footer a {
            color: #368ba2;
            text-decoration: none;
            transition: color 0.3s;
        }
        .form-footer a:hover {
            color: #00b19e;
            text-decoration: underline;
        }
        .alert {
            border-radius: 8px;
            margin-bottom: 20px;
            padding: 12px 15px;
            font-size: 14px;
        }
        .alert-danger {
            background-color: #ffebee;
            border: 1px solid #ef5350;
            color: #c62828;
        }
        .alert-success {
            background-color: #e8f5e9;
            border: 1px solid #66bb6a;
            color: #2e7d32;
        }
        .alert ul {
            margin: 0;
            padding-left: 20px;
        }
        .password-toggle {
            position: relative;
        }
        .password-toggle-icon {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #7f8c8d;
            font-size: 18px;
            user-select: none;
        }
        .password-toggle-icon:hover {
            color: #368ba2;
        }
        .signup-option {
            display: flex;
            align-items: center;
            gap: 12px;
            width: 100%;
            padding: 14px 16px;
            border: 2px solid #ecf0f1;
            border-radius: 10px;
            color: #2c3e50;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
        }
        .signup-option:hover {
            border-color: #368ba2;
            color: #368ba2;
            transform: translateY(-2px);
            box-shadow: 0 5px 18px rgba(54, 139, 162, 0.16);
        }
        .signup-option i {
            width: 26px;
            height: 26px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #00b19e;
        }
        @media (max-width: 768px) {
            .login-card {
                flex-direction: column;
                min-height: auto;
            }
            .welcome-section {
                display: none;
            }
            .login-section {
                padding: 40px 30px;
            }
            .login-header h2 {
                font-size: 24px;
            }
            .login-header p {
                font-size: 14px;
            }
            .form-footer {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }
        }
        @media (max-width: 480px) {
            .welcome-section {
                padding: 30px 20px;
            }
            .login-section {
                padding: 30px 20px;
            }
            .welcome-content h1 {
                font-size: 20px;
            }
            .login-header h2 {
                font-size: 20px;
            }
            .btn-login {
                padding: 12px;
                font-size: 14px;
            }
        }
    </style>
</head>
<body>
<div class="login-container">
    <div class="login-card">
        <!-- Left Side - Welcome Section -->
        <div class="welcome-section">
            <div class="company-logo">
                WORLDMAKERS.IN
            </div>
            <div class="welcome-content">
                <h1>Welcome to WorldMakers</h1>
                <p>Your gateway to amazing opportunities in civil engineering. Connect with top employers and advance your career today.</p>
            </div>
            <div class="welcome-footer">
                Find your dream job with WorldMakers
            </div>
        </div>

        <!-- Right Side - Login Form -->
        <div class="login-section">
            <div class="login-header">
                <h2>Login</h2>
                <p>Welcome! Login to get amazing discounts and offers only for you.</p>
            </div>

            @if (count($errors) > 0)
                <div class="alert alert-danger">
                    <strong>Whoops!</strong> There were some problems with your input.
                    <ul>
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

            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            <form action="/action-login" method="post">
                @csrf

                <div class="form-group">
                    <label for="emp_code" class="form-label">Employee Code</label>
                    <input type="text"
                           id="emp_code"
                           name="emp_code"
                           class="form-control"
                           placeholder="Enter your employee code"
                           value="{{ old('emp_code') }}"
                           required
                           autofocus>
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <div class="password-toggle">
                        <input type="password"
                               id="password"
                               name="password"
                               class="form-control"
                               placeholder="Enter your password"
                               required>
                        <span class="password-toggle-icon" onclick="togglePassword()">
                            <i class="far fa-eye" id="password-icon"></i>
                        </span>
                    </div>
                </div>

                <div class="form-check">
                    <input type="checkbox"
                           class="form-check-input"
                           id="remember"
                           name="remember">
                    <label class="form-check-label" for="remember">
                        Remember me
                    </label>
                </div>

                <button type="submit" class="btn-login">LOGIN</button>

                <div class="form-footer">
                    <div>
                        New User? <a href="#" data-bs-toggle="modal" data-bs-target="#signupModal">Signup</a>
                    </div>
                    <div>
                        <a href="{{ url('maker/student/forgotPassword') }}">Forgot your password?</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="signupModal" tabindex="-1" aria-labelledby="signupModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="signupModalLabel">Choose Signup Type</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="d-grid gap-3">
                    <a class="signup-option" href="{{ url('/register/student') }}">
                        <i class="fas fa-graduation-cap"></i>
                        <span>Student</span>
                    </a>
                    <a class="signup-option" href="{{ url('/register/company') }}">
                        <i class="fas fa-industry"></i>
                        <span>Company</span>
                    </a>
                    <a class="signup-option" href="{{ url('/register/supplier') }}">
                        <i class="fas fa-truck"></i>
                        <span>Supplier</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function togglePassword() {
    const passwordInput = document.getElementById('password');
    const passwordIcon = document.getElementById('password-icon');

    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        passwordIcon.classList.remove('far', 'fa-eye');
        passwordIcon.classList.add('far', 'fa-eye-slash');
    } else {
        passwordInput.type = 'password';
        passwordIcon.classList.remove('far', 'fa-eye-slash');
        passwordIcon.classList.add('far', 'fa-eye');
    }
}

// Handle page expiration by refreshing CSRF token
let hasRefreshedCsrf = false;

document.addEventListener('DOMContentLoaded', function() {
    // Check if we have already tried to refresh
    if (sessionStorage.getItem('csrfRefreshed')) {
        sessionStorage.removeItem('csrfRefreshed');
        return;
    }

    // Check for page expired error messages
    const pageContent = document.body.innerHTML.toLowerCase();
    if (pageContent.includes('page expired') ||
        pageContent.includes('419') ||
        pageContent.includes('token mismatch') ||
        pageContent.includes('csrf')) {

        // Refresh CSRF token via AJAX
        fetch('/refresh-csrf')
            .then(response => response.json())
            .then(data => {
                if (data.csrf_token) {
                    // Update CSRF meta tag
                    const csrfMeta = document.querySelector('meta[name="csrf-token"]');
                    if (csrfMeta) {
                        csrfMeta.setAttribute('content', data.csrf_token);
                    }

                    // Update CSRF input field
                    const csrfInput = document.querySelector('input[name="_token"]');
                    if (csrfInput) {
                        csrfInput.value = data.csrf_token;
                    }

                    // Set flag to prevent infinite loop
                    sessionStorage.setItem('csrfRefreshed', 'true');

                    // Reload the page
                    window.location.reload();
                }
            })
            .catch(error => {
                console.error('Failed to refresh CSRF token:', error);
            });
    }
});
</script>
</body>
</html>
