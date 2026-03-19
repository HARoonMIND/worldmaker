<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - WorldMakers.in</title>

    @include('partials.favicon')

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            height: 100vh;
            overflow: hidden;
            background: linear-gradient(135deg, #368ba2 0%, #00b19e 100%);
        }

        .login-container {
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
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

        /* Left Side - Welcome Section */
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

        .welcome-section::before {
            content: '';
            position: absolute;
            bottom: -100px;
            left: -100px;
            width: 400px;
            height: 400px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
        }

        .welcome-section::after {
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
            margin-bottom: 40px;
            z-index: 1;
            position: relative;
        }

        .welcome-content {
            z-index: 1;
            position: relative;
        }

        .welcome-content h1 {
            font-size: 42px;
            font-weight: 700;
            margin-bottom: 20px;
            line-height: 1.2;
        }

        .welcome-content p {
            font-size: 16px;
            line-height: 1.6;
            opacity: 0.9;
        }

        .welcome-footer {
            font-size: 14px;
            opacity: 0.8;
            z-index: 1;
            position: relative;
        }

        /* Right Side - Login Form */
        .login-section {
            flex: 1;
            padding: 60px 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-header h2 {
            font-size: 32px;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 10px;
        }

        .login-header p {
            color: #7f8c8d;
            margin-bottom: 35px;
            font-size: 14px;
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

        /* Responsive Design */
        @media (max-width: 768px) {
            .login-card {
                flex-direction: column;
                max-width: 100%;
            }

            .welcome-section {
                padding: 40px 30px;
                min-height: 250px;
            }

            .welcome-content h1 {
                font-size: 32px;
            }

            .login-section {
                padding: 40px 30px;
            }

            .login-header h2 {
                font-size: 28px;
            }
        }

        @media (max-width: 480px) {
            .login-container {
                padding: 10px;
            }

            .welcome-section,
            .login-section {
                padding: 30px 20px;
            }

            .welcome-content h1 {
                font-size: 28px;
            }

            .form-footer {
                flex-direction: column;
                gap: 10px;
                text-align: center;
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
                <h1>Welcome to WorldMakers.</h1>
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

            <form action="{{ url('/action-login') }}" method="post">
                {{ csrf_field() }}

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
                    <input type="password"
                           id="password"
                           name="password"
                           class="form-control"
                           placeholder="Enter your password"
                           required>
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
                        New User? <a href="{{ url('/student-registration') }}">Signup</a>
                    </div>
                    <div>
                        <a href="{{ route('password.request') }}">Forgot your password?</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
