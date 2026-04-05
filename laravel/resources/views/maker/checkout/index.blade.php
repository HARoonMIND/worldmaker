@extends("maker.layouts.app")

@section("contentheader_title")
    Checkout - {{ $plan_name }} Plan
@endsection

@section("main-content")

<div class="checkout-wrapper">
    <div class="container">
        <!-- Coupon Section -->
        <div class="coupon-section">
            <div class="coupon-toggle">
                Have a coupon? <a href="javascript:void(0)" id="coupon-link">Click here to enter your code</a>
            </div>
            <div id="coupon-form" class="coupon-form" style="display: none;">
                <div class="input-group">
                    <input type="text" name="coupon_code" class="form-control" placeholder="Coupon code" value="{{ old('coupon_code') }}">
                    <button class="btn btn-apply" type="button">Apply coupon</button>
                </div>
            </div>
        </div>

        <form id="checkout-form" method="POST" action="/checkout">
            @csrf

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <input type="hidden" name="plan_name" value="{{ $plan_name }}">
            <input type="hidden" name="amount" value="{{ $amount }}">

            <div class="row">
                <!-- Left Column - Billing Details -->
                <div class="col-md-8">
                    <div class="billing-section">
                        <h3 class="section-title">Billing details</h3>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input type="text" name="first_name" class="form-control @error('first_name') is-invalid @enderror" placeholder="First name" value="{{ old('first_name') }}" required>
                                    @error('first_name')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input type="text" name="last_name" class="form-control @error('last_name') is-invalid @enderror" placeholder="Last name" value="{{ old('last_name') }}" required>
                                    @error('last_name')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <input type="text" name="company_name" class="form-control @error('company_name') is-invalid @enderror" placeholder="Company name (optional)" value="{{ old('company_name') }}">
                            @error('company_name')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <select name="country" class="form-control @error('country') is-invalid @enderror" required>
                                <option value="India" {{ old('country', 'India') == 'India' ? 'selected' : '' }}>India</option>
                                <option value="United States" {{ old('country') == 'United States' ? 'selected' : '' }}>United States</option>
                                <option value="United Kingdom" {{ old('country') == 'United Kingdom' ? 'selected' : '' }}>United Kingdom</option>
                                <option value="Canada" {{ old('country') == 'Canada' ? 'selected' : '' }}>Canada</option>
                                <option value="Australia" {{ old('country') == 'Australia' ? 'selected' : '' }}>Australia</option>
                            </select>
                            @error('country')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <input type="text" name="address" class="form-control @error('address') is-invalid @enderror" placeholder="House number and street name" value="{{ old('address') }}" required>
                            @error('address')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input type="text" name="house_number" class="form-control @error('house_number') is-invalid @enderror" placeholder="House number" value="{{ old('house_number') }}" required>
                                    @error('house_number')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input type="text" name="city" class="form-control @error('city') is-invalid @enderror" placeholder="City / Town" value="{{ old('city') }}" required>
                                    @error('city')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <select name="state" class="form-control @error('state') is-invalid @enderror" required>
                                        <option value="" disabled selected>State</option>
                                        <option value="Uttar Pradesh" {{ old('state') == 'Uttar Pradesh' ? 'selected' : '' }}>Uttar Pradesh</option>
                                        <option value="Delhi" {{ old('state') == 'Delhi' ? 'selected' : '' }}>Delhi</option>
                                        <option value="Maharashtra" {{ old('state') == 'Maharashtra' ? 'selected' : '' }}>Maharashtra</option>
                                        <option value="Karnataka" {{ old('state') == 'Karnataka' ? 'selected' : '' }}>Karnataka</option>
                                        <option value="Tamil Nadu" {{ old('state') == 'Tamil Nadu' ? 'selected' : '' }}>Tamil Nadu</option>
                                    </select>
                                    @error('state')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input type="text" name="pin_code" class="form-control @error('pin_code') is-invalid @enderror" placeholder="PIN Code" value="{{ old('pin_code') }}" required>
                                    @error('pin_code')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input type="tel" name="phone" class="form-control @error('phone') is-invalid @enderror" placeholder="Phone" value="{{ old('phone') }}" required>
                                    @error('phone')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" placeholder="Email address" value="{{ old('email') }}" required>
                                    @error('email')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Additional Information -->
                        <div class="additional-info">
                            <h4 class="sub-section-title">Additional information</h4>
                            <div class="form-group">
                                <textarea name="order_notes" class="form-control" rows="4" placeholder="Order notes (optional)">{{ old('order_notes') }}</textarea>
                                <small class="text-muted">Notes about your order, e.g. special notes for delivery.</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column - Order Summary -->
                <div class="col-md-4">
                    <div class="order-summary">
                        <h3 class="section-title">Your order</h3>

                        <table class="order-table">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        {{ $plan_name }} Plan × 1
                                    </td>
                                    <td>₹{{ number_format($amount, 2) }}</td>
                                </tr>
                                @if ($amount > 0)
                                    <tr>
                                        <td>Browse: Unlimited</td>
                                        <td>₹5.00</td>
                                    </tr>
                                    <tr>
                                        <td>Apply:</td>
                                        <td>₹0.00</td>
                                    </tr>
                                @endif
                            </tbody>
                            <tfoot>
                                <tr class="total-row">
                                    <th>Total</th>
                                    <td>
                                        ₹{{ number_format($amount > 0 ? $amount + 5 : 0, 2) }}
                                    </td>
                                </tr>
                            </tfoot>
                        </table>

                        <!-- Payment Method -->
                        <div class="payment-method">
                            <h4 class="sub-section-title">Payment method</h4>

                            @if ($amount > 0)
                                <div class="payment-method__brand">
                                    <img src="{{ asset('la-assets/img/payu-logo.svg') }}" alt="PayU" class="payment-method__logo" />
                                    <div class="payment-method__info">
                                        <strong>PayUBiz</strong>
                                        <p class="payment-notice">
                                            Pay securely by Credit / Debit Card or net banking through PayU.
                                        </p>
                                    </div>
                                </div>

                                <p class="payment-notice">
                                    After you click <strong>Proceed to payment</strong>, you will be redirected to the PayU checkout to complete your payment.
                                </p>
                            @else
                                <p class="payment-notice">
                                    This is a free plan, so no payment is required.
                                </p>
                            @endif

                            <button type="submit" class="btn btn-primary btn-block btn-place-order">
                                {{ $amount > 0 ? 'Proceed to payment' : 'Place order' }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>
    </form>
    </div>
</div>

@endsection

@section('styles')
<style>
    .checkout-wrapper {
        background: #f8f9fa;
        padding: 40px 0;
        min-height: calc(100vh - 200px);
    }

    .payment-method__brand {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 15px 15px 10px;
        border: 1px solid rgba(0, 0, 0, 0.08);
        border-radius: 8px;
        margin-bottom: 12px;
        background: #fff;
    }

    .payment-method__logo {
        height: 40px;
        width: auto;
    }

    .payment-method__info {
        flex: 1;
    }

    .payment-method__info strong {
        display: block;
        font-size: 16px;
        margin-bottom: 4px;
    }

    /* Coupon Section */
    .coupon-section {
        background: #fff3cd;
        border: 1px dashed #856404;
        border-radius: 4px;
        padding: 15px;
        margin-bottom: 30px;
    }

    .coupon-toggle {
        color: #856404;
        font-size: 14px;
    }

    .coupon-toggle a {
        color: #856404;
        text-decoration: underline;
        cursor: pointer;
        font-weight: 600;
    }

    .coupon-form {
        margin-top: 15px;
    }

    .btn-apply {
        background: #856404;
        color: white;
        border: none;
        padding: 8px 20px;
    }

    .btn-apply:hover {
        background: #6d5303;
        color: white;
    }

    /* Billing Section */
    .billing-section {
        background: white;
        padding: 30px;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }

    .section-title {
        font-size: 20px;
        font-weight: 600;
        color: #333;
        margin-bottom: 25px;
        padding-bottom: 10px;
        border-bottom: 1px solid #dee2e6;
    }

    .sub-section-title {
        font-size: 16px;
        font-weight: 600;
        color: #495057;
        margin: 20px 0 15px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-control {
        border: 1px solid #ced4da;
        border-radius: 4px;
        padding: 10px 12px;
        height: auto;
        font-size: 14px;
    }

    .form-control:focus {
        border-color: #80bdff;
        box-shadow: 0 0 0 0.2rem rgba(0,123,255,.25);
    }

    .invalid-feedback {
        display: block;
        font-size: 12px;
        color: #dc3545;
        margin-top: 5px;
    }

    select.form-control {
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%23333' d='M6 8L1 3h10z'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 12px center;
        padding-right: 30px;
    }

    /* Additional Info */
    .additional-info {
        margin-top: 30px;
        padding-top: 20px;
        border-top: 1px solid #dee2e6;
    }

    textarea.form-control {
        resize: vertical;
        min-height: 100px;
    }

    /* Order Summary */
    .order-summary {
        background: white;
        padding: 30px;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        position: sticky;
        top: 20px;
    }

    .order-table {
        width: 100%;
        margin-bottom: 25px;
    }

    .order-table th {
        font-size: 14px;
        font-weight: 600;
        color: #495057;
        padding: 10px 0;
        border-bottom: 2px solid #dee2e6;
    }

    .order-table td {
        padding: 10px 0;
        border-bottom: 1px solid #dee2e6;
        font-size: 14px;
    }

    .order-table td:last-child,
    .order-table th:last-child {
        text-align: right;
    }

    .total-row {
        background: #f8f9fa;
    }

    .total-row th,
    .total-row td {
        padding: 15px 0;
        font-size: 16px;
        font-weight: 700;
        border-top: 2px solid #dee2e6;
    }

    /* Payment Method */
    .payment-method {
        margin-top: 20px;
    }

    .payment-notice {
        font-size: 13px;
        color: #6c757d;
        margin: 15px 0;
        line-height: 1.6;
    }

    .privacy-link {
        color: #007bff;
        text-decoration: none;
    }

    .privacy-link:hover {
        text-decoration: underline;
    }

    .btn-place-order {
        background: #2c7aa3;
        border: none;
        padding: 12px 20px;
        font-size: 16px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        width: 100%;
    }

    .btn-place-order:hover {
        background: #1f5a7a;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .billing-section,
        .order-summary {
            padding: 20px;
        }

        .order-summary {
            margin-top: 20px;
        }
    }

    /* Bootstrap overrides */
    .container {
        max-width: 1140px;
        padding: 0 15px;
    }

    .row {
        margin-right: -15px;
        margin-left: -15px;
    }

    .col-md-6,
    .col-md-8,
    .col-md-4 {
        padding-right: 15px;
        padding-left: 15px;
    }
</style>
@endsection

@section('scripts')
<script>
    document.getElementById('coupon-link').addEventListener('click', function() {
        var couponForm = document.getElementById('coupon-form');
        if (couponForm.style.display === 'none') {
            couponForm.style.display = 'block';
        } else {
            couponForm.style.display = 'none';
        }
    });
</script>
@endsection