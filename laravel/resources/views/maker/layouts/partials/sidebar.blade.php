@php
// Resolve current user across all guards
$sidebarUser = null;
if (Auth::guard('student')->check()) {
    $sidebarUser = Auth::guard('student')->user();
} elseif (Auth::guard('web')->check()) {
    $sidebarUser = Auth::guard('web')->user();
} elseif (Auth::guard('main')->check()) {
    $sidebarUser = Auth::guard('main')->user();
} elseif (Auth::guard('supplier')->check()) {
    $sidebarUser = Auth::guard('supplier')->user();
} elseif (Auth::check()) {
    $sidebarUser = Auth::user();
}
$sidebarUserType = $sidebarUser ? ($sidebarUser->type ?? 'student') : 'guest';
$sidebarSubscription = null;
if ($sidebarUser && $sidebarUserType !== 'admin') {
    try {
        $sidebarSubscription = \App\Models\CurrentSubscription::where('user_id', $sidebarUser->id)->first();
    } catch (\Exception $e) {}
}
$sidebarPlanName = $sidebarSubscription ? $sidebarSubscription->plan_name : 'FREE';
$sidebarUrl = Request::url();
@endphp

<aside class="main-sidebar sidebar-dark-primary elevation-4" style="position:fixed;height:100vh;overflow-y:auto;z-index:1050;">
    <a href="{{ url('/dashboard') }}" class="brand-link">
        <i class="fas fa-building brand-image img-circle elevation-3" style="opacity:.8;font-size:1.8rem;color:white;"></i>
        <span class="brand-text font-weight-light">WorldMakers</span>
    </a>
    <div class="sidebar">
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <i class="fas fa-user img-circle elevation-2" style="font-size:2rem;color:white;background:rgba(255,255,255,0.1);padding:8px;border-radius:50%;"></i>
            </div>
            <div class="info">
                <a href="{{ url('/profile') }}" class="d-block text-white">{{ $sidebarUser ? $sidebarUser->name : 'Guest' }}</a>
                <small class="text-white-50">{{ ucfirst($sidebarPlanName) }} Plan</small>
            </div>
        </div>
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">

                <li class="nav-item">
                    <a href="{{ $sidebarUserType == 'supplier' ? url('/supplier-dashboard') : ($sidebarUserType == 'company' ? url('/company-dashboard') : url('/dashboard')) }}"
                       class="nav-link {{ (strpos($sidebarUrl, '/dashboard') !== false) ? 'active' : '' }}">
                        <i class="nav-icon fas fa-tachometer-alt"></i><p>Dashboard</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ url('/profile') }}" class="nav-link {{ strpos($sidebarUrl, '/profile') !== false ? 'active' : '' }}">
                        <i class="nav-icon fas fa-user"></i><p>My Profile</p>
                    </a>
                </li>

                @if($sidebarUserType !== 'student')
                <li class="nav-item">
                    <a href="{{ route('students.index') }}" class="nav-link">
                        <i class="nav-icon fas fa-user-graduate"></i><p>Students</p>
                    </a>
                </li>
                @endif
                <li class="nav-item">
                    <a href="{{ url('/suppliers') }}" class="nav-link"><i class="nav-icon fas fa-truck"></i><p>Suppliers</p></a>
                </li>
                <li class="nav-item">
                    <a href="{{ url('/companies') }}" class="nav-link"><i class="nav-icon fas fa-industry"></i><p>Companies</p></a>
                </li>
                <li class="nav-item">
                    <a href="{{ url('/blog') }}" class="nav-link"><i class="nav-icon fas fa-newspaper"></i><p>Blog</p></a>
                </li>

                @if($sidebarUserType == 'admin')
                <li class="nav-header">ADMIN PANEL</li>
                <li class="nav-item"><a href="{{ url('/admin-dashboard') }}" class="nav-link {{ strpos($sidebarUrl, '/admin-dashboard') !== false ? 'active' : '' }}"><i class="nav-icon fas fa-chart-line"></i><p>Admin Dashboard</p></a></li>
                <li class="nav-item"><a href="{{ url('/admin/students') }}" class="nav-link"><i class="nav-icon fas fa-user-graduate"></i><p>Manage Students</p></a></li>
                <li class="nav-item"><a href="{{ url('/admin/companies') }}" class="nav-link"><i class="nav-icon fas fa-building"></i><p>Manage Companies</p></a></li>
                <li class="nav-item"><a href="{{ url('/admin/suppliers') }}" class="nav-link"><i class="nav-icon fas fa-truck"></i><p>Manage Suppliers</p></a></li>
                <li class="nav-item"><a href="{{ url('/admin/jobs') }}" class="nav-link"><i class="nav-icon fas fa-briefcase"></i><p>Manage Jobs</p></a></li>
                <li class="nav-item"><a href="{{ url('/admin/sliders') }}" class="nav-link"><i class="nav-icon fas fa-image"></i><p>Manage Sliders</p></a></li>
                <li class="nav-item"><a href="{{ url('/admin/users') }}" class="nav-link"><i class="nav-icon fas fa-users"></i><p>User Management</p></a></li>
                <li class="nav-item"><a href="{{ url('/admin/blogs') }}" class="nav-link"><i class="nav-icon fas fa-newspaper"></i><p>Blog Management</p></a></li>
                @endif

                @if($sidebarUserType !== 'admin')
                <li class="nav-header">SUBSCRIPTION</li>
                <li class="nav-item">
                    <a href="{{ route('subscription.plans') }}" class="nav-link {{ (strpos($sidebarUrl, '/subscription') !== false && strpos($sidebarUrl, '/my-plan') === false && strpos($sidebarUrl, '/billing') === false) ? 'active' : '' }}">
                        <i class="nav-icon fas fa-star"></i><p>Subscription Plans</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('subscription.my-plan') }}" class="nav-link {{ strpos($sidebarUrl, '/subscription/my-plan') !== false ? 'active' : '' }}">
                        <i class="nav-icon fas fa-credit-card"></i><p>My Subscription</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('subscription.billing') }}" class="nav-link {{ strpos($sidebarUrl, '/subscription/billing') !== false ? 'active' : '' }}">
                        <i class="nav-icon fas fa-file-invoice"></i><p>Billing History</p>
                    </a>
                </li>
                @endif

                @if($sidebarUserType !== 'admin')
                <li class="nav-header">JOBS</li>
                <li class="nav-item">
                    <a href="{{ url('/jobs') }}" class="nav-link {{ strpos($sidebarUrl, '/jobs') !== false && strpos($sidebarUrl, '/my-jobs') === false && strpos($sidebarUrl, '/post-job') === false ? 'active' : '' }}">
                        <i class="nav-icon fas fa-briefcase"></i><p>Browse Jobs</p>
                    </a>
                </li>
                @if($sidebarUserType == 'supplier' || $sidebarUserType == 'company')
                <li class="nav-item">
                    <a href="{{ url('/post-job') }}" class="nav-link {{ strpos($sidebarUrl, '/post-job') !== false ? 'active' : '' }}">
                        <i class="nav-icon fas fa-plus-circle"></i><p>Post Job</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ url('/my-jobs') }}" class="nav-link {{ strpos($sidebarUrl, '/my-jobs') !== false ? 'active' : '' }}">
                        <i class="nav-icon fas fa-list"></i><p>My Jobs</p>
                    </a>
                </li>
                @endif
                @if($sidebarUserType == 'student')
                <li class="nav-item">
                    <a href="{{ url('/my-applications') }}" class="nav-link {{ strpos($sidebarUrl, '/my-applications') !== false ? 'active' : '' }}">
                        <i class="nav-icon fas fa-file-alt"></i><p>My Applications</p>
                    </a>
                </li>
                @endif
                @endif

                <li class="nav-header">ACCOUNT</li>
                <li class="nav-item">
                    <a href="{{ route('changePassword') }}" class="nav-link {{ strpos($sidebarUrl, '/changePassword') !== false ? 'active' : '' }}">
                        <i class="nav-icon fas fa-key"></i><p>Change Password</p>
                    </a>
                </li>

            </ul>
        </nav>
    </div>
</aside>
