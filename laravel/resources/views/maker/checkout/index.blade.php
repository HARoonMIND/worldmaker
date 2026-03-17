@extends("hr.layouts.app")

@section("contentheader_title")
    Checkout - {{ $plan_name }} Plan
@endsection

@section("main-content")

<div class="checkout-container">
    <div class="checkout-content">
        <!-- Coupon Section -->
        <div class="coupon-section">
            <p class="coupon-text">Have a coupon? <a href="javascript:void(0)" id="coupon-toggle">Click here to enter your code</a></p>
            <div id="coupon-form" class="coupon-form" style="display: none;">
                <input type="text" placeholder="Enter your coupon code" id="coupon-input" class="form-control">
            </div>
        </div>

        <div class="checkout-row">
            <!-- Left Column: Billing Details & Additional Info -->
            <div class="checkout-left">
                <!-- Billing Details -->
                <div class="checkout-section">
                    <h3 class="section-heading">Billing details</h3>
                    <form id="checkout-form" method="POST" action="/checkout">
                        @csrf

                        <input type="hidden" name="plan_name" value="{{ $plan_name }}">
                        <input type="hidden" name="amount" value="{{ $amount }}">

                        <div class="form-group">
                            <input type="text" name="first_name" placeholder="First name" class="form-control @error('first_name') is-invalid @enderror" value="{{ old('first_name') }}" required>
                            @error('first_name')
                                <span class="error-text">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <input type="text" name="last_name" placeholder="Last name" class="form-control @error('last_name') is-invalid @enderror" value="{{ old('last_name') }}" required>
                            @error('last_name')
                                <span class="error-text">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <input type="text" name="company_name" placeholder="Company name" class="form-control @error('company_name') is-invalid @enderror" value="{{ old('company_name') }}">
                            @error('company_name')
                                <span class="error-text">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <select name="country" class="form-control @error('country') is-invalid @enderror" required>
                                <option value="India">India</option>
                                <option value="United States">United States</option>
                                <option value="United Kingdom">United Kingdom</option>
                                <option value="Canada">Canada</option>
                                <option value="Australia">Australia</option>
                                <option value="Other">Other</option>
                            </select>
                            @error('country')
                                <span class="error-text">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <input type="text" name="address" placeholder="House number and street name" class="form-control @error('address') is-invalid @enderror" value="{{ old('address') }}" required>
                            @error('address')
                                <span class="error-text">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <input type="text" name="city" placeholder="City" class="form-control @error('city') is-invalid @enderror" value="{{ old('city') }}" required>
                            @error('city')
                                <span class="error-text">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <input type="text" name="state" placeholder="State / Province" class="form-control @error('state') is-invalid @enderror" value="{{ old('state') }}" required>
                            @error('state')
                                <span class="error-text">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <input type="text" name="pin_code" placeholder="PIN Code" class="form-control @error('pin_code') is-invalid @enderror" value="{{ old('pin_code') }}" required>
                            @error('pin_code')
                                <span class="error-text">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <input type="tel" name="phone" placeholder="Phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone') }}" required>
                            @error('phone')
                                <span class="error-text">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <input type="email" name="email" placeholder="Email address" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required>
                            @error('email')
                                <span class="error-text">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Additional Information -->
                        <div class="checkout-section additional-section">
                            <h3 class="section-heading">Additional information</h3>
                            
                            <div class="form-group">
                                <label>Order notes (optional)</label>
                                <textarea name="order_notes" placeholder="Notes about your order, e.g. special notes for delivery" class="form-control @error('order_notes') is-invalid @enderror" rows="4">{{ old('order_notes') }}</textarea>
                                @error('order_notes')
                                    <span class="error-text">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <!-- Submit button will be at the bottom -->
                    </form>
                </div>
            </div>

            <!-- Right Column: Order Summary & Payment -->
            <div class="checkout-right">
                <!-- Your Order -->
                <div class="checkout-section order-summary">
                    <h3 class="section-heading">Your order</h3>

                    <div class="order-item">
                        <div>
                            <strong class="product-name">{{ $plan_name }} Plan</strong>
                            <small class="text-muted">× 1</small>
                        </div>
                        <strong class="price">₹{{ number_format($amount, 2) }}</strong>
                    </div>

                    <div class="order-divider"></div>

                    <div class="order-summary-row">
                        <span>Subtotal:</span>
                        <span class="price">₹{{ number_format($amount, 2) }}</span>
                    </div>

                    <div class="order-summary-row total-row">
                        <span>Total:</span>
                        <span class="price" id="total-amount">₹{{ number_format($amount, 2) }}</span>
                    </div>
                </div>

                <!-- Payment Method -->
                <div class="checkout-section payment-section">
                    <h3 class="section-heading">Payment method</h3>

                    <p class="payment-notice">
                        Your personal data will be used to process your order, support your experience throughout this website, and for other purposes described in our <a href="#" class="policy-link">privacy policy</a>.
                    </p>

                    <button type="submit" form="checkout-form" class="btn-place-order">Place order</button>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('styles')
    <style>
        .checkout-container {
            background: #f8f9fa;
            padding: 40px 20px;
            min-height: calc(100vh - 200px);
        }

        .checkout-content {
            max-width: 1200px;
            margin: 0 auto;
        }

        /* Coupon Section */
        .coupon-section {
            background: #f0f8ff;
            border: 3px solid #0093cc;
            border-top: none;
            padding: 20px;
            margin-bottom: 30px;
            border-radius: 4px;
        }

        .coupon-text {
            margin: 0;
            color: #0093cc;
            font-size: 14px;
        }

        .coupon-text a {
            color: #0093cc;
            text-decoration: none;
            cursor: pointer;
        }

        .coupon-text a:hover {
            text-decoration: underline;
        }

        .coupon-form {
            margin-top: 15px;
        }

        /* Checkout Layout */
        .checkout-row {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 30px;
        }

        .checkout-left,
        .checkout-right {
            background: white;
            padding: 30px;
            border-radius: 4px;
        }

        .checkout-section {
            margin-bottom: 30px;
        }

        .checkout-section:last-child {
            margin-bottom: 0;
        }

        .section-heading {
            font-size: 18px;
            font-weight: 600;
            color: #2c7aa3;
            margin-bottom: 20px;
            margin-top: 0;
        }

        /* Form Styling */
        .form-group {
            margin-bottom: 15px;
        }

        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
            font-family: inherit;
            transition: border-color 0.3s;
        }

        .form-control:focus {
            outline: none;
            border-color: #2c7aa3;
            box-shadow: 0 0 0 2px rgba(44, 122, 163, 0.1);
        }

        .form-control.is-invalid {
            border-color: #dc3545;
        }

        .form-control::placeholder {
            color: #999;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
            font-size: 14px;
        }

        .error-text {
            color: #dc3545;
            font-size: 12px;
            margin-top: 4px;
            display: block;
        }

        /* Additional Section */
        .additional-section {
            margin-top: 30px;
            padding-top: 30px;
            border-top: 1px solid #eee;
        }

        /* Order Summary */
        .order-summary {
            border: 1px solid #ddd;
            padding: 20px;
            background: #f9f9f9;
        }

        .order-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid #e0e0e0;
        }

        .product-name {
            font-size: 14px;
            color: #333;
        }

        .product-name + small {
            display: block;
            color: #999;
            font-size: 12px;
            margin-top: 3px;
        }

        .price {
            font-weight: 700;
            color: #2c7aa3;
            font-size: 16px;
        }

        .order-divider {
            height: 1px;
            background: #e0e0e0;
            margin: 15px 0;
        }

        .order-summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            font-size: 14px;
            color: #666;
        }

        .total-row {
            font-size: 16px;
            font-weight: 700;
            color: #333;
            padding-top: 10px;
            border-top: 2px solid #ddd;
        }

        /* Payment Section */
        .payment-section {
            margin-top: 30px;
        }

        .payment-notice {
            font-size: 12px;
            color: #666;
            margin-bottom: 20px;
            line-height: 1.6;
        }

        .policy-link {
            color: #2c7aa3;
            text-decoration: none;
        }

        .policy-link:hover {
            text-decoration: underline;
        }

        /* Button */
        .btn-place-order {
            width: 100%;
            padding: 12px 24px;
            background: #2c7aa3;
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .btn-place-order:hover {
            background: #1f5578;
            box-shadow: 0 4px 12px rgba(44, 122, 163, 0.3);
        }

        .btn-place-order:active {
            transform: scale(0.98);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .checkout-row {
                grid-template-columns: 1fr;
            }

            .checkout-left,
            .checkout-right {
                padding: 20px;
            }

            .section-heading {
                font-size: 16px;
            }
        }

    </style>
@endsection
