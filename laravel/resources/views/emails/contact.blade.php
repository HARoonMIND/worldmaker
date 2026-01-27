<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Form Submission</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 600px;
            margin: 20px auto;
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            text-align: center;
            border-radius: 10px 10px 0 0;
            margin: -30px -30px 30px -30px;
        }

        .header h1 {
            margin: 0;
            font-size: 24px;
        }

        .info-row {
            margin-bottom: 20px;
            padding-bottom: 20px;
            border-bottom: 1px solid #eee;
        }

        .info-row:last-child {
            border-bottom: none;
        }

        .label {
            font-weight: bold;
            color: #667eea;
            margin-bottom: 5px;
        }

        .value {
            color: #333;
        }

        .message-box {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            border-left: 4px solid #667eea;
        }

        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #eee;
            color: #777;
            font-size: 14px;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h1>New Contact Form Submission</h1>
    </div>

    <div class="info-row">
        <div class="label">Name:</div>
        <div class="value">{{ $data['name'] }}</div>
    </div>

    <div class="info-row">
        <div class="label">Email:</div>
        <div class="value">{{ $data['email'] }}</div>
    </div>

    <div class="info-row">
        <div class="label">Phone:</div>
        <div class="value">{{ $data['phone'] }}</div>
    </div>

    <div class="info-row">
        <div class="label">Subject:</div>
        <div class="value">{{ $data['subject'] }}</div>
    </div>

    <div class="info-row">
        <div class="label">Message:</div>
        <div class="message-box">
            {{ $data['message'] }}
        </div>
    </div>

    <div class="footer">
        <p>This email was sent from WorldMakers.in contact form</p>
        <p>© 2022 WorldMakers.in - All Rights Reserved</p>
    </div>
</div>
</body>
</html>