<?php
$employeeController = new \App\Http\Controllers\Maker\StudentController();

// Try different guards to get the user
$user = null;
if (Auth::guard('student')->check()) {
    $user = Auth::guard('student')->user();
} elseif (Auth::guard('web')->check()) {
    $user = Auth::guard('web')->user();
} elseif (Auth::guard('main')->check()) {
    $user = Auth::guard('main')->user();
} elseif (Auth::guard('supplier')->check()) {
    $user = Auth::guard('supplier')->user();
} elseif (Auth::check()) {
    $user = Auth::user();
}

// Simple debug output


// Get subscription info for sidebar
$userType = $user ? $user->type : 'student';
$latestOrder = null;
$jobsPosted = 0;
$jobLimit = 2;
$jobsRemaining = 2;

if ($user) {
    $latestOrder = \App\Models\Order::where('email', $user->email)
        ->where('status', 'completed')
        ->orderBy('created_at', 'desc')
        ->first();
    
    $jobLimits = ['FREE' => 2, 'SILVER' => 10, 'GOLD' => 25, 'DIAMOND' => 50];
    $currentPlan = $latestOrder ? $latestOrder->plan_name : 'FREE';
    $jobLimit = $jobLimits[$currentPlan] ?? 2;
    
    if (in_array($userType, ['supplier', 'company'])) {
        $jobsPosted = \App\Models\Job::where('user_id', $user->id)->count();
    }
    $jobsRemaining = max(0, $jobLimit - $jobsPosted);
}

if (strpos(Request::url(), '/hr/employee/performance') !== false) {

}

?>
<style>
    @media only screen and (max-width: 767px) {

        aside.main-sidebar {
            transition: unset;
            transform: unset;
            position: relative !important;
            left: 0;
            width: unset;
        }

        aside.main-sidebar section.sidebar{
            padding-top: 0;
        }






    }
</style>

