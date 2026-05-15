@extends('layouts.app')

@section('title', 'Home - WorldMakers.in - Job Civil Engg.(B.Tech, B.Arch, Polytech, ITI etc)')

@section('content')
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

    <!-- Banner Slider -->
    @if(isset($activeBanners) && $activeBanners->count() > 0)
    <section class="banner-slider-section">
        <div id="bannerCarousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-indicators">
                @foreach($activeBanners as $index => $banner)
                    <button type="button" data-bs-target="#bannerCarousel" data-bs-slide-to="{{ $index }}"
                        class="{{ $index === 0 ? 'active' : '' }}" {{ $index === 0 ? 'aria-current="true"' : '' }}></button>
                @endforeach
            </div>
            <div class="carousel-inner">
                @foreach($activeBanners as $index => $banner)
                    <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                        @if($banner->link_url)
                            <a href="{{ $banner->link_url }}" target="{{ $banner->link_target }}">
                        @endif
                        <img src="{{ asset($banner->image_path) }}" alt="{{ $banner->title }}" class="d-block w-100">
                        @if($banner->link_url)
                            </a>
                        @endif
                        @if($banner->title || $banner->caption)
                        <div class="carousel-caption">
                            @if($banner->title)
                                <h3>{{ $banner->title }}</h3>
                            @endif
                            @if($banner->caption)
                                <p>{{ $banner->caption }}</p>
                            @endif
                        </div>
                        @endif
                    </div>
                @endforeach
            </div>
            @if($activeBanners->count() > 1)
            <button class="carousel-control-prev" type="button" data-bs-target="#bannerCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#bannerCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
            @endif
        </div>
    </section>
    @endif

    <!-- Why We Are The Best Section -->
    <section class="why-best-section">
        <div class="container">
            <div class="row align-items-start">
                <div class="col-lg-6">
                    <div class="why-best-header">
                        <h4 class="subtitle">One Step Ahead</h4>
                        <h2 class="section-heading">Why We Are The Best</h2>
                        <p>Let's take the first step together and help you win your case.<br>We are here every step of the way.</p>
                    </div>
                    <div class="why-best-content">
                        <div class="why-best-text-grid">
                            <div class="why-best-text-col">
                                <p class="highlight-text">
                                    <strong>We solved so many problems from this platform. We are providing placement Services for students, and Company listing (like – contractors, valuers, builders, property dealers even, interior designer etc.) And also Semi gov. tenders and materials supplier listing(like – tiles, bricks, cement, sanitary, kitchen acces., fancy lights, Gardening..and so on 28 categories add) and machinery(JCB, Crane etc ) etc in single platform which contains whole</strong>
                                </p>
                            </div>
                            <div class="why-best-text-col">
                                <p class="highlight-text">
                                    <strong>things is related to civil engg. sector and all types construction, products, materials, equipments and machinery etc.</strong>
                                </p>
                                <p class="highlight-text">
                                    <strong>No one is providing all the service all over India which we are giving on Single platform.</strong>
                                </p>
                                <p>We are constantly engaged in hard research work with a dedicated spirit and are working on new possibilities by exploring new requirements, so we are a fast growing company contributing to every field. This is our uniqueness that gives us a different and stronger identity.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="video-container">
                        <div class="video-wrapper">
                            <iframe class="youtube-video" src="https://www.youtube.com/embed/1LQjRE_VXwM?controls=1&rel=0&playsinline=0&modestbranding=0&autoplay=0" frameborder="0" allowfullscreen allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" title="WorldMakers.in"></iframe>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <h1>{{ isset($heroContent['main_title']) ? $heroContent['main_title'] : 'We Will Choose Best For You' }}</h1>
            <p>{{ isset($heroContent['subtitle']) ? $heroContent['subtitle'] : 'Placement Services | Company Listings | Material Suppliers' }}</p>

            <div class="search-box mt-4">
                <form method="GET" action="{{ route('jobs.browse') }}" class="row g-3 justify-content-center">
                    <div class="col-md-4">
                        <input type="text" name="search" class="form-control form-control-lg"
                               placeholder="{{ isset($heroContent['search_placeholder_job']) ? $heroContent['search_placeholder_job'] : 'Job Title or Keywords' }}">
                    </div>
                    <div class="col-md-3">
                        <input type="text" name="location" class="form-control form-control-lg"
                               placeholder="{{ isset($heroContent['search_placeholder_location']) ? $heroContent['search_placeholder_location'] : 'Location' }}">
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-danger btn-lg w-100">{{ isset($heroContent['search_button']) ? $heroContent['search_button'] : 'Search Jobs' }}</button>
                    </div>
                </form>
            </div>

            <div class="mt-4">
                <a href="{{ route('jobs.browse') }}" class="btn btn-light btn-lg me-2">
                    <i class="fas fa-briefcase me-2"></i>Browse All Jobs
                </a>
                <a href="{{ url('/suppliers') }}" class="btn btn-outline-light btn-lg">
                    <i class="fas fa-truck me-2"></i>For Employers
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
                            <a href="{{ route('jobs.browse', ['search' => '', 'location' => '', 'category' => [$category->id]]) }}" class="btn">View Jobs</a>
                        </div>
                    </div>
                @empty
                    <div class="col-lg-3 col-md-6">
                        <div class="category-card">
                            <div class="icon"><i class="fas fa-hard-hat"></i></div>
                            <h3>Civil Engineering</h3>
                            <p>B.Tech, B.Arch, Polytechnic, ITI opportunities in top construction companies</p>
                            <a href="{{ url('/#') }}" class="btn">View Jobs</a>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="category-card">
                            <div class="icon"><i class="fas fa-building"></i></div>
                            <h3>Construction</h3>
                            <p>Building, infrastructure, and development projects across India</p>
                            <a href="{{ url('/#') }}" class="btn">View Jobs</a>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="category-card">
                            <div class="icon"><i class="fas fa-drafting-compass"></i></div>
                            <h3>Architecture</h3>
                            <p>Design, planning, and architectural services positions</p>
                            <a href="{{ url('/#') }}" class="btn">View Jobs</a>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="category-card">
                            <div class="icon"><i class="fas fa-tools"></i></div>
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
                <h2>Job Openings</h2>
                <p>{{ isset($featuredJobsContent['subtitle']) ? $featuredJobsContent['subtitle'] : 'Latest opportunities from top employers' }}</p>
            </div>
            <div class="row">
                @forelse($featuredJobs ?? [] as $job)
                    <div class="col-md-6">
                        <div class="job-card">
                            <div class="job-header">
                                <img src="{{ $job->company_logo ? asset('storage/' . $job->company_logo) : 'https://placehold.co/70x70/368ba2/ffffff?text=' . urlencode(substr($job->company_name, 0, 2)) }}" 
                                     alt="{{ $job->company_name }}" class="company-logo">
                                <div class="job-info">
                                    <h4>{{ $job->company_name }}</h4>
                                    <p class="job-location"><i class="fas fa-map-marker-alt"></i> {{ $job->location ?? 'Not specified' }}</p>
                                </div>
                            </div>
                            
                            <div class="job-content">
                                <h5 class="job-title">{{ $job->title }}</h5>
                                <p class="job-category">{{ $job->category ?? 'General' }}</p>
                                
                                <div class="job-meta">
                                    <div class="job-amount">
                                        @if(isset($job->salary_max) && $job->salary_max)
                                            <span class="amount"><i class="fas fa-rupee-sign"></i> {{ number_format($job->salary_max, 2) }}</span>
                                        @elseif(isset($job->salary) && !empty($job->salary))
                                            <span class="amount"><i class="fas fa-rupee-sign"></i> {{ number_format($job->salary, 2) }}</span>
                                        @elseif(isset($job->salary_min) && $job->salary_min)
                                            <span class="amount"><i class="fas fa-rupee-sign"></i> {{ number_format($job->salary_min, 2) }}</span>
                                        @elseif(isset($job->formatted_salary) && !empty($job->formatted_salary))
                                            <span class="amount"><i class="fas fa-rupee-sign"></i> {{ $job->formatted_salary }}</span>
                                        @else
                                            <span class="amount"><i class="fas fa-rupee-sign"></i> Not specified</span>
                                        @endif
                                    </div>
                                    <span class="job-type-badge">{{ ucwords(str_replace('-', ' ', $job->job_type)) ?? 'Full Time' }}</span>
                                </div>
                                
                                <div class="job-description">
                                    @php
                                        $shortDescription = html_entity_decode(strip_tags($job->description ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8');
                                        $shortDescription = preg_replace('/https?:\/\/\S+|www\.\S+/i', '', $shortDescription);
                                        $shortDescription = preg_replace('/\?{2,}/', '', $shortDescription);
                                        $shortDescription = preg_replace('/[^\p{L}\p{N}\p{P}\p{Z}\x{1F300}-\x{1FAFF}]/u', '', $shortDescription);
                                        $shortDescription = preg_replace('/\s+/', ' ', trim($shortDescription));
                                    @endphp
                                    <p>{{ \Illuminate\Support\Str::limit($shortDescription, 100) }}</p>
                                </div>
                                
                                <div class="job-footer">
                                    <span class="posted-date"><i class="fas fa-calendar"></i> Posted On: {{ $job->created_at->format('d-M-Y') }}</span>
                                    @if(Auth::check() || Auth::guard('student')->check())
                                        <a href="{{ route('home.jobs.show', $job) }}" class="btn btn-apply">
                                            Apply
                                        </a>
                                    @else
                                        <button class="btn btn-apply apply-btn-trigger" data-job-id="{{ $job->id }}">
                                            Apply
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-md-6">
                        <div class="job-card">
                            <img src="https://placehold.co/70x70/368ba2/ffffff?text=ABC" alt="Company" class="company-logo">
                            <h4>Senior Civil Engineer</h4>
                            <p class="company-name">Aryan Infraheight Developers Pvt Ltd</p>
                            <div class="job-details">
                                <span><i class="fas fa-map-marker-alt"></i> Noida, Uttar Pradesh</span>
                                <span><i class="fas fa-rupee-sign"></i> 8-12 LPA</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="badge bg-success">Full Time</span>
                                <a href="#" class="btn btn-sm btn-primary">View Details</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="job-card">
                            <img src="https://placehold.co/70x70/00b19e/ffffff?text=XYZ" alt="Company" class="company-logo">
                            <h4>Site Supervisor (Civil)</h4>
                            <p class="company-name">Supertech Limited</p>
                            <div class="job-details">
                                <span><i class="fas fa-map-marker-alt"></i> Gurugram, Haryana</span>
                                <span><i class="fas fa-rupee-sign"></i> ₹25,000/month</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="badge bg-success">Full Time</span>
                                <a href="#" class="btn btn-sm btn-primary">View Details</a>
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
                                <span><i class="fas fa-rupee-sign"></i> ₹30,000/month</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="badge bg-success">Full Time</span>
                                <a href="#" class="btn btn-sm btn-primary">View Details</a>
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
                                <span><i class="fas fa-rupee-sign"></i> ₹25,000/month</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="badge bg-success">Full Time</span>
                                <a href="#" class="btn btn-sm btn-primary">View Details</a>
                            </div>
                        </div>
                    </div>
                @endforelse
            </div>
            <div class="text-center mt-4">
                <a href="{{ route('jobs.browse') }}" class="btn btn-primary btn-lg">
                    <i class="fas fa-search me-2"></i>View All Jobs
                </a>
            </div>
        </div>
    </section>

    <!-- Explore Section -->
    <section class="explore-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-5">
                    <div class="explore-content">
                        <p>360 Legal Solutions</p>
                        <h2>Explore What We<br>Are Doing Better</h2>
                        <a href="{{ url('/register/student') }}" class="explore-btn">Register With Us <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="explore-card-grid">
                        <div class="explore-card">
                            <h3>Students</h3>
                            <p>Apply - 10+2, B.tech, B.Arch, D.Arch, Polytechnic , ITI , Other Graduates</p>
                        </div>
                        <div class="explore-card">
                            <h3>Companies</h3>
                            <p>Apply - Contractors, Builders, Valuer, Designer&planner, tender, property dealer , other companies</p>
                        </div>
                        <div class="explore-card">
                            <h3>Suppliers</h3>
                            <p>Apply- Tiles/Marble, Machinery, Cement, Electric Fitting, Sanitary, Shuttering, Kitchen Accs., Furnitures, Carpets/Foam, Glass Accs, Iron/Steel, Door/Windows, Security Accessories & other Building Materials etc.</p>
                        </div>
                        <div class="explore-card">
                            <h3>Our Verification</h3>
                            <p>We are verifying every company, students and suppliers with our best processes.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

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

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="container">
            <div class="stats-card">
                <div class="row g-0">
                    <div class="col-md-4">
                        <div class="stat-item">
                            <h2>196+</h2>
                            <p>Students Placement</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stat-item">
                            <h2>396+</h2>
                            <p>Companies</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stat-item">
                            <h2>1,146+</h2>
                            <p>Suppliers</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="contact-cta">
                <h2>We Will Assist You In Any Issue And<br>Conflict</h2>
                <p>If you have any questions or quarries feel free to contact us by telephone or email.</p>
                <a href="{{ url('/contact') }}" class="contact-cta-btn">Contact Us <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>
    </section>
@endsection

@push('styles')
    <style>
        .banner-slider-section {
            margin-bottom: 0;
            width: 100%;
        }
        .banner-slider-section .carousel {
            height: 400px;
            min-height: 400px;
            max-height: 400px;
            background: linear-gradient(135deg, #368ba2 0%, #00b19e 100%);
            width: 100%;
            overflow: hidden;
        }
        .banner-slider-section .carousel-inner {
            height: 100%;
            width: 100%;
        }
        .banner-slider-section .carousel-item {
            height: 400px;
            min-height: 400px;
            background: linear-gradient(135deg, #368ba2 0%, #00b19e 100%);
            width: 100%;
        }
        .banner-slider-section .carousel-item img {
            height: 100%;
            min-height: 400px;
            object-fit: cover;
            object-position: center;
            width: 100%;
            display: block;
        }
        .banner-slider-section .carousel-item img[src=""],
        .banner-slider-section .carousel-item img:not([src]) {
            display: none;
        }
        .banner-slider-section .carousel-caption {
            background: rgba(0, 0, 0, 0.5);
            padding: 20px;
            border-radius: 10px;
        }
        .banner-slider-section .carousel-caption h3 {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 10px;
        }
        .banner-slider-section .carousel-caption p {
            font-size: 16px;
            margin-bottom: 0;
        }
        .hero-section {
            background: linear-gradient(135deg, #368ba2 0%, #00b19e 100%);
            color: white;
            padding: 100px 0;
            text-align: center;
        }
        .hero-section h1 { font-size: 48px; font-weight: 700; margin-bottom: 20px; }
        .hero-section p { font-size: 20px; margin-bottom: 30px; opacity: 0.9; }
        .search-box { background: rgba(255,255,255,0.15); padding: 30px; border-radius: 10px; backdrop-filter: blur(10px); }
        .search-box .form-control { border: none; padding: 15px 20px; }
        .search-box .btn-danger { background: #e74c3c; border: none; padding: 15px 30px; }
        .category-section { padding: 80px 0; background: #f8f9fa; }
        .section-title { text-align: center; margin-bottom: 50px; }
        .section-title h2 { font-size: 36px; font-weight: 700; color: #2c3e50; margin-bottom: 15px; }
        .section-title p { color: #7f8c8d; font-size: 18px; }
        .category-card { background: white; padding: 40px 30px; border-radius: 10px; text-align: center; transition: all 0.3s; box-shadow: 0 5px 20px rgba(0,0,0,0.05); margin-bottom: 30px; }
        .category-card:hover { transform: translateY(-10px); box-shadow: 0 15px 30px rgba(0,0,0,0.1); }
        .category-card .icon { width: 80px; height: 80px; background: linear-gradient(135deg, #368ba2 0%, #00b19e 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; }
        .category-card .icon i { font-size: 32px; color: white; }
        .category-card h3 { font-size: 20px; font-weight: 600; margin-bottom: 15px; color: #2c3e50; }
        .category-card p { color: #7f8c8d; font-size: 14px; margin-bottom: 20px; }
        .category-card .btn { background: transparent; border: 2px solid #368ba2; color: #368ba2; padding: 8px 25px; border-radius: 25px; font-weight: 500; transition: all 0.3s; }
        .category-card .btn:hover { background: #368ba2; color: white; }
        .featured-jobs { padding: 80px 0; }
        .job-card { background: white; border-radius: 6px; padding: 38px 36px 0; margin-bottom: 30px; box-shadow: 0 8px 24px rgba(0,0,0,0.10); transition: all 0.3s; overflow: hidden; border: 0; }
        .job-card:hover { transform: translateY(-5px); box-shadow: 0 14px 32px rgba(0,0,0,0.13); }
        .job-header { display: flex; align-items: center; gap: 24px; margin-bottom: 36px; }
        .job-card .company-logo { width: 70px; height: 70px; border-radius: 50%; object-fit: cover; margin-bottom: 0; border: 2px solid #55b0bd; }
        .job-card h4 { font-size: 26px; font-weight: 500; margin-bottom: 10px; color: #00345c; }
        .job-location { color: #9b7b78; font-size: 15px; margin: 0; }
        .job-location i { display: none; }
        .job-content { margin: 0 -36px; }
        .job-content > .job-title,
        .job-content > .job-category,
        .job-content > .job-meta,
        .job-content > .job-description { margin-left: 36px; margin-right: 36px; }
        .job-title { color: #2b8ea7; font-size: 24px; font-weight: 500; margin-bottom: 14px; }
        .job-category { display: none; }
        .job-meta { display: block; margin-bottom: 26px; }
        .job-amount { color: #5c6b76; font-size: 15px; margin-bottom: 28px; }
        .job-amount i { font-size: 12px; }
        .job-type-badge { display: inline-block; background: #eef2f6; color: #2b8ea7; font-size: 16px; padding: 10px 18px; border-radius: 5px; }
        .job-description { display: block; color: #1f2933; font-size: 15px; line-height: 1.5; margin-bottom: 30px; }
        .job-description p { margin-bottom: 0; }
        .job-footer { background: #fafafa; border-top: 1px solid #f0f0f0; padding: 26px 28px; display: flex; align-items: center; justify-content: space-between; }
        .posted-date { color: #9aa5ad; font-size: 16px; }
        .posted-date i { display: none; }
        .btn-apply { background: #368ba2; color: #fff; border: 0; border-radius: 0; padding: 10px 28px; font-size: 18px; }
        .btn-apply:hover { background: #0f5365; color: #fff; }
        .explore-section { background: #368fa3; padding: 70px 0; color: #fff; }
        .explore-content { padding-left: 45px; }
        .explore-content p { font-size: 15px; margin-bottom: 18px; }
        .explore-content h2 { font-family: Georgia, 'Times New Roman', serif; font-size: 42px; font-weight: 400; line-height: 1.25; margin-bottom: 55px; }
        .explore-btn { display: inline-block; background: #0f5365; color: #fff; padding: 12px 28px; text-decoration: none; font-size: 14px; transition: all 0.3s ease; }
        .explore-btn:hover { background: #083d4c; color: #fff; text-decoration: none; }
        .explore-btn i { margin-left: 8px; font-size: 12px; }
        .explore-card-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; max-width: 440px; margin-left: auto; margin-right: 50px; }
        .explore-card { background: #fff; color: #6f7b83; min-height: 170px; padding: 35px 28px; text-align: center; box-shadow: 0 5px 18px rgba(0,0,0,0.12); display: flex; flex-direction: column; align-items: center; justify-content: center; }
        .explore-card h3 { color: #06475a; font-size: 18px; font-weight: 700; margin-bottom: 14px; }
        .explore-card p { font-size: 13px; line-height: 1.3; margin: 0; }
        .stats-section { background: linear-gradient(135deg, #368ba2 0%, #3498a8 100%); padding: 0 0 65px; color: white; }
        .stats-card { background: #fff; color: #2c3e50; max-width: 1000px; margin: 0 auto; transform: translateY(-85px); box-shadow: 0 18px 45px rgba(0,0,0,0.12); border-bottom: 4px solid #d0a33a; }
        .stat-item { text-align: center; padding: 42px 20px 34px; border-right: 1px solid #e5e5e5; }
        .stats-card .col-md-4:last-child .stat-item { border-right: 0; }
        .stat-item h2 { color: #368ba2; font-size: 42px; font-weight: 700; margin-bottom: 6px; line-height: 1; }
        .stat-item p { color: #6f6f6f; font-family: Georgia, 'Times New Roman', serif; font-size: 15px; margin-bottom: 0; opacity: 1; }
        .contact-cta { text-align: center; margin-top: -45px; }
        .contact-cta h2 { color: #fff; font-family: Georgia, 'Times New Roman', serif; font-size: 48px; font-weight: 400; line-height: 1.25; margin-bottom: 24px; }
        .contact-cta p { color: #fff; font-size: 12px; margin-bottom: 48px; }
        .contact-cta-btn { display: inline-block; background: #0f5365; color: #fff; padding: 13px 28px; text-decoration: none; font-size: 14px; transition: all 0.3s ease; }
        .contact-cta-btn:hover { background: #083d4c; color: #fff; text-decoration: none; }
        .contact-cta-btn i { margin-left: 8px; font-size: 12px; }
        .why-best-section { padding: 55px 0; background: #fff; }
        .why-best-header { margin-bottom: 18px; }
        .why-best-header .subtitle { color: #2c3e50; font-size: 14px; font-weight: 400; margin-bottom: 12px; text-transform: none; letter-spacing: 0; }
        .why-best-header .section-heading { color: #368ba2; font-family: Georgia, 'Times New Roman', serif; font-size: 44px; font-weight: 400; line-height: 1.1; margin-bottom: 18px; padding-left: 18px; border-left: 4px solid #368ba2; }
        .why-best-header p { color: #9aa5ad; font-size: 14px; line-height: 1.6; margin-bottom: 0; }
        .why-best-content { padding: 0; }
        .why-best-text-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 28px; }
        .why-best-content p { color: #8a96a0; font-size: 13px; line-height: 1.35; margin-bottom: 12px; }
        .why-best-content .highlight-text { background: transparent; padding: 0; border-left: 0; border-radius: 0; margin-bottom: 12px; }
        .why-best-content .highlight-text strong { color: #59656f; font-size: 13px; line-height: 1.35; }
        .video-container { position: relative; min-height: 345px; }
        .video-wrapper { position: relative; width: 100%; height: 345px; overflow: hidden; border-radius: 0; box-shadow: none; }
        .video-wrapper .youtube-video { position: absolute; top: 0; left: 0; width: 100%; height: 100%; border: none; object-fit: cover; }
        @media (max-width: 768px) {
            .hero-section h1 { font-size: 32px; }
            .hero-section p { font-size: 16px; }
            .section-title h2 { font-size: 28px; }
            .job-card { padding: 26px 24px 0; }
            .job-header { gap: 16px; margin-bottom: 28px; }
            .job-card h4 { font-size: 22px; }
            .job-title { font-size: 21px; }
            .job-content { margin: 0 -24px; }
            .job-content > .job-title,
            .job-content > .job-category,
            .job-content > .job-meta,
            .job-content > .job-description { margin-left: 24px; margin-right: 24px; }
            .job-footer { padding: 22px 24px; }
            .posted-date { font-size: 14px; }
            .btn-apply { font-size: 16px; padding: 8px 22px; }
            .explore-section { padding: 45px 0; }
            .explore-content { padding-left: 0; margin-bottom: 30px; text-align: center; }
            .explore-content h2 { font-size: 32px; margin-bottom: 28px; }
            .explore-card-grid { grid-template-columns: 1fr; max-width: 100%; margin: 0; }
            .stats-section { padding-bottom: 45px; }
            .stats-card { transform: translateY(-40px); }
            .stat-item { padding: 28px 15px; border-right: 0; border-bottom: 1px solid #e5e5e5; }
            .stats-card .col-md-4:last-child .stat-item { border-bottom: 0; }
            .stat-item h2 { font-size: 36px; }
            .contact-cta { margin-top: -10px; }
            .contact-cta h2 { font-size: 32px; }
            .contact-cta p { margin-bottom: 28px; }
            .why-best-header .section-heading { font-size: 28px; }
            .why-best-header .subtitle { font-size: 16px; }
            .why-best-content { padding: 0; margin-bottom: 20px; }
            .why-best-text-grid { grid-template-columns: 1fr; gap: 0; }
            .video-container { min-height: 260px; }
            .video-wrapper { height: 260px; }
        }
    </style>
@endpush

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Hide loader function
            function hideLoader() {
                setTimeout(function() {
                    const loader = document.getElementById('pageLoader');
                    const body = document.body;

                    if (loader) {
                        loader.classList.add('hidden');
                    }
                    body.classList.remove('loading');

                    setTimeout(function() {
                        if (loader) {
                            loader.style.display = 'none';
                        }
                    }, 500);
                }, 1500);
            }

            // Hide loader when page is fully loaded
            if (document.readyState === 'complete') {
                hideLoader();
            } else {
                window.addEventListener('load', hideLoader);
            }

            // Handle Apply buttons for non-logged-in users
            function handleApplyButtons() {
                const applyButtons = document.querySelectorAll('.apply-btn-trigger');

                applyButtons.forEach(button => {
                    if (!button.dataset.loggedIn) {
                        button.addEventListener('click', function(e) {
                            e.preventDefault();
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
                        sessionStorage.setItem('selectedPlan', plan);
                        sessionStorage.setItem('selectedPrice', price);
                        window.location.href = '/register/student';
                    });
                });
            }

            handleApplyButtons();
            handleSubscribeButtons();
        });
    </script>
@endpush
