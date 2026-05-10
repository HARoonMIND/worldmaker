<!-- Top Header -->
<div class="top-header">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <i class="far fa-envelope"></i>
                <a href="mailto:contact@worldmakers.in" class="text-white text-decoration-none me-3">
                    contact@worldmakers.in
                </a>
                <i class="fas fa-phone-alt ms-2"></i>
                <a href="tel:+911234567890" class="text-white text-decoration-none">
                    +91 1234567890
                </a>
            </div>
            <div class="col-md-6 text-end">
                <a href="#" class="text-white text-decoration-none me-2 social-icon"><i class="fab fa-facebook-f"></i></a>
                <a href="#" class="text-white text-decoration-none me-2 social-icon"><i class="fab fa-twitter"></i></a>
                <a href="#" class="text-white text-decoration-none me-2 social-icon"><i class="fab fa-linkedin-in"></i></a>
                <a href="#" class="text-white text-decoration-none social-icon"><i class="fab fa-instagram"></i></a>
            </div>
        </div>
    </div>
</div>

<!-- Navigation -->
<nav class="navbar navbar-expand-lg navbar-light sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="{{ url('/') }}">
            <img src="{{ asset('la-assets/img/logo.png') }}" alt="Logo" height="40" class="me-2">
            <span>World<span style="color: #3498db;">Makers</span>.in</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ url('/') }}">
                        Home
                    </a>
                </li>
                <li class="nav-item" style="display: none;">
                    <a class="nav-link" href="{{ route('jobs.browse') }}">
                        Find Jobs
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('companies.*') ? 'active' : '' }}" href="{{ url('/companies') }}">
                        Companies
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ url('/about') }}">
                        About Us
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('blog.*') ? 'active' : '' }}" href="{{ route('blog.index') }}">
                        Blog
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ url('/contact') }}">
                        Contact Us
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('subscription') ? 'active' : '' }}" href="{{ route('subscription') }}">
                        Purchase Subscription
                    </a>
                </li>

                <!-- Registration Dropdown -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button"
                       data-bs-toggle="dropdown" aria-expanded="false">
                        Register
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                        <li><a class="dropdown-item" href="{{ url('/register/student') }}">
                                <i class="fas fa-graduation-cap me-2" style="color: #00b19e;"></i>Student Registration
                            </a></li>
                        <li><a class="dropdown-item" href="{{ url('/register/supplier') }}">
                                <i class="fas fa-truck me-2" style="color: #368ba2;"></i>Supplier Registration
                            </a></li>
                        <li><a class="dropdown-item" href="{{ url('/register/company') }}">
                                <i class="fas fa-industry me-2" style="color: #00b19e;"></i>Company Registration
                            </a></li>
                    </ul>
                </li>

                <!-- Post a Job - Show for supplier/company, redirect to registration for guests, hide for students -->
                @php
                    $postJobUser = auth()->user();
                    if (!$postJobUser) {
                        $postJobUser = auth()->guard('student')->user();
                    }
                    if (!$postJobUser) {
                        $postJobUser = auth()->guard('main')->user();
                    }
                    if (!$postJobUser) {
                        $postJobUser = auth()->guard('supplier')->user();
                    }
                    $userType = $postJobUser->type ?? null;
                    $showPostJob = ($userType === 'supplier' || $userType === 'company');
                @endphp
                @if($showPostJob)
                <li class="nav-item ms-2">
                    <a class="btn btn-primary" href="{{ url('/register/company') }}">
                        Post a Job
                    </a>
                </li>
                @elseif(!$postJobUser)

                @endif

                <li class="nav-item ms-2">
                    @if(!auth()->check() && !auth()->guard('student')->check() && !auth()->guard('main')->check() && !auth()->guard('supplier')->check())
                        <a class="btn btn-outline-primary" href="{{ url('/login') }}">
                            <i class="fas fa-sign-in-alt me-1"></i> Login
                        </a>
                    @else
                        @php
                            $user = auth()->user();
                            if (!$user) {
                                $user = auth()->guard('student')->user();
                            }
                            if (!$user) {
                                $user = auth()->guard('main')->user();
                            }
                            if (!$user) {
                                $user = auth()->guard('supplier')->user();
                            }
                        @endphp
                        <div class="dropdown">
                            <a class="btn btn-outline-primary dropdown-toggle" href="#" id="userDropdown" role="button"
                               data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-user-circle me-1"></i> {{ $user->student_name ?? $user->name ?? $user->email ?? 'User' }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                                @php
                                    $dashboardUrl = '/dashboard';
                                    $userType = $user->type ?? null;
                                    if ($userType === 'company') {
                                        $dashboardUrl = '/company-dashboard';
                                    } elseif ($userType === 'supplier') {
                                        $dashboardUrl = '/supplier-dashboard';
                                    }
                                    $userTypeText = ucfirst($userType ?? 'User');
                                @endphp
                                <li><span class="dropdown-item-text" style="font-weight: 600; color: #666;">
                                    <i class="fas fa-user-tag me-2" style="color: #368ba2;"></i>{{ $userTypeText }}
                                </span></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="{{ url($dashboardUrl) }}">
                                    <i class="fas fa-tachometer-alt me-2" style="color: #00b19e;"></i>Dashboard
                                </a></li>
                                <li><a class="dropdown-item" href="{{ url('/profile') }}">
                                    <i class="fas fa-user me-2" style="color: #368ba2;"></i>Profile
                                </a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item" href="{{ url('/logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        <i class="fas fa-sign-out-alt me-2" style="color: #e74c3c;"></i>Logout
                                    </a>
                                </li>
                            </ul>
                            <form id="logout-form" action="{{ url('/logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        </div>
                    @endguest
                </li>
            </ul>
        </div>
    </div>
</nav>
