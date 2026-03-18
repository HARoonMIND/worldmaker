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
            background: linear-gradient(135deg, #368ba2 0%, #4da1b8 50%, #63b7ce 100%);
            min-height: 100vh;
        }

        /* Header Styles */
        .top-header {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            padding: 10px 0;
            font-size: 14px;
            backdrop-filter: blur(10px);
        }

        .navbar {
            background: rgba(255, 255, 255, 0.95);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            padding: 15px 0;
            backdrop-filter: blur(10px);
        }

        .navbar-brand {
            font-size: 24px;
            font-weight: 700;
            color: #368ba2 !important;
        }

        .navbar-brand span {
            color: #4da1b8;
        }

        .nav-link {
            color: #2c3e50 !important;
            font-weight: 500;
            margin: 0 10px;
            transition: color 0.3s;
        }

        .nav-link:hover {
            color: #368ba2 !important;
        }

        /* Hero Section */
        .hero-section {
            background: rgba(255, 255, 255, 0.95);
            color: #2c3e50;
            padding: 60px 0;
            text-align: center;
            border-radius: 20px;
            margin: 40px 20px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        }

        .hero-section h1 {
            font-size: 48px;
            font-weight: 700;
            margin-bottom: 20px;
            color: #2c3e50;
        }

        .hero-section p {
            font-size: 20px;
            margin-bottom: 30px;
            color: #7f8c8d;
        }

        .hero-section .btn {
            padding: 12px 40px;
            font-size: 18px;
            border-radius: 50px;
            margin: 0 10px;
            transition: all 0.3s ease;
        }

        .btn-primary-custom {
            background: linear-gradient(135deg, #368ba2 0%, #4da1b8 100%);
            border: none;
            color: white;
        }

        .btn-primary-custom:hover {
            background: linear-gradient(135deg, #4da1b8 0%, #368ba2 100%);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(54, 139, 162, 0.3);
        }

        .btn-outline-custom {
            background: transparent;
            border: 2px solid #368ba2;
            color: #368ba2;
        }

        .btn-outline-custom:hover {
            background: #368ba2;
            color: white;
            transform: translateY(-2px);
        }

        /* Category Cards */
        .category-section {
            padding: 60px 20px;
        }

        .section-title {
            text-align: center;
            margin-bottom: 50px;
        }

        .section-title h2 {
            font-size: 36px;
            font-weight: 700;
            color: white;
            margin-bottom: 10px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
        }

        .section-title p {
            color: rgba(255, 255, 255, 0.9);
            font-size: 18px;
        }

        .category-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .category-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            padding: 40px 30px;
            text-align: center;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s, box-shadow 0.3s;
            backdrop-filter: blur(10px);
        }

        .category-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.15);
        }

        .category-card .icon {
            font-size: 60px;
            margin-bottom: 20px;
            color: #368ba2;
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
            background: linear-gradient(135deg, #368ba2 0%, #4da1b8 100%);
            border: none;
            color: white;
            padding: 12px 30px;
            border-radius: 25px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .category-card .btn:hover {
            background: linear-gradient(135deg, #4da1b8 0%, #368ba2 100%);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(54, 139, 162, 0.3);
        }

        /* Stats Section */
        .stats-section {
            padding: 60px 20px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 30px;
            max-width: 800px;
            margin: 0 auto;
        }

        .stat-card {
            text-align: center;
            color: white;
        }

        .stat-number {
            font-size: 48px;
            font-weight: 700;
            margin-bottom: 10px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
        }

        .stat-label {
            font-size: 18px;
            opacity: 0.9;
        }

        /* Footer */
        .footer {
            background: rgba(0, 0, 0, 0.2);
            color: white;
            padding: 30px 0;
            text-align: center;
            margin-top: 60px;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .hero-section h1 {
                font-size: 32px;
            }

            .hero-section p {
                font-size: 16px;
            }

            .category-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .section-title h2 {
                font-size: 28px;
            }

            .navbar-brand {
                font-size: 20px;
            }
        }

        @media (max-width: 480px) {
            .hero-section {
                margin: 20px 10px;
                padding: 40px 20px;
            }

            .hero-section h1 {
                font-size: 24px;
            }

            .category-card {
                padding: 30px 20px;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
<!-- Top Header -->
<div class="top-header">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <i class="fas fa-envelope"></i> info@worldmakers.in |
                <i class="fas fa-phone"></i> +91-XXXXXXXXXX
            </div>
            <div class="col-md-6 text-end">
                <a href="/login" class="text-white text-decoration-none">Login</a> |
                <a href="/register" class="text-white text-decoration-none">Register</a>
            </div>
        </div>
    </div>
</div>

<!-- Navigation -->
<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="/">
            World<span>Makers</span>.in
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="/">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/companies">Companies</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/suppliers">Suppliers</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/jobs">Jobs</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/about">About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/contact">Contact</a>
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
        <div class="hero-buttons">
            <a href="/register" class="btn btn-primary-custom">Get Started</a>
            <a href="/companies" class="btn btn-outline-custom">Browse Companies</a>
        </div>
    </div>
</section>

<!-- Category Section -->
<section class="category-section">
    <div class="section-title">
        <h2>Explore Categories</h2>
        <p>Find opportunities in various civil engineering domains</p>
    </div>
    <div class="category-grid">
        <div class="category-card">
            <div class="icon">
                <i class="fas fa-hard-hat"></i>
            </div>
            <h3>Civil Engineering</h3>
            <p>B.Tech, B.Arch, Polytechnic, ITI opportunities</p>
            <a href="/jobs/civil" class="btn">Explore Jobs</a>
        </div>
        <div class="category-card">
            <div class="icon">
                <i class="fas fa-building"></i>
            </div>
            <h3>Construction</h3>
            <p>Building, infrastructure, and development projects</p>
            <a href="/jobs/construction" class="btn">Explore Jobs</a>
        </div>
        <div class="category-card">
            <div class="icon">
                <i class="fas fa-drafting-compass"></i>
            </div>
            <h3>Architecture</h3>
            <p>Design, planning, and architectural services</p>
            <a href="/jobs/architecture" class="btn">Explore Jobs</a>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="stats-section">
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-number">5000+</div>
            <div class="stat-label">Active Jobs</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">1000+</div>
            <div class="stat-label">Companies</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">500+</div>
            <div class="stat-label">Suppliers</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">10000+</div>
            <div class="stat-label">Candidates</div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="footer">
    <div class="container">
        <p>&copy; 2024 WorldMakers.in. All rights reserved.</p>
    </div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
