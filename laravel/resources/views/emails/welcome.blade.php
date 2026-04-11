<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to WorldMakers.in</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .email-container {
            max-width: 600px;
            margin: 20px auto;
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .header {
            background: linear-gradient(135deg, #368ba2 0%, #4da1b8 100%);
            color: #ffffff;
            padding: 30px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
        }
        .content {
            padding: 30px;
            color: #333333;
        }
        .content h2 {
            color: #368ba2;
            margin-top: 0;
        }
        .credentials-box {
            background-color: #f8f9fa;
            border: 2px solid #368ba2;
            border-radius: 6px;
            padding: 20px;
            margin: 20px 0;
        }
        .credentials-box p {
            margin: 10px 0;
            font-size: 16px;
        }
        .label {
            font-weight: bold;
            color: #368ba2;
        }
        .password {
            background-color: #fff3cd;
            padding: 5px 10px;
            border-radius: 4px;
            font-family: monospace;
            font-size: 14px;
        }
        .button {
            display: inline-block;
            background-color: #368ba2;
            color: #ffffff;
            padding: 12px 30px;
            text-decoration: none;
            border-radius: 5px;
            margin: 20px 0;
        }
        .button:hover {
            background-color: #2a6f82;
        }
        .footer {
            background-color: #f8f9fa;
            padding: 20px;
            text-align: center;
            font-size: 12px;
            color: #666666;
        }
        .footer a {
            color: #368ba2;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="header">
            <h1>Welcome to WorldMakers.in!</h1>
        </div>
        
        <div class="content">
            <h2>Hello {{ $user->name }},</h2>
            
            <p>Thank you for registering with <strong>WorldMakers.in</strong>. Your account has been successfully created!</p>
            
            <p>Here are your login credentials:</p>
            
            <div class="credentials-box">
                <p><span class="label">Username / Email:</span> {{ $user->email }}</p>
                @if($password)
                <p><span class="label">Password:</span> <span class="password">{{ $password }}</span></p>
                @else
                <p><span class="label">Password:</span> <em>(The password you set during registration)</em></p>
                @endif
            </div>
            
            <p>You can now log in to your account and start exploring our platform:</p>
            
            <center>
                <a href="{{ url('/login') }}" class="button">Login to Your Account</a>
            </center>
            
            <p>With your account, you can:</p>
            <ul>
                <li>Browse and apply for jobs</li>
                <li>Post job listings (for companies/suppliers)</li>
                <li>Subscribe to premium plans</li>
                <li>Manage your profile</li>
            </ul>
            
            <p>If you have any questions or need assistance, please don't hesitate to contact our support team.</p>
            
            <p>Best regards,<br>
            <strong>The WorldMakers.in Team</strong></p>
        </div>
        
        <div class="footer">
            <p>&copy; {{ date('Y') }} WorldMakers.in. All rights reserved.</p>
            <p>Visit us at <a href="{{ url('/') }}">{{ url('/') }}</a></p>
        </div>
    </div>
</body>
</html>
