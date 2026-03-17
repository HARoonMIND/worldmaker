@extends("hr.layouts.app")

@section("contentheader_title")
    Subscription Plans
@endsection

@section("main-content")

<div class="subscription-main">
    <!-- Company/Supplier Plans Section -->
    <div class="plans-section">
        <h2 class="section-title">Company / supplier Subscription Plan</h2>
        
        <div class="plans-grid">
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
                    <button class="btn-plan">BUY NOW</button>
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
                    <button class="btn-plan">BUY NOW</button>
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
                    <button class="btn-plan">BUY NOW</button>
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
                    <button class="btn-plan">BUY NOW</button>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('styles')
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    .subscription-main {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        min-height: 100vh;
        padding: 40px 20px;
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, sans-serif;
    }

    .plans-section {
        max-width: 1200px;
        margin: 0 auto;
    }

    .section-title {
        text-align: center;
        color: white;
        font-size: 28px;
        font-weight: 600;
        margin-bottom: 40px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .plans-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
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

    /* Plan Colors */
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

    /* Free Plan Specific Price Colors */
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

    /* Button Colors */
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
        .plans-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }
    }

    @media (max-width: 640px) {
        .plans-grid {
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
        .subscription-main {
            padding: 20px 15px;
        }

        .section-title {
            font-size: 20px;
            margin-bottom: 25px;
        }

        .price {
            font-size: 36px;
        }
    }
</style>
@endsection