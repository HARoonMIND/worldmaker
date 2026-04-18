@extends('layouts.app')

@section('title', 'About Us - World Maker')

@section('content')
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="hero-content">
                <div class="row justify-content-center">
                    <div class="col-lg-8 text-center">
                        <h1 class="display-4 fw-bold mb-4">About World Maker</h1>
                        <p class="lead mb-4">Connecting millions of people and helping them find their dream opportunities</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Us Section -->
    <section class="about-section">
        <div class="container">
            <div class="box">
                <div class="box-header text-center">
                    <h2 class="section-title">ABOUT US</h2>
                </div>
                <div class="box-body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="founder-section">
                                <div class="founder-image-container haroon">
                                    <img src="https://worldmakers.in/wp-content/uploads/2021/12/owner.jpeg" alt="Sayyed Ali - Founder of World Makers" class="founder-image">
                                    <div class="founder-overlay">
                                        <div class="founder-text">
                                            <span class="founder-name-hover">Syed Ali</span>
                                            <span class="founder-title">Founder</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-8">
                            <div class="about-content">
                                <p class="about-text">
                                    World Maker is India's most popular site - a tool billions of people use to interact with each other for fulfilling their requirements. Millions of people have been connected through this website.
                                </p>
                                <blockquote class="mission-statement">
                                    <p>"My Goal is to help the needy in finding right jobs as per their qualifications and experiences".</p>
                                </blockquote>
                                <p class="about-text">
                                    It has become the largest site for hand-screened remote jobs. Members also get access to exclusive discounts and deals on products and services. Job-screened remote jobs help job seekers save valuable time and energy.
                                </p>
                                <p class="about-text">
                                    So if you want to get started on creating a story of your own, here's your opportunity. All you have to do is take it.
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row mt-5">
                        <div class="col-md-12">
                            <h4 class="contact-title">Contact Information</h4>
                            <div class="contact-info">
                                <div class="contact-item">
                                    <strong>Address:</strong><br>
                                    27/1 Opposite Nagar Nigam Office, Kesar Gunj Road,<br>
                                    Meerut, Uttar Pradesh<br>
                                    Pincode – 250002
                                </div>
                                <div class="contact-item">
                                    <strong>Contact:</strong> sdali.1512@gmail.com
                                </div>
                                <div class="contact-item">
                                    <strong>Support:</strong> support@worldmakers.in
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('styles')
<style>
    /* Hero Section Styles */
    .hero-section {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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
    
    .about-section {
        padding: 80px 0;
        background: #f8f9fa;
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

    .section-title {
        color: #3c8dbc;
        font-weight: 600;
        margin: 20px 0;
    }

    /* About Us Styles */
    .about-content {
        text-align: center;
        margin-bottom: 30px;
    }

    .founder-section {
        display: flex;
        justify-content: center;
        margin-bottom: 40px;
    }

    .founder-image-container {
        width: 100%;
        position: relative;
        border-radius: 50%;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        transition: all 0.3s ease;
        margin: 0 auto;
        max-width: 250px;
        height: 250px;
    }


    img.founder-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center;
        transition: transform 0.3s ease;
        display: block;
    }

    .founder-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.9) 0%, rgba(118, 75, 162, 0.9) 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .founder-image-container:hover .founder-overlay {
        opacity: 1;
    }

    .founder-image-container:hover .founder-image {
        transform: scale(1.1);
    }

    .founder-text {
        text-align: center;
        color: white;
    }

    .founder-name-hover {
        display: block;
        font-size: 1.8rem;
        font-weight: 700;
        margin-bottom: 5px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .founder-title {
        display: block;
        font-size: 1.2rem;
        font-weight: 400;
        text-transform: capitalize;
        letter-spacing: 0.5px;
    }

    .about-text {
        font-size: 1rem;
        line-height: 1.8;
        color: #555;
        margin-bottom: 20px;
        text-align: justify;
    }

    .mission-statement {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        border-left: 4px solid #3c8dbc;
        padding: 20px;
        margin: 30px 0;
        font-style: italic;
        border-radius: 8px;
    }

    .mission-statement p {
        color: #2c3e50;
        font-size: 1.1rem;
        margin: 0;
        font-weight: 500;
    }

    .contact-title {
        color: #3c8dbc;
        font-size: 1.5rem;
        font-weight: 600;
        margin-bottom: 20px;
        text-align: center;
    }

    .contact-info {
        background: #f8f9fa;
        padding: 25px;
        border-radius: 10px;
        border: 1px solid #dee2e6;
    }

    .contact-item {
        margin-bottom: 15px;
        padding-bottom: 15px;
        border-bottom: 1px solid #e9ecef;
    }

    .contact-item:last-child {
        margin-bottom: 0;
        padding-bottom: 0;
        border-bottom: none;
    }

    .contact-item strong {
        color: #3c8dbc;
        font-weight: 600;
        display: block;
        margin-bottom: 5px;
    }

    .contact-item {
        color: #555;
        line-height: 1.6;
    }

    .founder-image-container {
        width: 100%;
        position: relative;
    }

    img.founder-image {
        width: 100%;
    }
    @media (max-width: 768px) {
        .hero-section {
            padding: 60px 0 40px;
        }
        
        .section-title {
            font-size: 2rem;
        }
        
        .founder-image-container {
            max-width: 200px;
            height: 200px;
        }
        
        .founder-name-hover {
            font-size: 1.5rem;
        }
        
        .founder-title {
            font-size: 1rem;
        }
    }
    
    @media (max-width: 480px) {
        .founder-image-container {
            max-width: 180px;
            height: 180px;
        }
        
        .founder-name-hover {
            font-size: 1.3rem;
        }
        
        .founder-title {
            font-size: 0.9rem;
        }
    }
</style>
@endpush
