{{-- resources/views/home.blade.php --}}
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
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet>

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
            line-height: 1.6;
        }

        /* Header & Navigation */
        .top-header {
            background-color: #f8f9fa;
            color: #666;
            padding: 8px 0;
            font-size: 14px;
            border-bottom: 1px solid #e9ecef;
        }

        .navbar {
            background: white !important;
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
            margin: 0 10px;
            transition: color 0.3s;
            position: relative;
        }

        .nav-link:hover {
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

        .nav-link:hover::after {
            width: 70%;
        }

        /* Hero Section */
        .hero-section {
            background: linear-gradient(105deg, #f8f9fa 0%, #e9ecef 100%);
            padding: 80px 0;
            margin-bottom: 60px;
        }

        .hero-title {
            font-size: 52px;
            font-weight: 700;
            line-height: 1.2;
            margin-bottom: 20px;
            color: #2c3e50;
        }

        .hero-title span {
            color: #00b19e;
            display: block;
            font-size: 48px;
        }

        .hero-description {
            font-size: 18px;
            color: #666;
            margin-bottom: 30px;
        }

        .feature-list {
            list-style: none;
            padding: 0;
            margin: 25px 0;
        }

        .feature-list li {
            margin-bottom: 12px;
            font-size: 16px;
            color: #555;
        }

        .feature-list i {
            color: #00b19e;
            margin-right: 10px;
        }

        .btn-primary-custom {
            background: #00b19e;
            border: none;
            color: white;
            padding: 12px 35px;
            border-radius: 5px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-primary-custom:hover {
            background: #008b7a;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 177, 158, 0.3);
        }

        .btn-outline-custom {
            background: transparent;
            border: 2px solid #368ba2;
            color: #368ba2;
            padding: 12px 35px;
            border-radius: 5px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-outline-custom:hover {
            background: #368ba2;
            color: white;
            transform: translateY(-2px);
        }

        /* Why Us Section */
        .why-us-section {
            padding: 60px 0;
            background: white;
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
            max-width: 700px;
            margin: 0 auto;
        }

        .feature-card {
            text-align: center;
            padding: 30px;
            border-radius: 10px;
            background: #f8f9fa;
            height: 100%;
            transition: transform 0.3s;
        }

        .feature-card:hover {
            transform: translateY(-5px);
        }

        .feature-icon {
            width: 80px;
            height: 80px;
            margin: 0 auto 20px;
            background: linear-gradient(135deg, #00b19e20 0%, #368ba220 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .feature-icon i {
            font-size: 36px;
            color: #00b19e;
        }

        .feature-card h3 {
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 15px;
            color: #2c3e50;
        }

        .feature-card p {
            color: #666;
            font-size: 14px;
            margin-bottom: 0;
        }

        /* Jobs Section */
        .jobs-section {
            padding: 60px 0;
            background: #f8f9fa;
        }

        .job-card {
            background: white;
            border-radius: 10px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            transition: all 0.3s;
        }

        .job-card:hover {
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .company-name {
            color: #368ba2;
            font-size: 14px;
            margin-bottom: 5px;
            font-weight: 500;
        }

        .job-title {
            font-size: 20px;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 10px;
        }

        .company-location {
            color: #666;
            font-size: 14px;
            margin-bottom: 15px;
        }

        .company-location i {
            color: #00b19e;
            margin-right: 5px;
        }

        .salary {
            font-size: 18px;
            font-weight: 600;
            color: #00b19e;
            margin-bottom: 15px;
        }

        .job-tags {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .job-tag {
            background: #e9ecef;
            padding: 5px 12px;
            border-radius: 15px;
            font-size: 12px;
            color: #555;
        }

        .job-tag.technical {
            background: #368ba220;
            color: #368ba2;
        }

        .job-tag.non-technical {
            background: #00b19e20;
            color: #00b19e;
        }

        /* Stats Section */
        .stats-section {
            padding: 60px 0;
            background: linear-gradient(135deg, #368ba2 0%, #00b19e 100%);
            color: white;
        }

        .stat-card {
            text-align: center;
            padding: 30px;
        }

        .stat-number {
            font-size: 48px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .stat-label {
            font-size: 16px;
            opacity: 0.9;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* Contact Section */
        .contact-section {
            padding: 60px 0;
            background: white;
        }

        .contact-card {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 40px;
            text-align: center;
        }

        .contact-card h3 {
            font-size: 28px;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 15px;
        }

        .contact-card p {
            color: #666;
            margin-bottom: 30px;
        }

        .contact-info {
            display: flex;
            justify-content: center;
            gap: 30px;
            flex-wrap: wrap;
        }

        .contact-item {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #368ba2;
        }

        .contact-item i {
            font-size: 24px;
            color: #00b19e;
        }

        /* Footer */
        .footer {
            background: #2c3e50;
            color: white;
            padding: 30px 0;
            text-align: center;
        }

        .footer a {
            color: #00b19e;
            text-decoration: none;
        }

        .footer a:hover {
            color: #368ba2;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hero-title {
                font-size: 36px;
            }
            .hero-title span {
                font-size: 32px;
            }
            .section-title h2 {
                font-size: 28px;
            }
        }
    </style>
</header>
<body>
    <!-- Top Header -->
    <div class="top-header" style="background: #2c3e50;">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <i class="far fa-envelope"></i> info@worldmakers.in |
                <i class="fas fa-phone-alt"></i> +91-XXXXXXXXXX
            </div>
            <div class="col-md-6 text-end">
                <a href="{{ route('login') }}" class="text-decoration-none" style="color: #666;">Login</a> |
                <a href="{{ route('register') }}" class="text-decoration-none" style="color: #666;">Register</a>
            </div>
        </div>
    </div>
    </div>


    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">
                World<span>Makers</span>.in
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ url('/') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('companies.*') ? 'active' : '' }}" href="{{ route('companies.index') }}">Companies</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('suppliers.*') ? 'active' : '' }}" href="{{ route('suppliers.index') }}">Suppliers</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('jobs.*') ? 'active' : '' }}" href="{{ route('jobs.index') }}">Jobs</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">Contact</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="hero-title">
                        We Will Choose<br>
                        <span>Best For You</span>
                    </h1>
                    <p class="hero-description">
                        We are providing Placement Service, Company listing (like – contractors, valuers, property dealers, designer etc.) and Materials Supplier etc.
                    </p>
                    <ul class="feature-list">
                        <li><i class="fas fa-check-circle"></i> Placement Services for Students</li>
                        <li><i class="fas fa-check-circle"></i> Company Listings (Contractors, Valuers, Builders, etc.)</li>
                        <li><i class="fas fa-check-circle"></i> 28+ Categories of Material Suppliers</li>
                        <li><i class="fas fa-check-circle"></i> Machinery & Equipment (JCB, Crane etc.)</li>
                    </ul>
                    <div class="mt-4">
                        <a href="{{ route('register') }}" class="btn btn-primary-custom me-3">Get Started</a>
                        <a href="{{ route('companies.index') }}" class="btn btn-outline-custom">Browse Companies</a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <img src="{{ asset('images/hero-illustration.svg') }}" alt="Civil Engineering Jobs" class="img-fluid">
                </div>
            </div>
        </div>
    </section>

    <!-- Why Us Section -->
    <section class="why-us-section">
        <div class="container">
            <div class="section-title">
                <h2>Why We Are The Best</h2>
                <p>Let's take the first step together and help you win your case. We are here every step of the way.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <h3>Placement Services</h3>
                        <p>We provide placement services for students in top construction companies across India.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-building"></i>
                        </div>
                        <h3>Company Listings</h3>
                        <p>Contractors, valuers, builders, property dealers, interior designers and more.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-tools"></i>
                        </div>
                        <h3>Material Suppliers</h3>
                        <p>Tiles, bricks, cement, sanitary, kitchen accessories, fancy lights, gardening and 28+ categories.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-tractor"></i>
                        </div>
                        <h3>Machinery & Equipment</h3>
                        <p>JCB, Crane and all types of construction machinery and equipment.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-file-signature"></i>
                        </div>
                        <h3>Semi Gov. Tenders</h3>
                        <p>Information about semi-government tenders and bidding opportunities.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-handshake"></i>
                        </div>
                        <h3>All in One Platform</h3>
                        <p>Everything related to civil engineering sector on a single platform.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Jobs Section -->
    <section class="jobs-section">
        <div class="container">
            <div class="section-title">
                <h2>Latest Jobs</h2>
                <p>Find your next opportunity in civil engineering</p>
            </div>
            <div class="row">
                @forelse($latestJobs ?? [] as $job)
                    <div class="col-lg-6">
                        <div class="job-card">
                            <div class="company-name">{{ $job->company_name }}</div>
                            <h3 class="job-title">{{ $job->title }}</h3>
                            <div class="company-location">
                                <i class="fas fa-map-marker-alt"></i> {{ $job->location }}
                            </div>
                            <div class="salary">{{ $job->salary }}</div>
                            <div class="job-tags">
                                @if($job->is_technical)
                                    <span class="job-tag technical">Technical Jobs</span>
                                @endif
                                @if($job->is_non_technical)
                                    <span class="job-tag non-technical">Non-Technical Jobs</span>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    {{-- Static example jobs from the website --}}
                    <div class="col-lg-6">
                        <div class="job-card">
                            <div class="company-name">Aryan Infraheight Developers Private Limited</div>
                            <h3 class="job-title">Senior Foreman</h3>
                            <div class="company-location">
                                <i class="fas fa-map-marker-alt"></i> Mamura Chowk, Gautam Budh Nagar, Uttar Pradesh
                            </div>
                            <div class="salary">₹20,000.00 - ₹40,000.00 per month</div>
                            <div class="job-tags">
                                <span class="job-tag non-technical">Non-Technical Jobs</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="job-card">
                            <div class="company-name">AssetMax Warehousing Pvt Ltd</div>
                            <h3 class="job-title">Warehouse Constructor</h3>
                            <div class="company-location">
                                <i class="fas fa-map-marker-alt"></i> Mahipalpur, Delhi, Delhi
                            </div>
                            <div class="salary">₹30,000.00</div>
                            <div class="job-tags">
                                <span class="job-tag non-technical">Non-Technical Jobs</span>
                                <span class="job-tag technical">Technical Jobs</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="job-card">
                            <div class="company-name">Supertech Limited</div>
                            <h3 class="job-title">Site Supervisor (Civil)</h3>
                            <div class="company-location">
                                <i class="fas fa-map-marker-alt"></i> Supertech Hues, Badshahpur, Haryana
                            </div>
                            <div class="salary">₹25,000.00</div>
                            <div class="job-tags">
                                <span class="job-tag non-technical">Non-Technical Jobs</span>
                                <span class="job-tag technical">Technical Jobs</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="job-card">
                            <div class="company-name">Saurabh Steels.</div>
                            <h3 class="job-title">Graphic Designer</h3>
                            <div class="company-location">
                                <i class="fas fa-map-marker-alt"></i> S-85, Badli Industrial Area, New Delhi-110042, BADLI EXCHANGE, Delhi-NCR - 110001
                            </div>
                            <div class="salary">₹25,000.00</div>
                            <div class="job-tags">
                                <span class="job-tag technical">Technical Jobs</span>
                            </div>
                        </div>
                    </div>
                @endforelse
            </div>
            <div class="text-center mt-4">
                <a href="{{ route('jobs.index') }}" class="btn btn-primary-custom">View All Jobs</a>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="container">
            <div class="row">
                <div class="col-md-3 col-6">
                    <div class="stat-card">
                        <div class="stat-number">5000+</div>
                        <div class="stat-label">Students Placement</div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-card">
                        <div class="stat-number">1000+</div>
                        <div class="stat-label">Companies</div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-card">
                        <div class="stat-number">500+</div>
                        <div class="stat-label">Suppliers</div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-card">
                        <div class="stat-number">28+</div>
                        <div class="stat-label">Categories</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="contact-section">
        <div class="container">
            <div class="contact-card">
                <h3>we will assist you in any issue and conflict</h3>
                <p>If you have any questions or queries feel free to contact us by telephone or email.</p>
                <div class="contact-info">
                    <div class="contact-item">
                        <i class="fas fa-phone-alt"></i>
                        <span>+91-XXXXXXXXXX</span>
                    </div>
                    <div class="contact-item">
                        <i class="far fa-envelope"></i>
                        <span>info@worldmakers.in</span>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <span>Delhi NCR, India</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <p>&copy; {{ date('Y') }} WorldMakers.in. All rights reserved. |
                <a href="{{ route('privacy') }}">Privacy Policy</a> |
                <a href="{{ route('terms') }}">Terms of Use</a>
            </p>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    {{-- Yield for additional page-specific scripts --}}
    @yield('scripts')
    </body>
</html>