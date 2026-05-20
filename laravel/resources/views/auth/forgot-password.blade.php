<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - WorldMakers.in</title>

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

        .forgot-password-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            overflow: hidden;
            max-width: 450px;
            width: 100%;
            margin: 20px;
        }

        .forgot-password-header {
            background: linear-gradient(135deg, #00b19e 0%, #368ba2 100%);
            padding: 40px 30px;
            text-align: center;
            color: white;
        }

        .forgot-password-header .logo {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .forgot-password-header .logo span {
            color: #00b19e;
        }

        .forgot-password-header h2 {
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .forgot-password-header p {
            font-size: 14px;
            opacity: 0.9;
        }

        .forgot-password-body {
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

        .instructions {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 25px;
        }

        .instructions h4 {
            color: #2c3e50;
            font-size: 16px;
            margin-bottom: 15px;
        }

        .instructions ul {
            margin: 0;
            padding-left: 20px;
        }

        .instructions li {
            color: #666;
            font-size: 14px;
            margin-bottom: 8px;
        }

        @media (max-width: 480px) {
            .forgot-password-container {
                margin: 10px;
            }
            
            .forgot-password-header,
            .forgot-password-body {
                padding: 30px 20px;
            }
        }
    </style>
</head>
<body>
    <div class="forgot-password-container">
        <div class="forgot-password-header">
            <div class="logo">World<span>Makers</span>.in</div>
            <h2>Forgot Password?</h2>
            <p>No worries, we'll send a new password to your email.</p>
        </div>
        
        <div class="forgot-password-body">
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

            <div class="instructions">
                <h4><i class="fas fa-info-circle me-2"></i>How to get your new password:</h4>
                <ul>
                    <li>Enter your registered email address</li>
                    <li>Check your email for the new password</li>
                    <li>Login with the new password</li>
                    <li>Change the password after logging in</li>
                </ul>
            </div>

            <form action="{{ route('password.email') }}" method="POST">
                @csrf
                
                <div class="form-group">
                    <label for="email" class="form-label">
                        <i class="fas fa-envelope me-2"></i>Email Address
                    </label>
                    <input type="email" 
                           id="email" 
                           name="email" 
                           class="form-control" 
                           placeholder="Enter your registered email"
                           value="{{ old('email') }}"
                           required
                           autofocus>
                </div>

                <button type="submit" class="btn-reset">
                    <i class="fas fa-paper-plane me-2"></i>Send New Password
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
</body>
</html>
