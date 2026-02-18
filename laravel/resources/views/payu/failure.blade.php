<!DOCTYPE html>
<html>
<head>
    <title>Payment Failed - PayU</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }
        .failure-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.2);
            max-width: 600px;
            width: 100%;
            padding: 40px;
            text-align: center;
        }
        .error-circle {
            width: 80px;
            height: 80px;
            margin: 0 auto 30px;
            border-radius: 50%;
            background: #f44336;
            display: flex;
            align-items: center;
            justify-content: center;
            animation: scaleIn 0.5s ease-in-out;
        }
        .error-mark {
            position: relative;
            width: 50px;
            height: 50px;
        }
        .error-mark::before,
        .error-mark::after {
            content: '';
            position: absolute;
            width: 4px;
            height: 40px;
            background: white;
            border-radius: 2px;
            top: 5px;
            left: 23px;
        }
        .error-mark::before {
            transform: rotate(45deg);
        }
        .error-mark::after {
            transform: rotate(-45deg);
        }
        @keyframes scaleIn {
            0% { transform: scale(0); }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); }
        }
        h1 {
            color: #f44336;
            margin-bottom: 15px;
            font-size: 32px;
        }
        .message {
            color: #666;
            margin-bottom: 30px;
            font-size: 16px;
            line-height: 1.6;
        }
        .error-details {
            background: #fff3cd;
            border: 1px solid #ffc107;
            border-radius: 10px;
            padding: 20px;
            margin: 30px 0;
            text-align: left;
        }
        .error-title {
            font-weight: 600;
            color: #856404;
            margin-bottom: 10px;
            font-size: 16px;
        }
        .error-text {
            color: #856404;
            font-size: 14px;
            line-height: 1.5;
        }
        .details {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 25px;
            margin: 30px 0;
            text-align: left;
        }
        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid #e0e0e0;
        }
        .detail-row:last-child {
            border-bottom: none;
        }
        .detail-label {
            font-weight: 600;
            color: #333;
        }
        .detail-value {
            color: #666;
            text-align: right;
        }
        .btn-container {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 30px;
        }
        .btn {
            display: inline-block;
            color: white;
            padding: 15px 30px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 600;
            transition: transform 0.3s ease;
        }
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .btn-secondary {
            background: #6c757d;
        }
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        .transaction-id {
            background: #ffe5e5;
            padding: 10px;
            border-radius: 5px;
            font-family: monospace;
            word-break: break-all;
        }
        .help-section {
            background: #e3f2fd;
            border-radius: 10px;
            padding: 20px;
            margin-top: 30px;
        }
        .help-section h3 {
            color: #1976d2;
            margin-bottom: 15px;
            font-size: 18px;
        }
        .help-section ul {
            text-align: left;
            color: #666;
            padding-left: 20px;
        }
        .help-section li {
            margin-bottom: 8px;
            line-height: 1.5;
        }
    </style>
</head>
<body>
    <div class="failure-container">
        <div class="error-circle">
            <div class="error-mark"></div>
        </div>
        
        <h1>Payment Failed</h1>
        <p class="message">
            We're sorry, but your payment could not be processed at this time.
        </p>

        @if(isset($message))
        <div class="error-details">
            <div class="error-title">Error Details:</div>
            <div class="error-text">{{ $message }}</div>
        </div>
        @endif

        @if(isset($response))
        <div class="details">
            <div class="detail-row">
                <span class="detail-label">Transaction ID:</span>
                <span class="detail-value transaction-id">{{ $response['txnid'] ?? 'N/A' }}</span>
            </div>
            @if(isset($response['mihpayid']))
            <div class="detail-row">
                <span class="detail-label">PayU ID:</span>
                <span class="detail-value transaction-id">{{ $response['mihpayid'] }}</span>
            </div>
            @endif
            @if(isset($response['amount']))
            <div class="detail-row">
                <span class="detail-label">Amount:</span>
                <span class="detail-value">₹{{ number_format($response['amount'], 2) }}</span>
            </div>
            @endif
            <div class="detail-row">
                <span class="detail-label">Status:</span>
                <span class="detail-value" style="color: #f44336; font-weight: 600;">{{ $response['status'] ?? 'Failed' }}</span>
            </div>
            @if(isset($response['error']))
            <div class="detail-row">
                <span class="detail-label">Error Code:</span>
                <span class="detail-value">{{ $response['error'] }}</span>
            </div>
            @endif
        </div>
        @endif

        <div class="help-section">
            <h3>What can you do?</h3>
            <ul>
                <li>Check your internet connection and try again</li>
                <li>Verify that you have sufficient balance in your account</li>
                <li>Ensure your card details are correct</li>
                <li>Try using a different payment method</li>
                <li>Contact your bank if the issue persists</li>
            </ul>
        </div>

        <div class="btn-container">
            <a href="{{ url()->previous() }}" class="btn btn-primary">Try Again</a>
            <a href="{{ url('/') }}" class="btn btn-secondary">Go Home</a>
        </div>

        <p style="color: #999; font-size: 13px; margin-top: 30px;">
            If you continue to experience issues, please contact our support team.<br>
            Reference ID: {{ $response['txnid'] ?? 'N/A' }}
        </p>
    </div>
</body>
</html>
