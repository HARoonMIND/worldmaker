{{-- resources/views/home.blade.php --}}
        <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - WorldMakers.in - Job Civil Engg.(B.Tech, B.Arch, Polytech, ITI etc)</title>

    @include('partials.favicon')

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
            background-color: #ffffff;
            color: #333333;
        }

        /* Header Styles */
        .top-header {
            background-color: #368ba2;
            color: white;
            padding: 8px 0;
            font-size: 14px;
        }

        .top-header a {
            color: white;
            transition: opacity 0.3s;
        }

        .top-header a:hover {
            opacity: 0.9;
            color: white;
        }

        .navbar {
            background-color: #ffffff;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            padding: 15px 0;
        }

        .navbar-brand {
            font-size: 26px;
            font-weight: 700;
            color: #368ba2 !important;
        }

        .navbar-brand span {
            color: #00b19e;
        }

        .nav-link {
            color: #2c3e50 !important;
            font-weight: 500;
            margin: 0 5px;
            transition: color 0.3s;
            position: relative;
            padding: 0.5rem 0.5rem !important;
        }

        .nav-link:hover {
            color: #00b19e !important;
        }

        .nav-link.active {
            color: #00b19e !important;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 50%;
            transform: translateX(-50%);
            width: 0;
            height: 2px;
            background: #00b19e;
            transition: width 0.3s;
        }

        .nav-link:hover::after,
        .nav-link.active::after {
            width: 70%;
        }

        /* Buttons */
        .btn-primary {
            background: #00b19e;
            border: none;
            color: white;
            padding: 10px 25px;
            border-radius: 5px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background: #008b7a;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 177, 158, 0.3);
        }

        .btn-outline-primary {
            background: transparent;
            border: 2px solid #368ba2;
            color: #368ba2;
            padding: 10px 25px;
            border-radius: 5px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-outline-primary:hover {
            background: #368ba2;
            color: white;
            transform: translateY(-2px);
        }

        .btn-outline-light {
            border: 2px solid white;
            color: white;
            padding: 10px 25px;
            border-radius: 5px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-outline-light:hover {
            background: white;
            color: #00b19e;
            transform: translateY(-2px);
        }

        .btn-danger {
            background: #00b19e;
            border: none;
            color: white;
            padding: 12px 30px;
            border-radius: 5px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-danger:hover {
            background: #008b7a;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 177, 158, 0.3);
        }

        .btn-light {
            background: white;
            color: #368ba2;
            padding: 12px 30px;
            border-radius: 5px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-light:hover {
            background: #f8f9fa;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        /* Hero Section */
        .hero-section {
            background: linear-gradient(135deg, #368ba2 0%, #00b19e 100%);
            color: white;
            padding: 80px 0;
            text-align: center;
        }

        .hero-section h1 {
            font-size: 48px;
            font-weight: 700;
            margin-bottom: 20px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
        }

        .hero-section p {
            font-size: 20px;
            margin-bottom: 30px;
            opacity: 0.95;
        }

        .search-box .form-control {
            border: none;
            border-radius: 8px;
            padding: 15px 20px;
            font-size: 16px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .search-box .form-control:focus {
            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
            outline: none;
        }

        /* Category Cards */
        .category-section {
            padding: 80px 0;
            background: #ffffff;
        }

        .section-title {
            text-align: center;
            margin-bottom: 50px;
        }

        .section-title h2 {
            font-size: 36px;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 15px;
        }

        .section-title p {
            color: #666;
            font-size: 18px;
        }

        .category-card {
            background: white;
            border-radius: 15px;
            padding: 35px 25px;
            text-align: center;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            transition: all 0.3s;
            margin-bottom: 30px;
            height: 100%;
            border: 1px solid rgba(0,0,0,0.03);
        }

        .category-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 30px rgba(0, 177, 158, 0.15);
            border-color: #00b19e;
        }

        .category-card .icon {
            font-size: 60px;
            margin-bottom: 20px;
            color: #00b19e;
        }

        .category-card h3 {
            font-size: 22px;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 15px;
        }

        .category-card p {
            color: #666;
            font-size: 14px;
            margin-bottom: 20px;
            line-height: 1.8;
        }

        .category-card .btn {
            background: transparent;
            color: #368ba2;
            border: 2px solid #368ba2;
            padding: 8px 25px;
            border-radius: 5px;
            transition: all 0.3s;
        }

        .category-card .btn:hover {
            background: #368ba2;
            color: white;
        }

        /* Featured Jobs Section */
        .featured-jobs {
            background: #f8f9fa;
            padding: 80px 0;
        }

        .job-card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            transition: all 0.3s;
            border: 1px solid rgba(0,0,0,0.03);
        }

        .job-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 177, 158, 0.15);
            border-color: #00b19e;
        }

        .job-card .company-logo {
            width: 70px;
            height: 70px;
            border-radius: 12px;
            object-fit: cover;
            margin-bottom: 15px;
            border: 2px solid #f0f0f0;
        }

        .job-card h4 {
            font-size: 20px;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 8px;
        }

        .job-card .company-name {
            color: #666;
            font-size: 15px;
            margin-bottom: 15px;
        }

        .job-card .job-details {
            display: flex;
            gap: 15px;
            margin-bottom: 15px;
            flex-wrap: wrap;
        }

        .job-card .job-details span {
            font-size: 13px;
            color: #666;
            background: #f8f9fa;
            padding: 5px 12px;
            border-radius: 20px;
        }

        .job-card .job-details i {
            color: #00b19e;
            margin-right: 5px;
        }

        .badge.bg-success {
            background: #00b19e !important;
            padding: 5px 12px;
            border-radius: 20px;
            font-weight: 500;
        }

        /* Stats Section */
        .stats-section {
            background: linear-gradient(135deg, #368ba2 0%, #00b19e 100%);
            color: white;
            padding: 60px 0;
        }

        .stat-item {
            text-align: center;
            padding: 20px;
        }

        .stat-item h2 {
            font-size: 48px;
            font-weight: 700;
            margin-bottom: 10px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
        }

        .stat-item p {
            font-size: 18px;
            opacity: 0.95;
        }

        /* Footer */
        .footer {
            background: linear-gradient(135deg, #2c3e50 0%, #368ba2 100%);
            color: white;
            padding: 60px 0 20px;
        }

        .footer h5 {
            font-weight: 600;
            margin-bottom: 20px;
            position: relative;
            padding-bottom: 10px;
        }

        .footer h5::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 40px;
            height: 2px;
            background: #00b19e;
        }

        .footer p {
            color: rgba(255,255,255,0.8);
            line-height: 1.8;
        }

        .footer ul {
            list-style: none;
            padding: 0;
        }

        .footer ul li {
            margin-bottom: 12px;
        }

        .footer ul li a {
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            transition: all 0.3s;
        }

        .footer ul li a:hover {
            color: #00b19e;
            padding-left: 5px;
        }

        .footer-bottom {
            border-top: 1px solid rgba(255,255,255,0.1);
            margin-top: 40px;
            padding-top: 20px;
            text-align: center;
            color: rgba(255,255,255,0.7);
        }

        /* Social Icons */
        .social-icon {
            display: inline-block;
            width: 36px;
            height: 36px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
            text-align: center;
            line-height: 36px;
            margin-left: 8px;
            transition: all 0.3s;
        }

        .social-icon:hover {
            background: #00b19e;
            transform: translateY(-3px);
        }

        /* Page Loader */
        .page-loader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #368ba2 0%, #00b19e 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            transition: opacity 0.5s ease, visibility 0.5s ease;
        }

        .page-loader.hidden {
            opacity: 0;
            visibility: hidden;
        }

        .loader-content {
            text-align: center;
            color: white;
        }

        .loader-logo {
            font-size: 48px;
            font-weight: 700;
            margin-bottom: 20px;
            animation: fadeInScale 1s ease;
        }

        .loader-logo span {
            color: #00b19e;
            font-size: 44px;
        }

        .loader-spinner {
            width: 60px;
            height: 60px;
            border: 4px solid rgba(255, 255, 255, 0.2);
            border-top: 4px solid white;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: 0 auto 20px;
        }

        .loader-text {
            font-size: 18px;
            font-weight: 500;
            opacity: 0.9;
            animation: fadeIn 1.5s ease;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        @keyframes fadeInScale {
            0% {
                opacity: 0;
                transform: scale(0.8);
            }
            100% {
                opacity: 1;
                transform: scale(1);
            }
        }

        @keyframes fadeIn {
            0% { opacity: 0; }
            100% { opacity: 1; }
        }

        /* Hide scrollbar initially */
        body.loading {
            overflow: hidden;
        }

        /* Subscription Modal Styles */
        .plan-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .plan-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        .price-display .strikethrough {
            text-decoration: line-through;
            font-size: 0.8em;
        }

        .modal-content {
            border-radius: 15px;
            border: none;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        }

        .modal-header {
            background: linear-gradient(135deg, #368ba2 0%, #00b19e 100%);
            color: white;
            border-radius: 15px 15px 0 0;
            padding: 20px 30px;
        }

        .modal-header .btn-close {
            filter: brightness(0) invert(1);
        }

        .subscribe-btn {
            transition: all 0.3s ease;
        }

        .subscribe-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(54, 139, 162, 0.3);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hero-section h1 {
                font-size: 32px;
            }

            .hero-section p {
                font-size: 16px;
            }

            .section-title h2 {
                font-size: 28px;
            }

            .stat-item h2 {
                font-size: 36px;
            }

            .navbar-brand {
                font-size: 22px;
            }
        }
    </style>
</head>
<body class="loading">
<!-- Page Loader -->
<div class="page-loader" id="pageLoader">
    <div class="loader-content">
        <div class="loader-logo">
            World<span>Makers</span>.in
        </div>
        <div class="loader-spinner"></div>
        <div class="loader-text">Loading amazing opportunities...</div>
    </div>
</div>
<!-- Top Header -->
<div class="top-header">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                @isset($contactInfo)
                <i class="far fa-envelope"></i>
                <a href="mailto:{{ $contactInfo['email'] }}" class="text-white text-decoration-none me-3">
                    {{ $contactInfo['email'] }}
                </a>
                <i class="fas fa-phone-alt ms-2"></i>
                <a href="tel:{{ $contactInfo['phone'] }}" class="text-white text-decoration-none">
                    {{ $contactInfo['phone'] }}
                </a>
@else
                <i class="far fa-envelope"></i>
                <a href="mailto:contact@worldmakers.in" class="text-white text-decoration-none me-3">
                    contact@worldmakers.in
                </a>
                <i class="fas fa-phone-alt ms-2"></i>
                <a href="tel:+911234567890" class="text-white text-decoration-none">
                    +91 1234567890
                </a>
@endisset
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
        <a class="navbar-brand" href="{{ url('/') }}">
            World<span>Makers</span>.in
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item">
                    <a class="nav-link active" href="{{ url('/') }}">
                        Home
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/#') }}">
                        Find Jobs
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/companies') }}">
                        Companies
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/about') }}">
                        About Us
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/contact') }}">
                        Contact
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

                <li class="nav-item ms-2">
                    <a class="btn btn-primary" href="{{ url('/#') }}">
                        Post a Job
                    </a>
                </li>

                <li class="nav-item ms-2">
                    <a class="btn btn-outline-primary" href="{{ url('/login') }}">
                        Login
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

        <!-- Hero Section -->
        <section class="hero-section">
            <div class="container">
                <h1>{{ isset($heroContent['main_title']) ? $heroContent['main_title'] : 'We Will Choose Best For You' }}</h1>
                <p>{{ isset($heroContent['subtitle']) ? $heroContent['subtitle'] : 'Placement Services | Company Listings | Material Suppliers' }}</p>

        <div class="search-box mt-4">
            <form class="row g-3 justify-content-center">
                <div class="col-md-4">
                    <input type="text" class="form-control form-control-lg"
                           placeholder="{{ isset($heroContent['search_placeholder_job']) ? $heroContent['search_placeholder_job'] : 'Job Title or Keywords' }}">
                </div>
                <div class="col-md-3">
                    <input type="text" class="form-control form-control-lg"
                           placeholder="{{ isset($heroContent['search_placeholder_location']) ? $heroContent['search_placeholder_location'] : 'Location' }}">
                </div>
                <div class="col-md-2">
                    <button type="submit"
                            class="btn btn-danger btn-lg w-100">{{ isset($heroContent['search_button']) ? $heroContent['search_button'] : 'Search Jobs' }}</button>
                </div>
            </form>
        </div>

        <div class="mt-4">
            <a href="{{ url('/companies') }}" class="btn btn-light btn-lg me-2">
                <i class="fas fa-building me-2"></i>{{ isset($heroContent['browse_all_text']) ? $heroContent['browse_all_text'] : 'Browse Companies' }}
            </a>
            <a href="{{ url('/suppliers') }}" class="btn btn-outline-light btn-lg">
                <i class="fas fa-truck me-2"></i>{{ isset($heroContent['employers_text']) ? $heroContent['employers_text'] : 'Browse Suppliers' }}
            </a>
        </div>
    </div>
</section>

<!-- Category Section -->
<section class="category-section">
    <div class="container">
        <div class="section-title">
            <h2>{{ isset($categoryContent['title']) ? $categoryContent['title'] : 'Explore Categories' }}</h2>
            <p>{{ isset($categoryContent['subtitle']) ? $categoryContent['subtitle'] : 'Find opportunities in various civil engineering domains' }}</p>
        </div>
        <div class="row">
            @forelse($categories ?? [] as $category)
                <div class="col-lg-3 col-md-6">
                    <div class="category-card">
                        <div class="icon">
                            <i class="{{ $category->icon_class ?? 'fas fa-hard-hat' }}"></i>
                        </div>
                        <h3>{{ $category->title }}</h3>
                        <p>{{ $category->description }}</p>
                        <a href="{{ isset($category->link_url) ? $category->link_url : '#' }}" class="btn">View Jobs</a>
                    </div>
                </div>
            @empty
                {{-- Static categories from worldmakers.in --}}
                <div class="col-lg-3 col-md-6">
                    <div class="category-card">
                        <div class="icon">
                            <i class="fas fa-hard-hat"></i>
                        </div>
                        <h3>Civil Engineering</h3>
                        <p>B.Tech, B.Arch, Polytechnic, ITI opportunities in top construction companies</p>
                        <a href="{{ url('/#') }}" class="btn">View Jobs</a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="category-card">
                        <div class="icon">
                            <i class="fas fa-building"></i>
                        </div>
                        <h3>Construction</h3>
                        <p>Building, infrastructure, and development projects across India</p>
                        <a href="{{ url('/#') }}" class="btn">View Jobs</a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="category-card">
                        <div class="icon">
                            <i class="fas fa-drafting-compass"></i>
                        </div>
                        <h3>Architecture</h3>
                        <p>Design, planning, and architectural services positions</p>
                        <a href="{{ url('/#') }}" class="btn">View Jobs</a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="category-card">
                        <div class="icon">
                            <i class="fas fa-tools"></i>
                        </div>
                        <h3>Material Suppliers</h3>
                        <p>Tiles, bricks, cement, sanitary, and 28+ categories</p>
                        <a href="{{ url('/suppliers') }}" class="btn">View Suppliers</a>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- Featured Jobs Section -->
<section class="featured-jobs">
    <div class="container">
        <div class="section-title">
            <h2>{{ isset($featuredJobsContent['title']) ? $featuredJobsContent['title'] : 'Latest Job Openings' }}</h2>
            <p>{{ isset($featuredJobsContent['subtitle']) ? $featuredJobsContent['subtitle'] : 'Recent opportunities from top employers' }}</p>
        </div>
        <div class="row">
            @forelse($featuredJobs ?? [] as $job)
                <div class="col-md-6">
                    <div class="job-card">
                        <img src="{{ $job->logo_url ?? 'https://via.placeholder.com/70' }}" alt="{{ $job->company_name }}" class="company-logo">
                        <h4>{{ $job->title }}</h4>
                        <p class="company-name">{{ $job->company_name }}</p>
                        <div class="job-details">
                            <span><i class="fas fa-map-marker-alt"></i> {{ $job->location }}</span>
                            <span><i class="fas fa-briefcase"></i> {{ $job->experience }}</span>
                            <span><i class="fas fa-rupee-sign"></i> {{ $job->salary }}</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="badge bg-success">{{ $job->job_type ?? 'Full Time' }}</span>
                            <a href="{{ url('/#') }}" class="btn btn-sm btn-primary apply-btn">
    <i class="fas fa-paper-plane me-1"></i>Apply Now
</a>
                        </div>
                    </div>
                </div>
            @empty
                {{-- Static jobs from worldmakers.in --}}
                <div class="col-md-6">
                    <div class="job-card">
                        <img src="https://via.placeholder.com/70/368ba2/ffffff?text=ABC" alt="Company" class="company-logo">
                        <h4>Senior Civil Engineer</h4>
                        <p class="company-name">Aryan Infraheight Developers Pvt Ltd</p>
                        <div class="job-details">
                            <span><i class="fas fa-map-marker-alt"></i> Noida, Uttar Pradesh</span>
                            <span><i class="fas fa-briefcase"></i> 5-8 Years</span>
                            <span><i class="fas fa-rupee-sign"></i> 8-12 LPA</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="badge bg-success">Full Time</span>
                            <a href="#" class="btn btn-sm btn-primary">Apply Now</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="job-card">
                        <img src="https://via.placeholder.com/70/00b19e/ffffff?text=XYZ" alt="Company" class="company-logo">
                        <h4>Site Supervisor (Civil)</h4>
                        <p class="company-name">Supertech Limited</p>
                        <div class="job-details">
                            <span><i class="fas fa-map-marker-alt"></i> Gurugram, Haryana</span>
                            <span><i class="fas fa-briefcase"></i> 3-5 Years</span>
                            <span><i class="fas fa-rupee-sign"></i> ₹25,000/month</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="badge bg-success">Full Time</span>
                            <a href="#" class="btn btn-sm btn-primary">Apply Now</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="job-card">
                        <img src="https://via.placeholder.com/70/368ba2/ffffff?text=AM" alt="Company" class="company-logo">
                        <h4>Warehouse Constructor</h4>
                        <p class="company-name">AssetMax Warehousing Pvt Ltd</p>
                        <div class="job-details">
                            <span><i class="fas fa-map-marker-alt"></i> Delhi</span>
                            <span><i class="fas fa-briefcase"></i> 2-4 Years</span>
                            <span><i class="fas fa-rupee-sign"></i> ₹30,000/month</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="badge bg-success">Full Time</span>
                            <a href="#" class="btn btn-sm btn-primary">Apply Now</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="job-card">
                        <img src="https://via.placeholder.com/70/00b19e/ffffff?text=SS" alt="Company" class="company-logo">
                        <h4>Graphic Designer</h4>
                        <p class="company-name">Saurabh Steels</p>
                        <div class="job-details">
                            <span><i class="fas fa-map-marker-alt"></i> Delhi NCR</span>
                            <span><i class="fas fa-briefcase"></i> 1-3 Years</span>
                            <span><i class="fas fa-rupee-sign"></i> ₹25,000/month</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="badge bg-success">Full Time</span>
                            <a href="#" class="btn btn-sm btn-primary">Apply Now</a>
                        </div>
                    </div>
                </div>
            @endforelse
        </div>
        <div class="text-center mt-4">
            <a href="{{ url('/#') }}" class="btn btn-primary btn-lg">
                <i class="fas fa-search me-2"></i>View All Jobs
            </a>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="stats-section">
    <div class="container">
        <div class="row">
            @forelse($stats ?? [] as $stat)
                <div class="col-md-3 col-6">
                    <div class="stat-item">
                        <h2>{{ $stat->number }}</h2>
                        <p>{{ $stat->title }}</p>
                    </div>
                </div>
            @empty
                <div class="col-md-3 col-6">
                    <div class="stat-item">
                        <h2>5000+</h2>
                        <p>Students Placed</p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-item">
                        <h2>1000+</h2>
                        <p>Companies</p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-item">
                        <h2>500+</h2>
                        <p>Suppliers</p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-item">
                        <h2>28+</h2>
                        <p>Categories</p>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="footer">
    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <h5>About WorldMakers.in</h5>
                <p>India's leading job portal for civil engineering professionals. Connecting talent with opportunities in construction, architecture, and infrastructure since 2020.</p>
                <div class="mt-3">
                    <i class="fas fa-map-marker-alt me-2" style="color: #00b19e;"></i> Delhi NCR, India<br>
                    <i class="fas fa-phone-alt me-2 mt-2" style="color: #00b19e;"></i> +91 1234567890<br>
                    <i class="far fa-envelope me-2 mt-2" style="color: #00b19e;"></i> contact@worldmakers.in
                </div>
            </div>
            <div class="col-md-2">
                <h5>Quick Links</h5>
                <ul>
                    <li><a href="{{ url('/about') }}"><i class="fas fa-chevron-right me-2" style="font-size: 12px;"></i>About Us</a></li>
                    <li><a href="{{ url('/contact') }}"><i class="fas fa-chevron-right me-2" style="font-size: 12px;"></i>Contact Us</a></li>
                    <li><a href="{{ url('/#') }}"><i class="fas fa-chevron-right me-2" style="font-size: 12px;"></i>Privacy Policy</a></li>
                    <li><a href="{{ url('/#') }}"><i class="fas fa-chevron-right me-2" style="font-size: 12px;"></i>Terms of Use</a></li>
                </ul>
            </div>
            <div class="col-md-3">
                <h5>For Candidates</h5>
                <ul>
                    <li><a href="{{ url('/#') }}"><i class="fas fa-chevron-right me-2" style="font-size: 12px;"></i>Browse Jobs</a></li>
                    <li><a href="{{ url('/companies') }}"><i class="fas fa-chevron-right me-2" style="font-size: 12px;"></i>Search Companies</a></li>
                    <li><a href="#"><i class="fas fa-chevron-right me-2" style="font-size: 12px;"></i>Career Advice</a></li>
                    <li><a href="#"><i class="fas fa-chevron-right me-2" style="font-size: 12px;"></i>Resume Tips</a></li>
                </ul>
            </div>
            <div class="col-md-3">
                <h5>For Employers</h5>
                <ul>
                    <li><a href="{{ url('/#') }}"><i class="fas fa-chevron-right me-2" style="font-size: 12px;"></i>Post a Job</a></li>
                    <li><a href="#"><i class="fas fa-chevron-right me-2" style="font-size: 12px;"></i>Search Resume</a></li>
                    <li><a href="#"><i class="fas fa-chevron-right me-2" style="font-size: 12px;"></i>Pricing Plans</a></li>
                    <li><a href="{{ url('/login') }}"><i class="fas fa-chevron-right me-2" style="font-size: 12px;"></i>Employer Login</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <div class="row">
                <div class="col-md-6 text-md-start text-center">
                    <p>&copy; {{ date('Y') }} WorldMakers.in - All Rights Reserved</p>
                </div>
                <div class="col-md-6 text-md-end text-center">
                    <p>Designed with <i class="fas fa-heart" style="color: #00b19e;"></i> for Civil Engineers</p>
                </div>
            </div>
        </div>
    </div>
</footer>

<!-- Subscription Modal -->
<div class="modal fade" id="subscriptionModal" tabindex="-1" aria-labelledby="subscriptionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title" id="subscriptionModalLabel">
                    <i class="fas fa-crown me-2" style="color: #00b19e;"></i>
                    Choose Your Subscription Plan
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-4">
                    <h4 class="text-primary">Student Subscription Plans</h4>
                    <p class="text-muted">Unlock unlimited job opportunities and advance your career</p>
                </div>
                
                <div class="row">
                    <!-- FREE Plan -->
                    <div class="col-md-6 mb-3">
                        <div class="card plan-card h-100">
                            <div class="card-body text-center">
                                <h5 class="card-title text-muted">FREE</h5>
                                <div class="price-display mb-3">
                                    <span class="strikethrough text-muted">₹10</span>
                                    <div class="h2 text-primary mb-0">₹0</div>
                                    <small class="text-muted">Monthly</small>
                                </div>
                                <ul class="list-unstyled mb-4">
                                    <li><i class="fas fa-check text-success me-2"></i>Max 5 Jobs Apply</li>
                                    <li><i class="fas fa-check text-success me-2"></i>Technical & Non-technical</li>
                                </ul>
                                <button class="btn btn-outline-primary w-100 subscribe-btn" data-plan="FREE" data-price="0">
                                    <i class="fas fa-user-plus me-2"></i>Subscribe
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <!-- PAID Plan -->
                    <div class="col-md-6 mb-3">
                        <div class="card plan-card h-100 border-primary">
                            <div class="card-body text-center position-relative">
                                <span class="badge bg-danger position-absolute top-0 start-50 translate-middle-x mt-n3">POPULAR</span>
                                <h5 class="card-title text-primary">PAID</h5>
                                <div class="price-display mb-3">
                                    <div class="h2 text-primary mb-0">₹10</div>
                                    <small class="text-muted">Monthly</small>
                                </div>
                                <ul class="list-unstyled mb-4">
                                    <li><i class="fas fa-check text-success me-2"></i>Unlimited Technical Jobs</li>
                                    <li><i class="fas fa-check text-success me-2"></i>Unlimited Non-technical Jobs</li>
                                </ul>
                                <button class="btn btn-primary w-100 subscribe-btn" data-plan="PAID" data-price="10">
                                    <i class="fas fa-user-plus me-2"></i>Subscribe
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="alert alert-info mt-3">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>Need to register first?</strong> Click "Subscribe" to create your account and choose your plan.
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- Page Loader Script -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Hide loader when page is fully loaded
        window.addEventListener('load', function() {
            setTimeout(function() {
                const loader = document.getElementById('pageLoader');
                const body = document.body;
                
                // Add hidden class to fade out loader
                loader.classList.add('hidden');
                
                // Remove loading class from body to restore scrollbar
                body.classList.remove('loading');
                
                // Remove loader from DOM after transition completes
                setTimeout(function() {
                    loader.style.display = 'none';
                }, 500);
            }, 1500); // Show loader for at least 1.5 seconds
        });

        // Handle Apply buttons for non-logged-in users
        function handleApplyButtons() {
            const applyButtons = document.querySelectorAll('.apply-btn, [href*="apply"], .btn-apply');
            
            applyButtons.forEach(button => {
                // Check if user is not logged in (you may need to adjust this logic)
                if (!button.dataset.loggedIn) {
                    button.addEventListener('click', function(e) {
                        e.preventDefault();
                        
                        // Show subscription modal
                        const modal = new bootstrap.Modal(document.getElementById('subscriptionModal'));
                        modal.show();
                    });
                }
            });
        }

        // Handle Subscribe buttons in modal
        function handleSubscribeButtons() {
            const subscribeButtons = document.querySelectorAll('.subscribe-btn');
            
            subscribeButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const plan = this.dataset.plan;
                    const price = this.dataset.price;
                    
                    // Store selected plan in sessionStorage for use after registration
                    sessionStorage.setItem('selectedPlan', plan);
                    sessionStorage.setItem('selectedPrice', price);
                    
                    // Redirect to student registration page
                    window.location.href = '/register/student';
                });
            });
        }

        // Initialize all handlers
        handleApplyButtons();
        handleSubscribeButtons();
    });
</script>
</body>
</html>