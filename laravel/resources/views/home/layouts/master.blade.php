<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Home') - WorldMakers.in - Job Civil Engg.(B.Tech, B.Arch, Polytech, ITI etc)</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
        }

        /* Header Styles */
        .top-header {
            background-color: #2c3e50;
            color: white;
            padding: 10px 0;
            font-size: 14px;
        }

        .navbar {
            background-color: #fff;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            padding: 15px 0;
        }

        .navbar-brand {
            font-size: 24px;
            font-weight: 700;
            color: #e74c3c !important;
        }

        .navbar-brand span {
            color: #3498db;
        }

        .nav-link {
            color: #2c3e50 !important;
            font-weight: 500;
            margin: 0 10px;
            transition: color 0.3s;
        }

        .nav-link:hover {
            color: #e74c3c !important;
        }

        /* Content Area */
        .content-wrapper {
            min-height: calc(100vh - 300px);
            padding: 40px 0;
        }

        /* Footer */
        .footer {
            background-color: #2c3e50;
            color: white;
            padding: 40px 0 20px;
            margin-top: 60px;
        }

        .footer h5 {
            font-weight: 600;
            margin-bottom: 20px;
        }

        .footer ul {
            list-style: none;
            padding: 0;
        }

        .footer ul li {
            margin-bottom: 10px;
        }

        .footer ul li a {
            color: #bdc3c7;
            text-decoration: none;
            transition: color 0.3s;
        }

        .footer ul li a:hover {
            color: white;
        }

        .footer-bottom {
            border-top: 1px solid #34495e;
            margin-top: 30px;
            padding-top: 20px;
            text-align: center;
        }
    </style>

    @yield('styles')
</head>

<body>

    <!-- Top Header -->
    <div class="top-header">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <i class="fas fa-envelope"></i> contact@worldmakers.in
                    <i class="fas fa-phone ms-3"></i> +91 1234567890
                </div>
                <div class="col-md-6 text-end">
                    <a href="#" class="text-white text-decoration-none me-3"><i class="fab fa-facebook"></i></a>
                    <a href="#" class="text-white text-decoration-none me-3"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="text-white text-decoration-none me-3"><i class="fab fa-linkedin"></i></a>
                    <a href="#" class="text-white text-decoration-none"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="/">
                <img src="{{ asset('la-assets/img/logo.png') }}" alt="Logo" height="40" class="me-2">
                <span>World<span style="color: #3498db;">Makers</span>.in</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ Request::is('/') ? 'active' : '' }}" href="/">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#section-title">Find Jobs</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Companies</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">About Us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Contact</a>
                    </li>
                    <!-- Registration Dropdown -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            Register With Us
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                            <li><a class="dropdown-item" href="{{ url('/register/student') }}">Student Registration</a>
                            </li>
                            <li><a class="dropdown-item" href="{{ url('/register/supplier') }}">Supplier
                                    Registration</a>
                            </li>
                            <li><a class="dropdown-item" href="{{ url('/register/company') }}">Company Registration</a>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-primary ms-2" href="#">Post a Job</a>
                    </li>
                    @if (Auth::guard('student')->check())
                        <li class="nav-item">
                            <a class="btn btn-outline-primary ms-2" href="/maker/student/dashboard">
                                <i class="fa fa-dashboard"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-outline-danger ms-2" href="/action-logout">
                                <i class="fa fa-sign-out"></i> Logout
                            </a>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="btn btn-outline-primary ms-2" href="{{ url('/login') }}">
                                <i class="fa fa-user"></i> Login
                            </a>
                        </li>
                    @endif
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="content-wrapper">
        @yield('content')
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h5>About WorldMakers.in</h5>
                    <p>India's leading job portal for civil engineering professionals. Connecting talent with
                        opportunities
                        in construction, architecture, and infrastructure.</p>
                </div>
                <div class="col-md-2">
                    <h5>Quick Links</h5>
                    <ul>
                        <li><a href="#">About Us</a></li>
                        <li><a href="#">Contact Us</a></li>
                        <li><a href="#">Privacy Policy</a></li>
                        <li><a href="#">Terms of Use</a></li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h5>For Candidates</h5>
                    <ul>
                        <li><a href="#">Browse Jobs</a></li>
                        <li><a href="#">Search Companies</a></li>
                        <li><a href="#">Career Advice</a></li>
                        <li><a href="#">Resume Tips</a></li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h5>For Employers</h5>
                    <ul>
                        <li><a href="#">Post a Job</a></li>
                        <li><a href="#">Search Resume</a></li>
                        <li><a href="#">Pricing Plans</a></li>
                        <li><a href="#">Employer Login</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; {{ date('Y') }} WorldMakers.in - All Rights Reserved | Civil Engineering Jobs Portal</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    @yield('scripts')

</body>

</html>