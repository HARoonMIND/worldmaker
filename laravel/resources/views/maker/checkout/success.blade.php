@extends("hr.layouts.app")

@section("contentheader_title")
    Order Success
@endsection

@section("main-content")

<div class="success-container">
    <div class="success-content">
        <div class="success-icon">
            <svg width="80" height="80" viewBox="0 0 80 80" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="40" cy="40" r="40" fill="#00b050"/>
                <path d="M35 50L25 40M35 50L55 30" stroke="white" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>

        <h1 class="success-title">Order Confirmed!</h1>
        <p class="success-message">Thank you for your order. Your subscription to the {{ $order->plan_name }} plan has been successfully created.</p>

        <div class="order-details">
            <h2>Order Details</h2>
            
            <div class="detail-row">
                <span>Order ID:</span>
                <strong>#{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</strong>
            </div>

            <div class="detail-row">
                <span>Plan:</span>
                <strong>{{ $order->plan_name }}</strong>
            </div>

            <div class="detail-row">
                <span>Amount:</span>
                <strong>₹{{ number_format($order->amount, 2) }}</strong>
            </div>

            <div class="detail-row">
                <span>Status:</span>
                <strong class="status-badge">{{ ucfirst($order->status) }}</strong>
            </div>

            <div class="detail-row">
                <span>Email:</span>
                <strong>{{ $order->email }}</strong>
            </div>

            <div class="detail-row">
                <span>Order Date:</span>
                <strong>{{ $order->created_at->format('d M, Y H:i A') }}</strong>
            </div>
        </div>

        <p class="confirmation-email">A confirmation email has been sent to <strong>{{ $order->email }}</strong></p>

        <div class="action-buttons">
            <a href="/subscription/plans" class="btn-continue">Continue Shopping</a>
            <a href="/hr/employee/dashboard" class="btn-dashboard">Go to Dashboard</a>
        </div>
    </div>
</div>

@endsection

@section('styles')
    <style>
        .success-container {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            padding: 60px 20px;
            min-height: calc(100vh - 200px);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .success-content {
            background: white;
            padding: 50px;
            border-radius: 12px;
            max-width: 600px;
            width: 100%;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .success-icon {
            margin-bottom: 30px;
            display: flex;
            justify-content: center;
        }

        .success-title {
            font-size: 32px;
            font-weight: 700;
            color: #333;
            margin: 0 0 15px 0;
        }

        .success-message {
            font-size: 16px;
            color: #666;
            margin-bottom: 40px;
            line-height: 1.6;
        }

        .order-details {
            background: #f8f9fa;
            padding: 25px;
            border-radius: 8px;
            margin-bottom: 30px;
            text-align: left;
        }

        .order-details h2 {
            font-size: 18px;
            color: #333;
            margin: 0 0 20px 0;
            text-align: center;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #e0e0e0;
            font-size: 14px;
        }

        .detail-row:last-child {
            border-bottom: none;
        }

        .detail-row span {
            color: #666;
        }

        .detail-row strong {
            color: #333;
            font-weight: 700;
        }

        .status-badge {
            background: #d4edda;
            color: #155724;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .confirmation-email {
            font-size: 14px;
            color: #666;
            margin-bottom: 30px;
        }

        .action-buttons {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        .btn-continue,
        .btn-dashboard {
            flex: 1;
            padding: 12px 24px;
            border: none;
            border-radius: 4px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-block;
            text-align: center;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .btn-continue {
            background: #2c7aa3;
            color: white;
            min-width: 200px;
        }

        .btn-continue:hover {
            background: #1f5578;
        }

        .btn-dashboard {
            background: #f0f0f0;
            color: #333;
            min-width: 200px;
            border: 2px solid #2c7aa3;
        }

        .btn-dashboard:hover {
            background: #2c7aa3;
            color: white;
        }

        @media (max-width: 768px) {
            .success-content {
                padding: 30px;
            }

            .success-title {
                font-size: 26px;
            }

            .action-buttons {
                flex-direction: column;
            }

            .btn-continue,
            .btn-dashboard {
                width: 100%;
            }
        }

    </style>
@endsection
