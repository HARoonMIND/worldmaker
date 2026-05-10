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
            <div class="why-best-header text-center">
                <h4 class="subtitle">One Step Ahead</h4>
                <h2 class="section-heading">Why We Are The Best</h2>
                <p>Let's take the first step together and help you win your case.<br>We are here every step of the way.</p>
            </div>
            <div class="row">
                <div class="col-lg-6">
                    <div class="why-best-content">
                    <div class="col-lg-6">
                        <p class="highlight-text">
                            <strong>We solved so many problems from this platform. We are providing placement Services for students, and Company listing (like – contractors, valuers, builders, property dealers even, interior designer etc.) And also Semi gov. tenders and materials supplier listing(like – tiles, bricks, cement, sanitary, kitchen acces., fancy lights, Gardening..and so on 28 categories add) and machinery(JCB, Crane etc ) etc in single platform which contains whole</strong>
                        </p>
                        <p class="highlight-text">
                            <strong>things is related to civil engg. sector and all types construction, products, materials, equipments and machinery etc.</strong>
                        </p>
                    </div>
                    <div class="col-lg-6">
                        <p class="highlight-text">
                            <strong>No one is providing all the service all over India which we are giving on Single platform.</strong>
                        </p>
                        <p>We are constantly engaged in hard research work with a dedicated spirit and are working on new possibilities by exploring new requirements, so we are a fast growing company contributing to every field. This is our uniqueness that gives us a different and stronger identity.</p>
                    </div>



                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="video-container h-100">
                        <div class="video-wrapper h-100">
                            <iframe class="youtube-video h-100" src="https://www.youtube.com/embed/1LQjRE_VXwM?controls=1&rel=0&playsinline=0&modestbranding=0&autoplay=0" frameborder="0" allowfullscreen allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" title="WorldMakers.in"></iframe>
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
                            <a href="{{ isset($category->link_url) ? $category->link_url : '#' }}" class="btn">View Jobs</a>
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
                <h2>{{ isset($featuredJobsContent['title']) ? $featuredJobsContent['title'] : 'Featured Job Openings' }}</h2>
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
                                    <p>{{ \Illuminate\Support\Str::limit(strip_tags($job->description ?? ''), 100) }}</p>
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
        .job-card { background: white; border-radius: 10px; padding: 25px; margin-bottom: 30px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); transition: all 0.3s; }
        .job-card:hover { transform: translateY(-5px); box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .job-card .company-logo { width: 70px; height: 70px; border-radius: 50%; object-fit: cover; margin-bottom: 15px; }
        .job-card h4 { font-size: 18px; font-weight: 600; margin-bottom: 5px; color: #2c3e50; }
        .job-card .company-name { color: #368ba2; font-weight: 500; margin-bottom: 15px; }
        .job-card .job-details { margin-bottom: 15px; }
        .job-card .job-details span { display: inline-block; margin-right: 15px; color: #7f8c8d; font-size: 14px; }
        .job-card .job-details span i { color: #00b19e; margin-right: 5px; }
        .stats-section { background: linear-gradient(135deg, #368ba2 0%, #00b19e 100%); padding: 80px 0; color: white; }
        .stat-item { text-align: center; }
        .stat-item h2 { font-size: 48px; font-weight: 700; margin-bottom: 10px; }
        .stat-item p { font-size: 18px; opacity: 0.9; }
        .why-best-section { padding: 80px 0; background: #f8f9fa; }
        .why-best-header { margin-bottom: 40px; }
        .why-best-header .subtitle { color: #00b19e; font-size: 18px; font-weight: 600; margin-bottom: 10px; text-transform: uppercase; letter-spacing: 1px; }
        .why-best-header .section-heading { color: #2c3e50; font-size: 36px; font-weight: 700; margin-bottom: 20px; }
        .why-best-header p { color: #555; font-size: 16px; line-height: 1.8; }
        .why-best-content { padding: 0 15px; }
        .why-best-content p { color: #555; font-size: 14px; line-height: 1.6; margin-bottom: 12px; }
        .why-best-content .highlight-text { background: #e8f4f8; padding: 12px; border-left: 4px solid #00b19e; border-radius: 5px; margin-bottom: 12px; }
        .why-best-content .highlight-text strong { color: #2c3e50; font-size: 14px; }
        .video-container { position: relative; min-height: 400px; }
        .video-wrapper { position: relative; width: 100%; height: 100%; overflow: hidden; border-radius: 10px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .video-wrapper .youtube-video { position: absolute; top: 0; left: 0; width: 100%; height: 100%; border: none; object-fit: cover; }
        iframe {
            width: 100%;
            height:100%;
        }
        @media (max-width: 768px) {
            .hero-section h1 { font-size: 32px; }
            .hero-section p { font-size: 16px; }
            .section-title h2 { font-size: 28px; }
            .stat-item h2 { font-size: 36px; }
            .why-best-header .section-heading { font-size: 28px; }
            .why-best-header .subtitle { font-size: 16px; }
            .why-best-content { padding: 0; margin-bottom: 20px; }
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
