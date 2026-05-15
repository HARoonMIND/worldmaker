@extends('layouts.app')

@section('title', 'Companies')

@push('styles')
<style>
    /* Companies Page Styles */
    .hero-section {
        background: linear-gradient(135deg, #368ba2 0%, #00b19e 100%);
        color: white;
        padding: 80px 0 60px;
        position: relative;
        overflow: hidden;
    }
    
    .hero-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="%23ffffff" fill-opacity="0.1" d="M0,96L48,112C96,128,192,160,288,160C384,160,480,128,576,122.7C672,117,768,139,864,138.7C960,139,1056,117,1152,106.7C1248,96,1344,96,1392,96L1440,96L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>') no-repeat bottom;
        background-size: cover;
    }
    
    .hero-content {
        position: relative;
        z-index: 1;
    }
    
    .companies-section {
        padding: 80px 0;
        background: #f8f9fa;
    }

    .profile-item {
        padding: 15px;
        margin-bottom: 15px;
        background: #f9f9f9;
        border-radius: 5px;
    }

    .profile-item strong {
        display: block;
        color: #666;
        font-size: 13px;
        margin-bottom: 5px;
    }

    .profile-item p {
        margin: 0;
        color: #333;
        font-size: 15px;
        font-weight: 500;
    }

    .section-title {
        color: #3c8dbc;
        font-weight: 600;
        margin: 20px 0;
    }

    .dashboard-card {
            display: block;
            padding: 30px 15px;
            margin-bottom: 20px;
            background: white;
            border: 2px solid #e8e8e8;
            border-radius: 12px;
            text-decoration: none;
            color: #333;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            min-height: 180px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .dashboard-card:hover {
            transform: translateY(-5px);
            border-color: #00b19e;
            box-shadow: 0 4px 16px rgba(0, 177, 158, 0.2);
            text-decoration: none;
        }

        .dashboard-card:hover .icon-box {
            background: linear-gradient(135deg, #368ba2 0%, #00b19e 100%);
        }

        .dashboard-card:hover .icon-box i {
            color: white;
        }

        .icon-box {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 15px;
            background: rgba(54, 139, 162, 0.1);
            transition: all 0.3s ease;
        }

        .icon-box i {
            color: #368ba2;
            transition: color 0.3s ease;
            font-size: 2rem;
        }

        .dashboard-card p {
            font-size: 13px;
            font-weight: 600;
            margin: 0;
            line-height: 1.5;
            color: #333;
            text-align: center;
        }

    /* Box Styles */
    .box {
        background: white;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        margin-bottom: 30px;
        overflow: hidden;
    }

    .box-header {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        padding: 20px 25px;
        border-bottom: 1px solid #dee2e6;
    }

    .box-body {
        padding: 25px;
    }
    
    @media (max-width: 768px) {
        .hero-section {
            padding: 60px 0 40px;
        }
        
        .section-title {
            font-size: 2rem;
        }
        
        .company-card {
            margin-bottom: 30px;
        }
    }
</style>
@endpush

@section('content')
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="hero-content">
                <div class="row justify-content-center">
                    <div class="col-lg-8 text-center">
                        <h1 class="display-4 fw-bold mb-4">Top Construction & Engineering Companies</h1>
                        <p class="lead mb-4">Discover leading companies in construction, infrastructure, and engineering sectors. Find your dream job with industry leaders.</p>
                        <div class="d-flex justify-content-center gap-3">
                            <button class="btn btn-outline-light btn-lg px-4">
                                <i class="fas fa-plus-circle me-2"></i> Post Company Profile
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>



    <!-- Companies Section -->
    <section class="companies-section">
        <div class="container">
            <div class="box">
                <div class="box-header text-center">
                    <h2 class="section-title">COMPANIES</h2>
                </div>
                <div class="box-body">
                    @php
                        $categories = \App\Http\Controllers\Maker\CompanyController::getCategoriesForDashboard();
                    @endphp

                    <div class="row text-center">
                        @foreach($categories as $index => $category)
                            @php
                                $icons = [
                                    'Contractors' => 'fa-hard-hat',
                                    'Builders' => 'fa-building',
                                    'Valuers' => 'fa-calculator',
                                    'Designers & Planners' => 'fa-drafting-compass',
                                    'Tender' => 'fa-file-contract',
                                    'Property Dealers' => 'fa-house-user',
                                    'Other' => 'fa-briefcase',
                                ];
                                $iconClass = $icons[$category->name] ?? 'fa-building';
                            @endphp
                            <div class="col-md-2 col-sm-4 col-xs-6">
                                <a href="{{ url('/companies/category/' . $category->id) }}" class="dashboard-card">
                                    <div class="icon-box">
                                        <i class="fas {{ $iconClass }}"></i>
                                    </div>
                                    <p>{{ $category->name }}</p>
                                </a>
                            </div>
                        @endforeach
                    </div>

                </div>
            </div>
        </div>
    </section>
@endsection

@section('scripts')
<script>
    // Animated Counter
    function animateCounter() {
        const counters = document.querySelectorAll('.stat-number');
        const speed = 200;
        
        counters.forEach(counter => {
            const animate = () => {
                const value = +counter.getAttribute('data-target');
                const data = +counter.innerText;
                const time = value / speed;
                
                if (data < value) {
                    counter.innerText = Math.ceil(data + time);
                    setTimeout(animate, 1);
                } else {
                    counter.innerText = value;
                }
            }
            
            animate();
        });
    }
    
    // Trigger animation when stats section is in view
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                animateCounter();
                observer.unobserve(entry.target);
            }
        });
    });
    
    const statsSection = document.querySelector('.stats-section');
    if (statsSection) {
        observer.observe(statsSection);
    }
    
    </script>
@endsection
