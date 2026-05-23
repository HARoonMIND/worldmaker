<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>@yield('title', 'Home') - WorldMakers.in - Job Civil Engg.(B.Tech, B.Arch, Polytech, ITI etc)</title>

@include('partials.favicon')

<!-- CSRF Token -->
<meta name="csrf-token" content="{{ csrf_token() }}">

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- AdminLTE CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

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
        font-size: 20px;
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
        .top-header {
            display: none !important;
        }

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

@stack('styles')
