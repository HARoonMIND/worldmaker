@extends('layouts.app')

@section('title', 'Purchase Subscription')

@section('content')
    <!-- Page Header -->
    <section style="background: linear-gradient(135deg, #368ba2 0%, #00b19e 100%); color: white; padding: 60px 0; text-align: center;">
        <div class="container">
            <h1 style="font-size: 42px; font-weight: 700;">Purchase Subscription</h1>
            <p>Choose the perfect plan for your needs</p>
        </div>
    </section>

    <!-- Subscription Plans -->
    <section style="padding: 60px 0; background: #f8f9fa;">
        <div class="container">
            <div class="subscription-main">
                <!-- Student Subscription Plan Section -->
                <div class="plans-section student-section">
                    <h2 class="section-title">Student Subscription Plan</h2>

                    <div class="plans-grid student-grid">
                        <!-- FREE Plan -->
                        <div class="plan-card student-free-plan">
                            <div class="plan-header">
                                <h3>FREE</h3>
                            </div>
                            <div class="plan-price">
                                <span class="strikethrough">₹10</span>
                                <div class="price-wrapper">
                                    <span class="currency">₹</span>
                                    <span class="price">0</span>
                                </div>
                                <span class="duration">Monthly</span>
                            </div>
                            <div class="plan-features">
                                <p>Max 5 Jobs Apply</p>
                                <p>Technical / Non-technical</p>
                            </div>
                            <div class="plan-footer">
                                <button class="btn-plan" onclick="redirectToCheckout('FREE', 0)">BUY NOW</button>
                            </div>
                        </div>

                        <!-- PAID Plan -->
                        <div class="plan-card student-paid-plan">
                            <div class="popular-badge">PAID POPULAR</div>
                            <div class="plan-header">
                                <h3>PAID</h3>
                            </div>
                            <div class="plan-price">
                                <div class="price-wrapper">
                                    <span class="currency">₹</span>
                                    <span class="price">10</span>
                                </div>
                                <span class="duration">Monthly</span>
                            </div>
                            <div class="plan-features">
                                <p>Apply Unlimited job Technical</p>
                                <p>Apply Unlimited job Non-technical</p>
                            </div>
                            <div class="plan-footer">
                                <button class="btn-plan" onclick="redirectToCheckout('PAID', 10)">BUY NOW</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Company/Supplier Plans Section -->
                <div class="plans-section company-section">
                    <h2 class="section-title">Company / Supplier Subscription Plan</h2>

                    <div class="plans-grid company-grid">
                        <!-- FREE Plan -->
                        <div class="plan-card free-plan">
                            <div class="plan-header">
                                <h3>FREE</h3>
                            </div>
                            <div class="plan-price">
                                <span class="strikethrough">₱10</span>
                                <div class="price-wrapper">
                                    <span class="currency">₱</span>
                                    <span class="price">0</span>
                                </div>
                                <span class="duration">Monthly</span>
                            </div>
                            <div class="plan-features">
                                <p>4 Job Posting</p>
                                <p>0 - Resume Download</p>
                            </div>
                            <div class="plan-footer">
                                <button class="btn-plan" onclick="redirectToCheckout('FREE', 0)">BUY NOW</button>
                            </div>
                        </div>

                        <!-- SILVER Plan -->
                        <div class="plan-card silver-plan">
                            <div class="plan-header">
                                <h3>SILVER</h3>
                            </div>
                            <div class="plan-price">
                                <div class="price-wrapper">
                                    <span class="currency">₱</span>
                                    <span class="price">49</span>
                                    <span class="decimal">.00*</span>
                                </div>
                                <span class="duration">Monthly</span>
                            </div>
                            <div class="plan-features">
                                <p>10 Job Posting</p>
                                <p>10 - Resume Download</p>
                            </div>
                            <div class="plan-footer">
                                <button class="btn-plan" onclick="redirectToCheckout('Silver', 49)">BUY NOW</button>
                            </div>
                        </div>

                        <!-- GOLD Plan -->
                        <div class="plan-card gold-plan">
                            <div class="popular-badge">POPULAR</div>
                            <div class="plan-header">
                                <h3>GOLD</h3>
                            </div>
                            <div class="plan-price">
                                <div class="price-wrapper">
                                    <span class="currency">₱</span>
                                    <span class="price">99</span>
                                </div>
                                <span class="duration">Monthly</span>
                            </div>
                            <div class="plan-features">
                                <p>30 job Posting</p>
                                <p>25 - Resume Download</p>
                            </div>
                            <div class="plan-footer">
                                <button class="btn-plan" onclick="redirectToCheckout('Gold', 99)">BUY NOW</button>
                            </div>
                        </div>

                        <!-- DIAMOND Plan -->
                        <div class="plan-card diamond-plan">
                            <div class="popular-badge">POPULAR</div>
                            <div class="plan-header">
                                <h3>DIAMOND</h3>
                            </div>
                            <div class="plan-price">
                                <div class="price-wrapper">
                                    <span class="currency">₱</span>
                                    <span class="price">149</span>
                                </div>
                                <span class="duration">Monthly</span>
                            </div>
                            <div class="plan-features">
                                <p>60 job Posting</p>
                                <p>40 - Resume Download</p>
                            </div>
                            <div class="plan-footer">
                                <button class="btn-plan" onclick="redirectToCheckout('Diamond', 149)">BUY NOW</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

