@extends("hr.layouts.app")

@section("contentheader_title")
    Subscription Plans
@endsection

@section("main-content")
<div class="subscription-container">
    <!-- Student Subscription Plans -->
    <div class="subscription-section">
        <h2 class="section-heading">Student Subscription Plan</h2>
        
        <div class="plans-grid student-plans">
            <!-- FREE Plan -->
            <div class="plan-card">
                <div class="plan-header free-header">
                    <h3>FREE</h3>
                </div>
                <div class="plan-content">
                    <div class="price-section">
                        <span class="strikethrough">₹10</span>
                        <div class="price-display">
                            <span class="currency">₹</span><span class="price">0</span>
                        </div>
                        <p class="monthly">Monthly</p>
                    </div>
                    <div class="features">
                        <p>Max 5 Jobs Apply</p>
                        <p>Technical / Non-technical</p>
                    </div>
                </div>
                <div class="plan-footer free-footer">
                    <button class="btn-plan">BUY NOW</button>
                </div>
            </div>

            <!-- PAID Plan -->
            <div class="plan-card">
                <div class="plan-header paid-header">
                    <h3>PAID</h3>
                    <span class="popular-badge">Popular</span>
                </div>
                <div class="plan-content">
                    <div class="price-section">
                        <div class="price-display">
                            <span class="currency">₹</span><span class="price">10</span>
                        </div>
                        <p class="monthly">Monthly</p>
                    </div>
                    <div class="features">
                        <p>Apply Unlimited job Technical</p>
                        <p>Apply Unlimited job Non-technical</p>
                    </div>
                </div>
                <div class="plan-footer paid-footer">
                    <button class="btn-plan">BUY NOW</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Company/Supplier Subscription Plans -->
    <div class="subscription-section">
        <h2 class="section-heading">Company / supplier Subscription Plan</h2>
        
        <div class="plans-grid company-plans">
            <!-- FREE Plan -->
            <div class="plan-card">
                <div class="plan-header free-header">
                    <h3>FREE</h3>
                </div>
                <div class="plan-content">
                    <div class="price-section">
                        <span class="strikethrough">₹10</span>
                        <div class="price-display">
                            <span class="currency">₹</span><span class="price">0</span>
                        </div>
                        <p class="monthly">Monthly</p>
                    </div>
                    <div class="features">
                        <p>4 Job Posting</p>
                        <p>0 - Resume Download</p>
                    </div>
                </div>
                <div class="plan-footer free-footer">
                    <button class="btn-plan">BUY NOW</button>
                </div>
            </div>

            <!-- SILVER Plan -->
            <div class="plan-card">
                <div class="plan-header silver-header">
                    <h3>SILVER</h3>
                </div>
                <div class="plan-content">
                    <div class="price-section">
                        <div class="price-display">
                            <span class="currency">₹</span><span class="price">49</span><span class="cents">00</span>
                        </div>
                        <p class="monthly">Monthly</p>
                    </div>
                    <div class="features">
                        <p>10 Job Posting</p>
                        <p>10 - Resume Download</p>
                    </div>
                </div>
                <div class="plan-footer silver-footer">
                    <button class="btn-plan">BUY NOW</button>
                </div>
            </div>

            <!-- GOLD Plan -->
            <div class="plan-card">
                <div class="plan-header gold-header">
                    <h3>GOLD</h3>
                    <span class="popular-badge">Popular</span>
                </div>
                <div class="plan-content">
                    <div class="price-section">
                        <div class="price-display">
                            <span class="currency">₹</span><span class="price">99</span>
                        </div>
                        <p class="monthly">Monthly</p>
                    </div>
                    <div class="features">
                        <p>30 job Posting</p>
                        <p>25 - Resume Download</p>
                    </div>
                </div>
                <div class="plan-footer gold-footer">
                    <button class="btn-plan">BUY NOW</button>
                </div>
            </div>

            <!-- DIAMOND Plan -->
            <div class="plan-card">
                <div class="plan-header diamond-header">
                    <h3>DIAMOND</h3>
                    <span class="popular-badge">Popular</span>
                </div>
                <div class="plan-content">
                    <div class="price-section">
                        <div class="price-display">
                            <span class="currency">₹</span><span class="price">149</span>
                        </div>
                        <p class="monthly">Monthly</p>
                    </div>
                    <div class="features">
                        <p>60 job Posting</p>
                        <p>40 - Resume Download</p>
                    </div>
                </div>
                <div class="plan-footer diamond-footer">
                    <button class="btn-plan">BUY NOW</button>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('styles')
