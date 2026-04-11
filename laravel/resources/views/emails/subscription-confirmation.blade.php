<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subscription Confirmation - WorldMakers.in</title>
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
        .success-badge {
            display: inline-block;
            background-color: #10ac84;
            color: #ffffff;
            padding: 10px 25px;
            border-radius: 25px;
            font-size: 14px;
            font-weight: bold;
            margin-top: 15px;
        }
        .content {
            padding: 30px;
            color: #333333;
        }
        .content h2 {
            color: #368ba2;
            margin-top: 0;
        }
        .order-details {
            background-color: #f8f9fa;
            border: 2px solid #368ba2;
            border-radius: 6px;
            padding: 20px;
            margin: 20px 0;
        }
        .order-details h3 {
            margin-top: 0;
            color: #368ba2;
            border-bottom: 2px solid #e9ecef;
            padding-bottom: 10px;
        }
        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #e9ecef;
        }
        .detail-row:last-child {
            border-bottom: none;
        }
        .detail-label {
            font-weight: bold;
            color: #555;
        }
        .detail-value {
            color: #333;
        }
        .plan-name {
            font-size: 18px;
            font-weight: bold;
            color: #368ba2;
        }
        .amount {
            font-size: 20px;
            font-weight: bold;
            color: #10ac84;
        }
        .status-paid {
            display: inline-block;
            background-color: #10ac84;
            color: #ffffff;
            padding: 5px 15px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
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
        .features {
            background-color: #e8f4f8;
            border-radius: 6px;
            padding: 15px 20px;
            margin: 20px 0;
        }
        .features h4 {
            margin-top: 0;
            color: #368ba2;
        }
        .features ul {
            margin: 0;
            padding-left: 20px;
        }
        .features li {
            margin: 5px 0;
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
        .contact-info {
            background-color: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 15px;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="header">
            <h1>Subscription Confirmation</h1>
            <div class="success-badge">✓ PAYMENT SUCCESSFUL</div>
        </div>
        
        <div class="content">
            <h2>Hello {{ $order->first_name }} {{ $order->last_name }},</h2>
            
            <p>Thank you for subscribing to <strong>WorldMakers.in</strong>! Your payment has been successfully processed and your subscription is now active.</p>
            
            <div class="order-details">
                <h3>Order Details</h3>
                
                <div class="detail-row">
                    <span class="detail-label">Order ID:</span>
                    <span class="detail-value">#{{ $order->id }}</span>
                </div>
                
                <div class="detail-row">
                    <span class="detail-label">Plan:</span>
                    <span class="detail-value plan-name">{{ $order->plan_name }}</span>
                </div>
                
                <div class="detail-row">
                    <span class="detail-label">Amount Paid:</span>
                    <span class="detail-value amount">₹{{ number_format($order->amount, 2) }}</span>
                </div>
                
                <div class="detail-row">
                    <span class="detail-label">Status:</span>
                    <span class="detail-value"><span class="status-paid">COMPLETED</span></span>
                </div>
                
                <div class="detail-row">
                    <span class="detail-label">Date:</span>
                    <span class="detail-value">{{ $order->created_at->format('F d, Y h:i A') }}</span>
                </div>
            </div>
            
            @if($order->plan_name == 'FREE')
            <div class="features">
                <h4>Your FREE Plan Includes:</h4>
                <ul>
                    <li>Max 5 Jobs Apply (for Students)</li>
                    <li>4 Job Postings (for Companies)</li>
                    <li>Technical and Non-technical job categories</li>
                </ul>
            </div>
            @elseif($order->plan_name == 'PAID')
            <div class="features">
                <h4>Your PAID Plan Includes:</h4>
                <ul>
                    <li>Unlimited Job Applications (for Students)</li>
                    <li>Technical and Non-technical job categories</li>
                    <li>Browse unlimited jobs</li>
                </ul>
            </div>
            @elseif($order->plan_name == 'SILVER')
            <div class="features">
                <h4>Your SILVER Plan Includes:</h4>
                <ul>
                    <li>10 Job Postings</li>
                    <li>10 Resume Downloads</li>
                    <li>Priority support</li>
                </ul>
            </div>
            @elseif($order->plan_name == 'GOLD')
            <div class="features">
                <h4>Your GOLD Plan Includes:</h4>
                <ul>
                    <li>30 Job Postings</li>
                    <li>25 Resume Downloads</li>
                    <li>Priority support</li>
                    <li>Featured job listings</li>
                </ul>
            </div>
            @elseif($order->plan_name == 'DIAMOND')
            <div class="features">
                <h4>Your DIAMOND Plan Includes:</h4>
                <ul>
                    <li>60 Job Postings</li>
                    <li>40 Resume Downloads</li>
                    <li>Priority support</li>
                    <li>Featured job listings</li>
                    <li>Advanced analytics</li>
                </ul>
            </div>
            @endif
            
            <center>
                <a href="{{ url('/dashboard') }}" class="button">Access Your Dashboard</a>
            </center>
            
            <div class="contact-info">
                <strong>Need Help?</strong><br>
                If you have any questions about your subscription or need assistance, please contact our support team at 
                <a href="mailto:support@worldmakers.in">support@worldmakers.in</a>
            </div>
            
            <p>Thank you for choosing WorldMakers.in!</p>
            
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
