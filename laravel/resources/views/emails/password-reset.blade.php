<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Reset - WorldMakers.in</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
            margin: 0;
            padding: 20px;
            color: #2c3e50;
        }

        .email-container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .email-header {
            background: linear-gradient(135deg, #368ba2 0%, #00b19e 100%);
            padding: 40px 30px;
            text-align: center;
            color: white;
        }

        .email-header .logo {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .email-header .logo span {
            color: #00b19e;
        }

        .email-header h1 {
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .email-header p {
            font-size: 16px;
            opacity: 0.9;
            margin: 0;
        }

        .email-body {
            padding: 40px 30px;
        }

        .email-body h2 {
            color: #2c3e50;
            font-size: 20px;
            margin-bottom: 20px;
        }

        .email-body p {
            color: #666;
            font-size: 16px;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .reset-button {
            display: inline-block;
            background: linear-gradient(135deg, #368ba2 0%, #00b19e 100%);
            color: white;
            text-decoration: none;
            padding: 15px 30px;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            text-align: center;
            margin: 30px 0;
            transition: all 0.3s;
        }

        .reset-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(54, 139, 162, 0.4);
        }

        .security-info {
            background: #f8f9fa;
            border-left: 4px solid #368ba2;
            padding: 20px;
            margin: 30px 0;
            border-radius: 0 8px 8px 0;
        }

        .security-info h3 {
            color: #368ba2;
            font-size: 16px;
            margin-bottom: 10px;
        }

        .security-info ul {
            margin: 0;
            padding-left: 20px;
        }

        .security-info li {
            color: #666;
            font-size: 14px;
            margin-bottom: 8px;
        }

        .email-footer {
            background: #f8f9fa;
            padding: 30px;
            text-align: center;
            border-top: 1px solid #e9ecef;
        }

        .email-footer p {
            color: #666;
            font-size: 14px;
            margin: 5px 0;
        }

        .email-footer .contact-info {
            margin-top: 20px;
        }

        .email-footer .contact-info a {
            color: #368ba2;
            text-decoration: none;
            font-weight: 500;
        }

        .email-footer .contact-info a:hover {
            color: #00b19e;
        }

        .social-links {
            margin-top: 20px;
        }

        .social-links a {
            display: inline-block;
            width: 36px;
            height: 36px;
            background: #368ba2;
            color: white;
            text-align: center;
            line-height: 36px;
            border-radius: 50%;
            margin: 0 5px;
            text-decoration: none;
            transition: all 0.3s;
        }

        .social-links a:hover {
            background: #00b19e;
            transform: translateY(-2px);
        }

        @media (max-width: 600px) {
            .email-container {
                margin: 10px;
            }
            
            .email-header,
            .email-body,
            .email-footer {
                padding: 30px 20px;
            }
            
            .reset-button {
                padding: 12px 25px;
                font-size: 14px;
            }
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="email-header">
            <div class="logo">World<span>Makers</span>.in</div>
            <h1>Password Reset Request</h1>
            <p>Reset your password to continue accessing your account</p>
        </div>
        
        <div class="email-body">
            <h2>Hello {{ $student->name ?? 'Valued User' }},</h2>
            
            <p>We received a request to reset your password for your WorldMakers.in account. If you made this request, please click the button below to reset your password:</p>
            
            <div style="text-align: center;">
                <a href="{{ $resetUrl }}" class="reset-button">
                    <i class="fas fa-key"></i> Reset My Password
                </a>
            </div>
            
            <p>Or you can copy and paste this link into your browser:</p>
            <p style="word-break: break-all; background: #f8f9fa; padding: 15px; border-radius: 8px; font-family: monospace; font-size: 14px;">
                {{ $resetUrl }}
            </p>
            
            <div class="security-info">
                <h3><i class="fas fa-shield-alt"></i> Security Information:</h3>
                <ul>
                    <li>This password reset link will expire in 60 minutes</li>
                    <li>If you didn't request this password reset, please ignore this email</li>
                    <li>Never share this link with anyone for your account security</li>
                    <li>Make sure to create a strong password with at least 8 characters</li>
                </ul>
            </div>
            
            <p>If you have any questions or need assistance, please don't hesitate to contact our support team.</p>
            
            <p>Best regards,<br>
            The WorldMakers.in Team</p>
        </div>
        
        <div class="email-footer">
            <p>&copy; {{ date('Y') }} WorldMakers.in - All Rights Reserved</p>
            <p>India's leading job portal for civil engineering professionals</p>
            
            <div class="contact-info">
                <p><strong>Contact Us:</strong></p>
                <p><a href="mailto:info@worldmakers.in">info@worldmakers.in</a> | +91-XXXXXXXXXX</p>
            </div>
            
            <div class="social-links">
                <a href="#" title="Facebook"><i class="fab fa-facebook-f"></i></a>
                <a href="#" title="Twitter"><i class="fab fa-twitter"></i></a>
                <a href="#" title="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                <a href="#" title="Instagram"><i class="fab fa-instagram"></i></a>
            </div>
        </div>
    </div>
</body>
</html>