<aside class="main-sidebar">
    <section class="sidebar">
        <span class="close-btn"><i class="fa fa-times"></i></span>
        <ul class="sidebar-menu">
            <li <?php if (strpos(Request::url(), '/dashboard') !== false || strpos(Request::url(), '/supplier-dashboard') !== false || strpos(Request::url(), '/company-dashboard') !== false): ?> class="active" <?php endif; ?>>
                <a href="{{ $user && $user->type == 'supplier' ? url('/supplier-dashboard') : ($user && $user->type == 'company' ? url('/company-dashboard') : url('/dashboard')) }}">
                    <i class="fa fa-tachometer"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li <?php if (strpos(Request::url(), '/profile') !== false): ?> class="active" <?php endif; ?>>
                <a href="{{ url('/profile') }}">
                    <i class="fa fa-user"></i>
                    <span>My Profile {{ $user ? ' - ' . $user->name : '' }}</span>
                </a>
            </li>
            <li>
                <a href="{{ route('students.index') }}">
                    <i class="fa fa-users"></i> <span>Students</span>
                </a>
            </li>
            <li>
                <a href="{{ url('/suppliers') }}">
                    <i class="fa fa-truck"></i> <span>Suppliers</span>
                </a>
            </li>
            <li>
                <a href="{{ url('/companies') }}">
                    <i class="fa fa-industry"></i> <span>Companies</span>
                </a>
            </li>
            <li>
                <a href="{{ url('/blog') }}">
                    <i class="fa fa-newspaper-o"></i> <span>Blog</span>
                </a>
            </li>

            {{-- Admin Navigation --}}
            {{-- Debug: User Type = {{ $userType ?? 'null' }}, Is Admin = {{ ($user && $user->type == 'admin') ? 'YES' : 'NO' }} --}}
            @if($user && $user->type == 'admin')
                <li class="header">ADMIN PANEL</li>
                <li <?php if (strpos(Request::url(), '/admin-dashboard') !== false): ?> class="active" <?php endif; ?>>
                    <a href="{{ url('/admin-dashboard') }}">
                        <i class="fa fa-user-graduate"></i>
                        <span>Admin Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="{{ url('/admin/students') }}">
                        <i class="fa fa-user-graduate"></i>
                        <span>Manage Students</span>
                    </a>
                </li>
                <li>
                    <a href="{{ url('/admin/companies') }}">
                        <i class="fa fa-building"></i>
                        <span>Manage Companies</span>
                    </a>
                </li>
                <li>
                    <a href="{{ url('/admin/suppliers') }}">
                        <i class="fa fa-truck"></i>
                        <span>Manage Suppliers</span>
                    </a>
                </li>
                <li>
                    <a href="{{ url('/admin/jobs') }}">
                        <i class="fa fa-briefcase"></i>
                        <span>Manage Jobs</span>
                    </a>
                </li>
                <li>
                    <a href="{{ url('/admin/sliders') }}">
                        <i class="fa fa-image"></i>
                        <span>Manage Sliders</span>
                    </a>
                </li>
                <li>
                    <a href="{{ url('/admin/users') }}">
                        <i class="fa fa-users"></i>
                        <span>User Management</span>
                    </a>
                </li>
                <li>
                    <a href="{{ url('/admin/blogs') }}">
                        <i class="fa fa-newspaper-o"></i>
                        <span>Blog Management</span>
                    </a>
                </li>
            @endif

            {{-- Subscription Navigation for All User Types --}}
            @if($user && $user->type != 'admin')
                <li class="header">SUBSCRIPTION</li>
                <li>
                    <a href="{{ url('/subscription') }}">
                        <i class="fa fa-star"></i>
                        <span>Subscription Plans</span>
                    </a>
                </li>
                <li>
                    <a href="{{ url('/subscription/my-plan') }}">
                        <i class="fa fa-credit-card"></i>
                        <span>My Subscription</span>
                    </a>
                </li>
                <li>
                    <a href="{{ url('/subscription/billing') }}">
                        <i class="fa fa-credit-card"></i>
                        <span>Billing History</span>
                    </a>
                </li>
                
                {{-- Subscription Info for Supplier and Company Users --}}
                @if($user->type == 'supplier' || $user->type == 'company')
                <li style="pointer-events: none;">
                    <a href="#">
                        <span>
                            <small><strong>Current Plan:</strong> {{ $latestOrder ? $latestOrder->plan_name : 'FREE' }}</small><br>
                            <small><strong>Jobs Left:</strong> {{ $jobsRemaining }}/{{ $jobLimit }}</small>
                        </span>
                    </a>
                </li>
                @endif
                
                {{-- Student Subscription Info --}}
                @if($user->type == 'student')
                <li style="pointer-events: none;">
                    <a href="#">
                        <span>
                            <small><strong>Current Plan:</strong> {{ $latestOrder ? $latestOrder->plan_name : 'FREE' }}</small><br>
                            <small><strong>Applications:</strong> Unlimited</small>
                        </span>
                    </a>
                </li>
                @endif
            @endif

            {{-- Jobs Section for Supplier and Company Users --}}
            @if($user && ($user->type == 'supplier' || $user->type == 'company'))
                <li class="header">JOBS</li>
                <li <?php if (strpos(Request::url(), '/jobs') !== false && strpos(Request::url(), '/my-jobs') === false): ?> class="active" <?php endif; ?>>
                    <a href="{{ url('/jobs') }}">
                        <i class="fa fa-briefcase"></i>
                        <span>Browse Jobs</span>
                    </a>
                </li>
                <li <?php if (strpos(Request::url(), '/post-job') !== false): ?> class="active" <?php endif; ?>>
                    <a href="{{ url('/post-job') }}">
                        <i class="fa fa-plus-circle"></i>
                        <span>Post Job</span>
                    </a>
                </li>
                <li <?php if (strpos(Request::url(), '/my-jobs') !== false): ?> class="active" <?php endif; ?>>
                    <a href="{{ url('/my-jobs') }}">
                        <i class="fa fa-list"></i>
                        <span>My Jobs</span>
                    </a>
                </li>
            @endif

            {{-- Jobs Section for Students --}}
            @if($user && $user->type == 'student')
                <li class="header">JOBS</li>
                <li <?php if (strpos(Request::url(), '/jobs') !== false && strpos(Request::url(), '/my-applications') === false): ?> class="active" <?php endif; ?>>
                    <a href="{{ url('/jobs') }}">
                        <i class="fa fa-briefcase"></i>
                        <span>Browse Jobs</span>
                    </a>
                </li>
                <li <?php if (strpos(Request::url(), '/my-applications') !== false): ?> class="active" <?php endif; ?>>
                    <a href="{{ url('/my-applications') }}">
                        <i class="fa fa-file-text"></i>
                        <span>My Applications</span>
                    </a>
                </li>
            @endif

            <li <?php if (strpos(Request::url(), '/hr/employee/changePassword') !== false): ?> class="active" <?php endif; ?>>
                <a href="{{ url('/hr/employee/changePassword') }}">
                    <i class="fa fa-key"></i>
                    <span>Change Password</span>
                </a>
            </li>
        </ul>
    </section>
</aside>