<style>
body {
    background: linear-gradient(135deg, #5a8fa3 0%, #74b0c1 100%);
}

.subscription-container {
    padding: 40px 20px;
    max-width: 1200px;
    margin: 0 auto;
}

.subscription-section {
    margin-bottom: 50px;
}

.section-heading {
    text-align: center;
    font-size: 28px;
    font-weight: 600;
    color: white;
    margin-bottom: 35px;
    text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    letter-spacing: 0.5px;
}

.plans-grid {
    display: grid;
    gap: 25px;
    margin-bottom: 40px;
}

.student-plans {
    grid-template-columns: repeat(2, 1fr);
    max-width: 700px;
    margin: 0 auto;
}

.company-plans {
    grid-template-columns: repeat(4, 1fr);
    width: 100%;
}

.plan-card {
    background: white;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.12);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    display: flex;
    flex-direction: column;
    position: relative;
}

.plan-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 28px rgba(0, 0, 0, 0.18);
}

.plan-header {
    padding: 20px 15px;
    text-align: center;
    position: relative;
    color: white;
    font-weight: 600;
}

.plan-header h3 {
    margin: 0;
    font-size: 20px;
    letter-spacing: 1px;
}

.plan-header.free-header {
    background: linear-gradient(135deg, #FFC107 0%, #FFB300 100%);
}

.plan-header.paid-header {
    background: linear-gradient(135deg, #DC3545 0%, #B71C1C 100%);
}

.plan-header.silver-header {
    background: linear-gradient(135deg, #B0BEC5 0%, #90A4AE 100%);
}

.plan-header.gold-header {
    background: linear-gradient(135deg, #FF9800 0%, #F57C00 100%);
}

.plan-header.diamond-header {
    background: linear-gradient(135deg, #4CAF50 0%, #388E3C 100%);
}

.popular-badge {
    position: absolute;
    top: 8px;
    right: -22px;
    background: white;
    color: #DC3545;
    padding: 3px 28px;
    transform: rotate(45deg);
    font-size: 10px;
    font-weight: 600;
    letter-spacing: 0.8px;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
}

.plan-header.gold-header ~ .popular-badge,
.plan-header.diamond-header ~ .popular-badge {
    color: #FF9800;
}

.plan-content {
    padding: 25px 20px;
    flex-grow: 1;
    display: flex;
    flex-direction: column;
}

.price-section {
    text-align: center;
    margin-bottom: 25px;
}

.strikethrough {
    font-size: 12px;
    color: #999;
    text-decoration: line-through;
    display: block;
    margin-bottom: 3px;
}

.price-display {
    display: flex;
    align-items: baseline;
    justify-content: center;
    margin: 5px 0;
}

.currency {
    font-size: 16px;
    font-weight: 600;
}

.price {
    font-size: 42px;
    font-weight: 700;
    margin: 0 3px;
}

.cents {
    font-size: 16px;
    font-weight: 600;
    vertical-align: super;
}

.monthly {
    margin: 5px 0 0 0;
    font-size: 12px;
    color: #999;
    font-weight: 500;
}

.plan-header.free-header ~ .plan-content .price,
.plan-header.free-header ~ .plan-content .currency {
    color: #FFC107;
}

.plan-header.paid-header ~ .plan-content .price,
.plan-header.paid-header ~ .plan-content .currency {
    color: #DC3545;
}

.plan-header.silver-header ~ .plan-content .price,
.plan-header.silver-header ~ .plan-content .currency {
    color: #B0BEC5;
}

.plan-header.gold-header ~ .plan-content .price,
.plan-header.gold-header ~ .plan-content .currency {
    color: #FF9800;
}

.plan-header.diamond-header ~ .plan-content .price,
.plan-header.diamond-header ~ .plan-content .currency {
    color: #4CAF50;
}

.features {
    flex-grow: 1;
    margin-bottom: 5px;
}

.features p {
    margin: 8px 0;
    font-size: 12px;
    color: #666;
    line-height: 1.5;
}

.plan-footer {
    padding: 15px;
    text-align: center;
}

.plan-footer.free-footer {
    background: #FFC107;
}

.plan-footer.paid-footer {
    background: #DC3545;
}

.plan-footer.silver-footer {
    background: #B0BEC5;
}

.plan-footer.gold-footer {
    background: #FF9800;
}

.plan-footer.diamond-footer {
    background: #4CAF50;
}

.btn-plan {
    background: rgba(255, 255, 255, 0.25);
    border: 2px solid white;
    color: white;
    padding: 10px 25px;
    font-size: 11px;
    font-weight: 600;
    border-radius: 3px;
    cursor: pointer;
    transition: all 0.3s ease;
    letter-spacing: 0.8px;
}

.btn-plan:hover {
    background: rgba(255, 255, 255, 0.4);
    transform: scale(1.05);
}

@media (max-width: 1024px) {
    .company-plans {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 768px) {
    .section-heading {
        font-size: 22px;
    }

    .student-plans {
        grid-template-columns: 1fr;
    }

    .company-plans {
        grid-template-columns: repeat(2, 1fr);
    }

    .plan-card {
        margin: 0 auto;
    }

    .price {
        font-size: 32px;
    }
}

@media (max-width: 480px) {
    .student-plans,
    .company-plans {
        grid-template-columns: 1fr;
    }
}
</style>
@endsection
