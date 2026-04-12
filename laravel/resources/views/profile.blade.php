@extends("maker.layouts.app")

@section("contentheader_title")
    {{'My Profile'}}
@endsection

@section("main-content")

    @include("maker.message")

    <!-- Bootstrap Icons (Free) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    @php
        // Get user from appropriate guard
        $user = null;
        $guardName = 'web';
        
        if (Auth::guard('student')->check()) {
            $user = Auth::guard('student')->user();
            $guardName = 'student';
        } elseif (Auth::guard('web')->check()) {
            $user = Auth::guard('web')->user();
        }
        
        if (!$user) {
            $user = auth()->user();
        }
        
        $userType = $user ? $user->type : 'student';
        
        // Get photo
        $photo = 'https://cdn-icons-png.flaticon.com/512/149/149071.png';
        if ($user && $user->photo) {
            $photo = asset('storage/'.$user->photo);
        }
        
        // Get profile based on type
        $profile = null;
        if ($user) {
            if ($userType === 'student') {
                $profile = \App\Models\StudentProfile::where('user_id', $user->id)->first();
            } elseif ($userType === 'supplier') {
                $profile = \App\Models\SupplierProfile::where('user_id', $user->id)->first();
            } elseif ($userType === 'company') {
                $profile = \App\Models\CompanyProfile::where('user_id', $user->id)->first();
            }
        }
        
        // Get subscription/order info if available
        $latestOrder = null;
        if ($user) {
            $latestOrder = \App\Models\Order::where('email', $user->email)
                ->where('status', 'completed')
                ->orderBy('created_at', 'desc')
                ->first();
        }
        
        // Job limits based on plan
        $jobLimits = [
            'FREE' => 2,
            'SILVER' => 10,
            'GOLD' => 25,
            'DIAMOND' => 50
        ];
        
        $currentPlan = $latestOrder ? $latestOrder->plan_name : 'FREE';
        $jobLimit = $jobLimits[$currentPlan] ?? 2;
        
        // Count jobs posted by user
        $jobsPosted = 0;
        if ($user && in_array($userType, ['supplier', 'company'])) {
            $jobsPosted = \App\Models\Job::where('user_id', $user->id)->count();
        }
        
        $jobsRemaining = max(0, $jobLimit - $jobsPosted);
    @endphp

    @if($user)
    <!-- Profile Section -->
    <div class="box">
        <div class="box-header with-border">
            <h3 class="box-title"><i class="bi bi-person-circle me-2"></i>Profile Information</h3>
        </div>
        <div class="box-body">

            {{-- Profile Photo --}}
            <div class="row">
                <div class="col-md-12 text-center">
                    <img src="{{ $photo }}"
                         style="width:120px;height:120px;border-radius:50%;object-fit:cover;border:3px solid #ddd;">
                    <br><br>
                    <span class="badge bg-primary" style="font-size: 14px; padding: 8px 15px;">
                        <i class="bi bi-person-badge me-1"></i> {{ ucfirst($userType) }} Account
                    </span>
                </div>
            </div>

            <hr>

            <!-- Basic Info -->
            <div class="row">
                <div class="col-md-4">
                    <strong><i class="bi bi-person me-1"></i> Name:</strong>
                    <p>{{ $user->name ?? 'N/A' }}</p>
                </div>

                <div class="col-md-4">
                    <strong><i class="bi bi-at me-1"></i> Username:</strong>
                    <p>{{ $user->username ?? 'N/A' }}</p>
                </div>

                <div class="col-md-4">
                    <strong><i class="bi bi-envelope me-1"></i> Email:</strong>
                    <p>{{ $user->email ?? 'N/A' }}</p>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <strong><i class="bi bi-telephone me-1"></i> Phone:</strong>
                    <p>{{ $user->phone ?? 'N/A' }}</p>
                </div>

                <div class="col-md-4">
                    <strong><i class="bi bi-shield-check me-1"></i> Status:</strong>
                    <p>
                        @if($user->is_active ?? true)
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-warning">Pending Approval</span>
                        @endif
                    </p>
                </div>

                <div class="col-md-4">
                    <strong><i class="bi bi-calendar me-1"></i> Member Since:</strong>
                    <p>{{ $user->created_at ? $user->created_at->format('M d, Y') : 'N/A' }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Subscription Info -->
    <div class="box box-info">
        <div class="box-header with-border">
            <h3 class="box-title"><i class="bi bi-credit-card me-2"></i>Subscription & Job Limits</h3>
        </div>
        <div class="box-body">
            <div class="row">
                <div class="col-md-3">
                    <div class="small-box bg-aqua">
                        <div class="inner">
                            <h3>{{ $currentPlan }}</h3>
                            <p>Current Plan</p>
                        </div>
                        <div class="icon">
                            <i class="bi bi-award"></i>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="small-box bg-green">
                        <div class="inner">
                            <h3>{{ $jobLimit }}</h3>
                            <p>Job Posting Limit</p>
                        </div>
                        <div class="icon">
                            <i class="bi bi-briefcase"></i>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="small-box bg-yellow">
                        <div class="inner">
                            <h3>{{ $jobsPosted }}</h3>
                            <p>Jobs Posted</p>
                        </div>
                        <div class="icon">
                            <i class="bi bi-check-circle"></i>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="small-box bg-red">
                        <div class="inner">
                            <h3>{{ $jobsRemaining }}</h3>
                            <p>Jobs Remaining</p>
                        </div>
                        <div class="icon">
                            <i class="bi bi-hourglass-split"></i>
                        </div>
                    </div>
                </div>
            </div>

            @if($latestOrder)
            <div class="row">
                <div class="col-md-12">
                    <h4>Last Subscription Details</h4>
                    <table class="table table-bordered">
                        <tr>
                            <td><strong>Plan:</strong></td>
                            <td>{{ $latestOrder->plan_name }}</td>
                        </tr>
                        <tr>
                            <td><strong>Amount:</strong></td>
                            <td>₹{{ number_format($latestOrder->amount, 2) }}</td>
                        </tr>
                        <tr>
                            <td><strong>Status:</strong></td>
                            <td><span class="badge bg-success">{{ ucfirst($latestOrder->status) }}</span></td>
                        </tr>
                        <tr>
                            <td><strong>Date:</strong></td>
                            <td>{{ $latestOrder->created_at->format('M d, Y') }}</td>
                        </tr>
                    </table>
                </div>
            </div>
            @else
            <div class="alert alert-info">
                <i class="bi bi-info-circle me-2"></i> You are currently on the FREE plan. 
                <a href="{{ url('/subscription') }}" class="alert-link">Upgrade now</a> to post more jobs.
            </div>
            @endif
        </div>
    </div>

    <!-- Type-Specific Profile Info -->
    @if($profile)
    <div class="box box-success">
        <div class="box-header with-border">
            <h3 class="box-title"><i class="bi bi-file-earmark-text me-2"></i>{{ ucfirst($userType) }} Profile Details</h3>
        </div>
        <div class="box-body">
            <div class="row">
                @if($userType === 'student' && isset($profile->education))
                <div class="col-md-6">
                    <strong><i class="bi bi-book me-1"></i> Education:</strong>
                    <p>{{ $profile->education ?? 'N/A' }}</p>
                </div>
                <div class="col-md-6">
                    <strong><i class="bi bi-briefcase me-1"></i> Experience:</strong>
                    <p>{{ $profile->experience ?? 'N/A' }}</p>
                </div>
                @elseif($userType === 'supplier' && isset($profile->company_name))
                <div class="col-md-6">
                    <strong><i class="bi bi-building me-1"></i> Company Name:</strong>
                    <p>{{ $profile->company_name ?? 'N/A' }}</p>
                </div>
                <div class="col-md-6">
                    <strong><i class="bi bi-geo-alt me-1"></i> Location:</strong>
                    <p>{{ $profile->city ?? 'N/A' }}</p>
                </div>
                @elseif($userType === 'company' && isset($profile->company_name))
                <div class="col-md-6">
                    <strong><i class="bi bi-building me-1"></i> Company Name:</strong>
                    <p>{{ $profile->company_name ?? 'N/A' }}</p>
                </div>
                <div class="col-md-6">
                    <strong><i class="bi bi-geo-alt me-1"></i> Address:</strong>
                    <p>{{ $profile->address ?? 'N/A' }}</p>
                </div>
                <div class="col-md-6">
                    <strong><i class="bi bi-briefcase me-1"></i> Industry:</strong>
                    <p>{{ $profile->company_type ?? 'N/A' }}</p>
                </div>
                @endif
            </div>
        </div>
    </div>
    @endif

    @else
    <div class="alert alert-warning">
        <i class="bi bi-exclamation-triangle me-2"></i> User information not available. Please log in.
    </div>
    @endif

@endsection
