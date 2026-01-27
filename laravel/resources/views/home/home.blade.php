<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - WorldMakers.in - Job Civil Engg.(B.Tech, B.Arch, Polytech, ITI etc)</title>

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

        /* Hero Section */
        .hero-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 80px 0;
            text-align: center;
        }

        .hero-section h1 {
            font-size: 48px;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .hero-section p {
            font-size: 20px;
            margin-bottom: 30px;
        }

        .hero-section .btn {
            padding: 12px 40px;
            font-size: 18px;
            border-radius: 50px;
            margin: 0 10px;
        }

        /* Category Cards */
        .category-section {
            padding: 60px 0;
        }

        .section-title {
            text-align: center;
            margin-bottom: 50px;
        }

        .section-title h2 {
            font-size: 36px;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 10px;
        }

        .section-title p {
            color: #7f8c8d;
            font-size: 18px;
        }

        .category-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s, box-shadow 0.3s;
            margin-bottom: 30px;
            height: 100%;
        }

        .category-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        }

        .category-card .icon {
            font-size: 60px;
            margin-bottom: 20px;
            color: #3498db;
        }

        .category-card h3 {
            font-size: 22px;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 15px;
        }

        .category-card p {
            color: #7f8c8d;
            font-size: 14px;
            margin-bottom: 20px;
        }

        .category-card .btn {
            background-color: #3498db;
            color: white;
            border: none;
            padding: 10px 30px;
            border-radius: 25px;
            transition: background-color 0.3s;
        }

        .category-card .btn:hover {
            background-color: #2980b9;
        }

        /* Featured Jobs Section */
        .featured-jobs {
            background-color: #ecf0f1;
            padding: 60px 0;
        }

        .job-card {
            background: white;
            border-radius: 10px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s;
        }

        .job-card:hover {
            transform: translateY(-5px);
        }

        .job-card .company-logo {
            width: 60px;
            height: 60px;
            border-radius: 10px;
            object-fit: cover;
            margin-bottom: 15px;
        }

        .job-card h4 {
            font-size: 20px;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 10px;
        }

        .job-card .company-name {
            color: #7f8c8d;
            font-size: 16px;
            margin-bottom: 15px;
        }

        .job-card .job-details {
            display: flex;
            gap: 15px;
            margin-bottom: 15px;
            flex-wrap: wrap;
        }

        .job-card .job-details span {
            font-size: 14px;
            color: #7f8c8d;
        }

        .job-card .job-details i {
            color: #3498db;
            margin-right: 5px;
        }

        /* Stats Section */
        .stats-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 60px 0;
        }

        .stat-item {
            text-align: center;
        }

        .stat-item h2 {
            font-size: 48px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .stat-item p {
            font-size: 18px;
        }

        /* Footer */
        .footer {
            background-color: #2c3e50;
            color: white;
            padding: 40px 0 20px;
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

        /* Color variations for category cards */
        .category-card:nth-child(1) .icon {
            color: #e74c3c;
        }

        .category-card:nth-child(2) .icon {
            color: #3498db;
        }

        .category-card:nth-child(3) .icon {
            color: #2ecc71;
        }

        .category-card:nth-child(4) .icon {
            color: #f39c12;
        }

        .category-card:nth-child(5) .icon {
            color: #9b59b6;
        }

        .category-card:nth-child(6) .icon {
            color: #1abc9c;
        }

        .category-card:nth-child(7) .icon {
            color: #e67e22;
        }

        .category-card:nth-child(8) .icon {
            color: #16a085;
        }
    </style>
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
        <a class="navbar-brand" href="#">World<span>Makers</span>.in</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link active" href="#">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">Find Jobs</a>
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
                        <li><a class="dropdown-item" href="{{ url('/register/student') }}">Student Registration</a></li>
                        <li><a class="dropdown-item" href="{{ url('/register/supplier') }}">Supplier Registration</a>
                        </li>
                        <li><a class="dropdown-item" href="{{ url('/register/company') }}">Company Registration</a></li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="btn btn-primary ms-2" href="#">Post a Job</a>
                </li>
                <li class="nav-item">
                    <a class="btn btn-outline-primary ms-2" href="{{ url('/login') }}">
                        <i class="fa fa-user"></i> Login
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <h1>Find Your Dream Civil Engineering Job</h1>
        <p>Connecting Talent with Opportunities in Construction Industry</p>
        <div class="search-box mt-4">
            <form class="row g-3 justify-content-center">
                <div class="col-md-4">
                    <input type="text" class="form-control form-control-lg" placeholder="Job Title or Keywords">
                </div>
                <div class="col-md-3">
                    <input type="text" class="form-control form-control-lg" placeholder="Location">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-danger btn-lg w-100">Search Jobs</button>
                </div>
            </form>
        </div>
        <div class="mt-4">
            <a href="#" class="btn btn-light btn-lg">Browse All Jobs</a>
            <a href="#" class="btn btn-outline-light btn-lg">For Employers</a>
        </div>
    </div>
</section>

<!-- Category Section -->
<section class="category-section">
    <div class="container">
        <div class="section-title">
            <h2>Browse Jobs By Category</h2>
            <p>Find the perfect opportunity in your field of expertise</p>
        </div>
        <div class="row">
            <div class="col-lg-3 col-md-6">
                <div class="category-card">
                    <div class="icon">
                        <i class="fas fa-building"></i>
                    </div>
                    <h3>Contractors</h3>
                    <p>Find top contractor positions across major construction projects</p>
                    <a href="#" class="btn">View Jobs</a>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="category-card">
                    <div class="icon">
                        <i class="fas fa-hammer"></i>
                    </div>
                    <h3>Builders</h3>
                    <p>Explore opportunities with leading building companies</p>
                    <a href="#" class="btn">View Jobs</a>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="category-card">
                    <div class="icon">
                        <i class="fas fa-balance-scale"></i>
                    </div>
                    <h3>Valuers</h3>
                    <p>Join property valuation and assessment teams</p>
                    <a href="#" class="btn">View Jobs</a>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="category-card">
                    <div class="icon">
                        <i class="fas fa-drafting-compass"></i>
                    </div>
                    <h3>Designers & Planners</h3>
                    <p>Creative roles in architectural design and urban planning</p>
                    <a href="#" class="btn">View Jobs</a>
                </div>
            </div>
        </div>
        <div class="row mt-4">
            <div class="col-lg-3 col-md-6">
                <div class="category-card">
                    <div class="icon">
                        <i class="fas fa-gavel"></i>
                    </div>
                    <h3>Tender</h3>
                    <p>Tendering and procurement specialist positions</p>
                    <a href="#" class="btn">View Jobs</a>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="category-card">
                    <div class="icon">
                        <i class="fas fa-home"></i>
                    </div>
                    <h3>Property Dealers</h3>
                    <p>Real estate and property management opportunities</p>
                    <a href="#" class="btn">View Jobs</a>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="category-card">
                    <div class="icon">
                        <i class="fas fa-industry"></i>
                    </div>
                    <h3>Other Companies</h3>
                    <p>Diverse opportunities in related industries</p>
                    <a href="#" class="btn">View Jobs</a>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="category-card">
                    <div class="icon">
                        <i class="fas fa-recycle"></i>
                    </div>
                    <h3>Other</h3>
                    <p>Additional civil engineering opportunities</p>
                    <a href="#" class="btn">View Jobs</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Jobs Section -->
<section class="featured-jobs">
    <div class="container">
        <div class="section-title">
            <h2>Featured Job Openings</h2>
            <p>Latest opportunities from top employers</p>
        </div>
        <div class="row">
            <div class="col-md-6">
                <div class="job-card">
                    <img src="https://via.placeholder.com/60" alt="Company" class="company-logo">
                    <h4>Senior Civil Engineer</h4>
                    <p class="company-name">ABC Construction Pvt Ltd</p>
                    <div class="job-details">
                        <span><i class="fas fa-map-marker-alt"></i> Mumbai, Maharashtra</span>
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
                    <img src="https://via.placeholder.com/60" alt="Company" class="company-logo">
                    <h4>Site Engineer</h4>
                    <p class="company-name">XYZ Builders Ltd</p>
                    <div class="job-details">
                        <span><i class="fas fa-map-marker-alt"></i> Delhi NCR</span>
                        <span><i class="fas fa-briefcase"></i> 2-4 Years</span>
                        <span><i class="fas fa-rupee-sign"></i> 4-6 LPA</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="badge bg-success">Full Time</span>
                        <a href="#" class="btn btn-sm btn-primary">Apply Now</a>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="job-card">
                    <img src="https://via.placeholder.com/60" alt="Company" class="company-logo">
                    <h4>Structural Designer</h4>
                    <p class="company-name">Design Innovations</p>
                    <div class="job-details">
                        <span><i class="fas fa-map-marker-alt"></i> Bangalore, Karnataka</span>
                        <span><i class="fas fa-briefcase"></i> 3-5 Years</span>
                        <span><i class="fas fa-rupee-sign"></i> 6-9 LPA</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="badge bg-success">Full Time</span>
                        <a href="#" class="btn btn-sm btn-primary">Apply Now</a>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="job-card">
                    <img src="https://via.placeholder.com/60" alt="Company" class="company-logo">
                    <h4>Project Manager</h4>
                    <p class="company-name">Mega Projects Ltd</p>
                    <div class="job-details">
                        <span><i class="fas fa-map-marker-alt"></i> Pune, Maharashtra</span>
                        <span><i class="fas fa-briefcase"></i> 8-12 Years</span>
                        <span><i class="fas fa-rupee-sign"></i> 15-20 LPA</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="badge bg-success">Full Time</span>
                        <a href="#" class="btn btn-sm btn-primary">Apply Now</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="text-center mt-4">
            <a href="#" class="btn btn-primary btn-lg">View All Jobs</a>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="stats-section">
    <div class="container">
        <div class="row">
            <div class="col-md-3">
                <div class="stat-item">
                    <h2>5000+</h2>
                    <p>Jobs Posted</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-item">
                    <h2>2500+</h2>
                    <p>Companies</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-item">
                    <h2>10000+</h2>
                    <p>Candidates</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-item">
                    <h2>3000+</h2>
                    <p>Jobs Filled</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="footer">
    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <h5>About WorldMakers.in</h5>
                <p>India's leading job portal for civil engineering professionals. Connecting talent with opportunities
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
            <p>&copy; 2026 WorldMakers.in - All Rights Reserved | Civil Engineering Jobs Portal</p>
        </div>
    </div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>