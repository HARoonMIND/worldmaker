@extends("layouts.app")

@section('title', 'Subscription Plans - WorldMakers.in')

@section("content")
<div class="subscription-main">
    @php
        $user = auth()->user();
        if (!$user) {
            $user = auth()->guard('student')->user();
        }
        if (!$user) {
            $user = auth()->guard('main')->user();
        }
    @endphp

    <!-- Student Subscription Plan Section -->
    @if($userType === 'student')
    <div class="plans-section student-section">
        <h2 class="section-title">Student Subscription Plans</h2>

        <div class="plans-grid student-grid">
            @foreach($plans as $plan)
                <div class="plan-card {{ strtolower($plan->name) }}-plan">
                    @if($plan->name === 'PAID' || $plan->price > 0)
                        <div class="popular-badge">{{ $plan->name }} POPULAR</div>
                    @endif
                    
                    <div class="plan-header">
                        <h3>{{ $plan->display_name }}</h3>
                    </div>
                    
                    <div class="plan-price">
                        @if($plan->price > 0 && $plan->name !== 'FREE')
                            <div class="price-wrapper">
                                <span class="currency">₹</span>
                                <span class="price">{{ number_format($plan->price, 0) }}</span>
                            </div>
                        @else
                            <span class="strikethrough">₹{{ $plan->name === 'FREE' ? '10' : number_format($plan->price * 1.2, 0) }}</span>
                            <div class="price-wrapper">
                                <span class="currency">₹</span>
                                <span class="price">{{ number_format($plan->price, 0) }}</span>
                            </div>
                        @endif
                        <span class="duration">{{ ucfirst($plan->duration) }}</span>
                    </div>
                    
                    <div class="plan-features">
                        @if($plan->job_applications_limit > 0)
                            <p>{{ $plan->job_applications_limit >= 50 ? 'Unlimited' : 'Max ' . $plan->job_applications_limit }} Job Applications</p>
                        @endif
                        <p>Technical / Non-technical Jobs</p>
                        
                        @if($plan->features)
                            @foreach($plan->features as $feature)
                                <p>{{ $feature }}</p>
                            @endforeach
                        @endif
                    </div>
                    
                    <div class="plan-footer">
                        @if($user)
                            @if($currentSubscription && $currentSubscription->plan_name === $plan->name)
                                <button class="btn-plan current-plan" disabled>
                                    CURRENT PLAN
                                </button>
                            @elseif($plan->price > 0)
                                <button class="btn-plan" onclick="upgradePlan('{{ $plan->name }}', {{ $plan->price }})">
                                    UPGRADE NOW
                                </button>
                            @else
                                <button class="btn-plan current-plan" disabled>
                                    CURRENT PLAN
                                </button>
                            @endif
                        @else
                            <button class="btn-plan" onclick="showLoginPrompt()">
                                BUY NOW
                            </button>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Company/Supplier Plans Section -->
    @if(in_array($userType, ['supplier', 'company']))
    <div class="plans-section company-section">
        <h2 class="section-title">Company / Supplier Subscription Plans</h2>

        <div class="plans-grid company-grid">
            @foreach($plans as $plan)
                <div class="plan-card {{ strtolower($plan->name) }}-plan">
                    @if(in_array($plan->name, ['SILVER', 'GOLD', 'DIAMOND']))
                        <div class="popular-badge">{{ $plan->name }} POPULAR</div>
                    @endif
                    
                    <div class="plan-header">
                        <h3>{{ $plan->display_name }}</h3>
                    </div>
                    
                    <div class="plan-price">
                        @if($plan->price > 0)
                            <div class="price-wrapper">
                                <span class="currency">₹</span>
                                <span class="price">{{ number_format($plan->price, 0) }}</span>
                            </div>
                        @else
                            <span class="strikethrough">₹{{ number_format($plan->price * 1.2, 0) }}</span>
                            <div class="price-wrapper">
                                <span class="currency">₹</span>
                                <span class="price">{{ number_format($plan->price, 0) }}</span>
                            </div>
                        @endif
                        <span class="duration">{{ ucfirst($plan->duration) }}</span>
                    </div>
                    
                    <div class="plan-features">
                        @if($plan->job_posting_limit > 0)
                            <p>{{ $plan->job_posting_limit >= 50 ? 'Unlimited' : 'Max ' . $plan->job_posting_limit }} Job Postings</p>
                        @endif
                        
                        @if($plan->features)
                            @foreach($plan->features as $feature)
                                <p>{{ $feature }}</p>
                            @endforeach
                        @endif
                    </div>
                    
                    <div class="plan-footer">
                        @if($user)
                            @if($currentSubscription && $currentSubscription->plan_name === $plan->name)
                                <button class="btn-plan current-plan" disabled>
                                    CURRENT PLAN
                                </button>
                            @elseif($plan->price > 0)
                                <button class="btn-plan" onclick="upgradePlan('{{ $plan->name }}', {{ $plan->price }})">
                                    UPGRADE NOW
                                </button>
                            @else
                                <button class="btn-plan current-plan" disabled>
                                    CURRENT PLAN
                                </button>
                            @endif
                        @else
                            <button class="btn-plan" onclick="showLoginPrompt()">
                                BUY NOW
                            </button>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Features Comparison Section -->
    <div class="features-comparison">
        <h2 class="section-title">Compare Plans</h2>
        <div class="comparison-table">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Features</th>
                        @foreach($plans as $plan)
                            <th>{{ $plan->display_name }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @if($userType === 'student')
                        <tr>
                            <td>Job Applications</td>
                            @foreach($plans as $plan)
                                <td>
                                    @if($plan->job_applications_limit >= 50)
                                        <i class="fa fa-check text-success"></i> Unlimited
                                    @elseif($plan->job_applications_limit > 0)
                                        <i class="fa fa-check text-success"></i> {{ $plan->job_applications_limit }}
                                    @else
                                        <i class="fa fa-times text-danger"></i>
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                    @else
                        <tr>
                            <td>Job Postings</td>
                            @foreach($plans as $plan)
                                <td>
                                    @if($plan->job_posting_limit >= 50)
                                        <i class="fa fa-check text-success"></i> Unlimited
                                    @elseif($plan->job_posting_limit > 0)
                                        <i class="fa fa-check text-success"></i> {{ $plan->job_posting_limit }}
                                    @else
                                        <i class="fa fa-times text-danger"></i>
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                    @endif
                    
                    <tr>
                        <td>Profile Visibility</td>
                        @foreach($plans as $plan)
                            <td>
                                @if($plan->price > 0)
                                    <i class="fa fa-check text-success"></i> Enhanced
                                @else
                                    <i class="fa fa-check text-warning"></i> Basic
                                @endif
                            </td>
                        @endforeach
                    </tr>
                    
                    <tr>
                        <td>Support</td>
                        @foreach($plans as $plan)
                            <td>
                                @if($plan->price >= 99)
                                    <i class="fa fa-check text-success"></i> Priority
                                @elseif($plan->price > 0)
                                    <i class="fa fa-check text-warning"></i> Standard
                                @else
                                    <i class="fa fa-times text-danger"></i>
                                @endif
                            </td>
                        @endforeach
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
.subscription-main {
    padding: 40px 20px;
    max-width: 1200px;
    margin: 0 auto;
}

.section-title {
    text-align: center;
    font-size: 32px;
    font-weight: 700;
    color: #2c3e50;
    margin-bottom: 50px;
    position: relative;
}

.section-title:after {
    content: '';
    position: absolute;
    bottom: -10px;
    left: 50%;
    transform: translateX(-50%);
    width: 80px;
    height: 3px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.plans-section {
    margin-bottom: 80px;
}

.plans-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 30px;
    margin-bottom: 60px;
}

.plan-card {
    background: white;
    border-radius: 15px;
    padding: 30px;
    text-align: center;
    position: relative;
    transition: all 0.3s ease;
    border: 2px solid #f0f0f0;
    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
}

.plan-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 15px 40px rgba(0,0,0,0.15);
}

