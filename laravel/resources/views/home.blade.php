@extends('layouts.app')

@section('title', 'Home')

@section('content')
    <!-- Hero Section -->
    <section class="hero-section" style="background: linear-gradient(135deg, #368ba2 0%, #00b19e 100%); color: white; padding: 80px 0; text-align: center;">
        <div class="container">
            <h1 style="font-size: 48px; font-weight: 700; margin-bottom: 20px; text-shadow: 2px 2px 4px rgba(0,0,0,0.1);">We Will Choose Best For You</h1>
            <p style="font-size: 20px; margin-bottom: 30px; opacity: 0.95;">Placement Services | Company Listings | Material Suppliers</p>
            
            <div class="search-box mt-4" style="max-width: 800px; margin: 0 auto;">
                <form class="row g-3 justify-content-center">
                    <div class="col-md-4">
                        <input type="text" class="form-control form-control-lg"
                               placeholder="Job Title or Keywords"
                               style="border: none; border-radius: 8px; padding: 15px 20px; font-size: 16px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                    </div>
                    <div class="col-md-3">
                        <input type="text" class="form-control form-control-lg"
                               placeholder="Location"
                               style="border: none; border-radius: 8px; padding: 15px 20px; font-size: 16px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                    </div>
                    <div class="col-md-2">
                        <button type="submit"
                                class="btn btn-danger btn-lg w-100"
                                style="background: #00b19e; border: none; color: white; padding: 12px 30px; border-radius: 5px; font-weight: 500; transition: all 0.3s ease;">Search Jobs</button>
                    </div>
                </form>
            </div>

            <div class="mt-4">
                <a href="{{ url('/companies') }}" class="btn btn-light btn-lg me-2"
                   style="background: white; color: #368ba2; padding: 12px 30px; border-radius: 5px; font-weight: 500; transition: all 0.3s ease;">
                    <i class="fas fa-building me-2"></i>Browse Companies
                </a>
                <a href="{{ url('/register') }}" class="btn btn-outline-light btn-lg"
                   style="border: 2px solid white; color: white; padding: 12px 30px; border-radius: 5px; font-weight: 500; transition: all 0.3s ease;">
                    <i class="fas fa-user-plus me-2"></i>Register Now
                </a>
            </div>
        </div>
    </section>

    <!-- Category Section -->
    <section class="category-section" style="padding: 80px 0; background: #ffffff;">
        <div class="container">
            <div class="section-title" style="text-align: center; margin-bottom: 50px;">
                <h2 style="font-size: 36px; font-weight: 700; color: #2c3e50; margin-bottom: 15px;">Explore Categories</h2>
                <p style="color: #666; font-size: 18px;">Find opportunities across different categories</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="category-card" style="background: white; border-radius: 15px; padding: 35px 25px; text-align: center; box-shadow: 0 5px 20px rgba(0,0,0,0.05); transition: all 0.3s; margin-bottom: 30px; height: 100%; border: 1px solid rgba(0,0,0,0.03);">
                        <div class="icon" style="font-size: 60px; margin-bottom: 20px; color: #00b19e;">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                        <h3 style="font-size: 22px; font-weight: 600; color: #2c3e50; margin-bottom: 15px;">Students</h3>
                        <p style="color: #666; font-size: 14px; margin-bottom: 20px; line-height: 1.8;">Find placement opportunities and kickstart your career</p>
                        <a href="#" class="btn" style="background: transparent; color: #368ba2; border: 2px solid #368ba2; padding: 8px 25px; border-radius: 5px; transition: all 0.3s;">Explore</a>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="category-card" style="background: white; border-radius: 15px; padding: 35px 25px; text-align: center; box-shadow: 0 5px 20px rgba(0,0,0,0.05); transition: all 0.3s; margin-bottom: 30px; height: 100%; border: 1px solid rgba(0,0,0,0.03);">
                        <div class="icon" style="font-size: 60px; margin-bottom: 20px; color: #00b19e;">
                            <i class="fas fa-building"></i>
                        </div>
                        <h3 style="font-size: 22px; font-weight: 600; color: #2c3e50; margin-bottom: 15px;">Companies</h3>
                        <p style="color: #666; font-size: 14px; margin-bottom: 20px; line-height: 1.8;">List your company and find talented professionals</p>
                        <a href="#" class="btn" style="background: transparent; color: #368ba2; border: 2px solid #368ba2; padding: 8px 25px; border-radius: 5px; transition: all 0.3s;">Explore</a>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="category-card" style="background: white; border-radius: 15px; padding: 35px 25px; text-align: center; box-shadow: 0 5px 20px rgba(0,0,0,0.05); transition: all 0.3s; margin-bottom: 30px; height: 100%; border: 1px solid rgba(0,0,0,0.03);">
                        <div class="icon" style="font-size: 60px; margin-bottom: 20px; color: #00b19e;">
                            <i class="fas fa-truck"></i>
                        </div>
                        <h3 style="font-size: 22px; font-weight: 600; color: #2c3e50; margin-bottom: 15px;">Suppliers</h3>
                        <p style="color: #666; font-size: 14px; margin-bottom: 20px; line-height: 1.8;">Connect with material suppliers and vendors</p>
                        <a href="#" class="btn" style="background: transparent; color: #368ba2; border: 2px solid #368ba2; padding: 8px 25px; border-radius: 5px; transition: all 0.3s;">Explore</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section" style="background: linear-gradient(135deg, #368ba2 0%, #00b19e 100%); color: white; padding: 60px 0;">
        <div class="container">
            <div class="row">
                <div class="col-md-3 col-6">
                    <div class="stat-item" style="text-align: center; padding: 20px;">
                        <h2 style="font-size: 48px; font-weight: 700; margin-bottom: 10px; text-shadow: 2px 2px 4px rgba(0,0,0,0.1);">5000+</h2>
                        <p style="font-size: 18px; opacity: 0.95;">Students Placed</p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-item" style="text-align: center; padding: 20px;">
                        <h2 style="font-size: 48px; font-weight: 700; margin-bottom: 10px; text-shadow: 2px 2px 4px rgba(0,0,0,0.1);">1000+</h2>
                        <p style="font-size: 18px; opacity: 0.95;">Companies</p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-item" style="text-align: center; padding: 20px;">
                        <h2 style="font-size: 48px; font-weight: 700; margin-bottom: 10px; text-shadow: 2px 2px 4px rgba(0,0,0,0.1);">500+</h2>
                        <p style="font-size: 18px; opacity: 0.95;">Suppliers</p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-item" style="text-align: center; padding: 20px;">
                        <h2 style="font-size: 48px; font-weight: 700; margin-bottom: 10px; text-shadow: 2px 2px 4px rgba(0,0,0,0.1);">28+</h2>
                        <p style="font-size: 18px; opacity: 0.95;">Categories</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