<style>
    .subscription-main {
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, sans-serif;
    }

    .plans-section {
        max-width: 1200px;
        margin: 0 auto 60px;
    }

    .plans-section:last-child {
        margin-bottom: 0;
    }

    .section-title {
        text-align: center;
        color: #368ba2;
        font-size: 28px;
        font-weight: 600;
        margin-bottom: 40px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .plans-grid {
        display: grid;
        gap: 20px;
    }

    .student-grid {
        grid-template-columns: repeat(2, 1fr);
        max-width: 650px;
        margin: 0 auto;
    }

    .company-grid {
        grid-template-columns: repeat(4, 1fr);
    }

    /* Plan Card Base Styles */
    .plan-card {
        background: white;
        border-radius: 12px;
        overflow: hidden;
        position: relative;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    }

    .plan-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    }

    /* Popular Badge */
    .popular-badge {
        position: absolute;
        top: 15px;
        right: -30px;
        background: #ff4757;
        color: white;
        padding: 5px 30px;
        font-size: 12px;
        font-weight: bold;
        transform: rotate(45deg);
        z-index: 10;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    /* Student Plan Specific Badge */
    .student-paid-plan .popular-badge {
        background: #c41e3a;
        right: -25px;
        padding: 5px 25px;
    }

    /* Plan Header */
    .plan-header {
        padding: 25px 20px 15px;
        text-align: center;
    }

    .plan-header h3 {
        font-size: 24px;
        font-weight: 700;
        margin: 0;
        letter-spacing: 1px;
    }

    /* Student Plan Colors */
    .student-free-plan .plan-header h3 {
        color: #00d2d3;
    }

    .student-paid-plan .plan-header h3 {
        color: #c41e3a;
    }

    /* Company Plan Colors */
    .free-plan .plan-header h3 {
        color: #00d2d3;
    }

    .silver-plan .plan-header h3 {
        color: #8395a7;
    }

    .gold-plan .plan-header h3 {
        color: #ff9f43;
    }

    .diamond-plan .plan-header h3 {
        color: #10ac84;
    }

    /* Plan Price */
    .plan-price {
        text-align: center;
        padding: 0 20px 20px;
        border-bottom: 1px solid #f1f2f6;
    }

    .strikethrough {
        display: block;
        color: #b2bec3;
        text-decoration: line-through;
        font-size: 14px;
        margin-bottom: 5px;
    }

    .price-wrapper {
        display: flex;
        align-items: flex-start;
        justify-content: center;
        gap: 2px;
        margin-bottom: 5px;
    }

    .currency {
        font-size: 20px;
        font-weight: 600;
        margin-top: 5px;
    }

    .price {
        font-size: 48px;
        font-weight: 700;
        line-height: 1;
    }

    .decimal {
        font-size: 20px;
        font-weight: 600;
        margin-top: 5px;
    }

    .duration {
        display: block;
        color: #7f8c8d;
        font-size: 14px;
        text-transform: uppercase;
    }

    /* Price Colors - Student */
    .student-free-plan .currency,
    .student-free-plan .price {
        color: #00d2d3;
    }

    .student-paid-plan .currency,
    .student-paid-plan .price {
        color: #c41e3a;
    }

    /* Price Colors - Company */
    .free-plan .currency,
    .free-plan .price,
    .free-plan .decimal {
        color: #00d2d3;
    }

    .silver-plan .currency,
    .silver-plan .price,
    .silver-plan .decimal {
        color: #8395a7;
    }

    .gold-plan .currency,
    .gold-plan .price,
    .gold-plan .decimal {
        color: #ff9f43;
    }

    .diamond-plan .currency,
    .diamond-plan .price,
    .diamond-plan .decimal {
        color: #10ac84;
    }

    /* Plan Features */
    .plan-features {
        padding: 20px;
    }

    .plan-features p {
        color: #2c3e50;
        font-size: 14px;
        padding: 8px 0;
        margin: 0;
        border-bottom: 1px solid #f1f2f6;
        text-align: center;
    }

    .plan-features p:last-child {
        border-bottom: none;
    }

    /* Plan Footer */
    .plan-footer {
        padding: 0 20px 20px;
    }

    .btn-plan {
        width: 100%;
        padding: 12px 0;
        border: none;
        border-radius: 6px;
        font-size: 14px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    /* Button Colors - Student */
    .student-free-plan .btn-plan {
        background: #00d2d3;
        color: white;
    }

    .student-free-plan .btn-plan:hover {
        background: #00b5b6;
    }

    .student-paid-plan .btn-plan {
        background: #c41e3a;
        color: white;
    }

    .student-paid-plan .btn-plan:hover {
        background: #a01830;
    }

    /* Button Colors - Company */
    .free-plan .btn-plan {
        background: #00d2d3;
        color: white;
    }

    .free-plan .btn-plan:hover {
        background: #00b5b6;
    }

    .silver-plan .btn-plan {
        background: #8395a7;
        color: white;
    }

    .silver-plan .btn-plan:hover {
        background: #6c7a8a;
    }

    .gold-plan .btn-plan {
        background: #ff9f43;
        color: white;
    }

    .gold-plan .btn-plan:hover {
        background: #ff8c1a;
    }

    .diamond-plan .btn-plan {
        background: #10ac84;
        color: white;
    }

    .diamond-plan .btn-plan:hover {
        background: #0e8f6d;
    }

    /* Responsive Design */
    @media (max-width: 1024px) {
        .company-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }
        
        .student-grid {
            max-width: 500px;
        }
    }

    @media (max-width: 768px) {
        .student-grid {
            grid-template-columns: 1fr;
            max-width: 400px;
        }
        
        .company-grid {
            grid-template-columns: 1fr;
            max-width: 400px;
            margin: 0 auto;
        }
        
        .section-title {
            font-size: 24px;
        }
        
        .plan-header h3 {
            font-size: 22px;
        }
        
        .price {
            font-size: 42px;
        }
    }

    @media (max-width: 480px) {
        .section-title {
            font-size: 20px;
            margin-bottom: 25px;
        }

        .price {
            font-size: 36px;
        }
        
        .plans-section {
            margin-bottom: 40px;
        }
    }
</style>

<script>
    function redirectToCheckout(planName, amount) {
        // Encode the plan name to handle spaces and special characters
        const encodedPlanName = encodeURIComponent(planName);
        // Redirect to checkout page with plan details
        window.location.href = '/checkout?plan=' + encodedPlanName + '&amount=' + amount;
    }
</script>
@endsection