.popular-badge {
    position: absolute;
    top: -15px;
    left: 50%;
    transform: translateX(-50%);
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 8px 20px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.plan-header h3 {
    font-size: 28px;
    font-weight: 700;
    color: #2c3e50;
    margin-bottom: 20px;
}

.plan-price {
    margin-bottom: 30px;
}

.strikethrough {
    text-decoration: line-through;
    color: #999;
    font-size: 14px;
}

.price-wrapper {
    display: flex;
    align-items: baseline;
    justify-content: center;
    margin: 10px 0;
}

.currency {
    font-size: 20px;
    color: #666;
    margin-right: 5px;
}

.price {
    font-size: 48px;
    font-weight: 700;
    color: #2c3e50;
}

.decimal {
    font-size: 18px;
    color: #666;
}

.duration {
    color: #666;
    font-size: 14px;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.plan-features {
    margin-bottom: 30px;
    min-height: 200px;
}

.plan-features p {
    margin: 10px 0;
    color: #555;
    font-size: 14px;
    line-height: 1.6;
}

.plan-features p:before {
    content: '✓';
    color: #28a745;
    font-weight: bold;
    margin-right: 8px;
}

.btn-plan {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
    padding: 15px 40px;
    border-radius: 25px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.btn-plan:hover:not(:disabled) {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
}

.btn-plan:disabled,
.btn-plan.current-plan {
    background: #6c757d;
    cursor: not-allowed;
    opacity: 0.7;
}

.features-comparison {
    margin-top: 80px;
}

.comparison-table {
    background: white;
    border-radius: 15px;
    padding: 30px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
}

.table {
    margin-bottom: 0;
}

.table th {
    background: #f8f9fa;
    font-weight: 600;
    color: #2c3e50;
    border: 1px solid #dee2e6;
    padding: 15px;
}

.table td {
    border: 1px solid #dee2e6;
    padding: 15px;
    vertical-align: middle;
}

@media (max-width: 768px) {
    .plans-grid {
        grid-template-columns: 1fr;
    }
    
    .comparison-table {
        overflow-x: auto;
    }
}
</style>
@endsection

@section('scripts')
<script>
function upgradePlan(planName, price) {
    if (!confirm(`Are you sure you want to upgrade to ${planName} plan for ₹${price}?`)) {
        return;
    }
    
    // Show loading
    event.target.disabled = true;
    event.target.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Processing...';
    
    // Make AJAX request to upgrade
    fetch('{{ route("subscription.upgrade") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            plan_name: planName,
            price: price
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            window.location.href = data.redirect;
        } else {
            alert(data.message);
            event.target.disabled = false;
            event.target.innerHTML = 'UPGRADE NOW';
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred. Please try again.');
        event.target.disabled = false;
        event.target.innerHTML = 'UPGRADE NOW';
    });
}

function showLoginPrompt() {
    alert('Please login to purchase a subscription plan.');
    window.location.href = '{{ route("login") }}';
}
</script>
@endsection
