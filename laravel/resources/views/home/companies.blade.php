@extends('layouts.app')

@section('title', 'Companies')

@section('content')
    <!-- Page Header -->
    <section style="background: linear-gradient(135deg, #368ba2 0%, #00b19e 100%); color: white; padding: 60px 0; text-align: center;">
        <div class="container">
            <h1 style="font-size: 42px; font-weight: 700; margin-bottom: 10px;">Companies</h1>
            <p style="font-size: 18px; opacity: 0.9;">Browse top construction and engineering companies</p>
        </div>
    </section>

    <!-- Companies Section -->
    <section style="padding: 60px 0; background: #f8f9fa;">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-4">
                    <div style="background: white; border-radius: 12px; padding: 30px; text-align: center; box-shadow: 0 5px 15px rgba(0,0,0,0.05);">
                        <img src="https://via.placeholder.com/80/368ba2/ffffff?text=A1" alt="Company" style="border-radius: 50%; margin-bottom: 15px;">
                        <h4 style="color: #2c3e50; font-weight: 600;">Aryan Infraheight</h4>
                        <p style="color: #666; font-size: 14px;">Construction & Infrastructure</p>
                        <span style="background: #00b19e; color: white; padding: 5px 15px; border-radius: 20px; font-size: 12px;">15 Jobs</span>
                    </div>
                </div>
                <div class="col-md-4">
                    <div style="background: white; border-radius: 12px; padding: 30px; text-align: center; box-shadow: 0 5px 15px rgba(0,0,0,0.05);">
                        <img src="https://via.placeholder.com/80/00b19e/ffffff?text=SL" alt="Company" style="border-radius: 50%; margin-bottom: 15px;">
                        <h4 style="color: #2c3e50; font-weight: 600;">Supertech Limited</h4>
                        <p style="color: #666; font-size: 14px;">Real Estate & Construction</p>
                        <span style="background: #00b19e; color: white; padding: 5px 15px; border-radius: 20px; font-size: 12px;">8 Jobs</span>
                    </div>
                </div>
                <div class="col-md-4">
                    <div style="background: white; border-radius: 12px; padding: 30px; text-align: center; box-shadow: 0 5px 15px rgba(0,0,0,0.05);">
                        <img src="https://via.placeholder.com/80/368ba2/ffffff?text=AW" alt="Company" style="border-radius: 50%; margin-bottom: 15px;">
                        <h4 style="color: #2c3e50; font-weight: 600;">AssetMax Warehouse</h4>
                        <p style="color: #666; font-size: 14px;">Warehousing & Logistics</p>
                        <span style="background: #00b19e; color: white; padding: 5px 15px; border-radius: 20px; font-size: 12px;">5 Jobs</span>
                    </div>
                </div>
                <div class="col-md-4">
                    <div style="background: white; border-radius: 12px; padding: 30px; text-align: center; box-shadow: 0 5px 15px rgba(0,0,0,0.05);">
                        <img src="https://via.placeholder.com/80/00b19e/ffffff?text=SS" alt="Company" style="border-radius: 50%; margin-bottom: 15px;">
                        <h4 style="color: #2c3e50; font-weight: 600;">Saurabh Steels</h4>
                        <p style="color: #666; font-size: 14px;">Steel Manufacturing</p>
                        <span style="background: #00b19e; color: white; padding: 5px 15px; border-radius: 20px; font-size: 12px;">3 Jobs</span>
                    </div>
                </div>
                <div class="col-md-4">
                    <div style="background: white; border-radius: 12px; padding: 30px; text-align: center; box-shadow: 0 5px 15px rgba(0,0,0,0.05);">
                        <img src="https://via.placeholder.com/80/368ba2/ffffff?text=DLF" alt="Company" style="border-radius: 50%; margin-bottom: 15px;">
                        <h4 style="color: #2c3e50; font-weight: 600;">DLF Limited</h4>
                        <p style="color: #666; font-size: 14px;">Real Estate Development</p>
                        <span style="background: #00b19e; color: white; padding: 5px 15px; border-radius: 20px; font-size: 12px;">12 Jobs</span>
                    </div>
                </div>
                <div class="col-md-4">
                    <div style="background: white; border-radius: 12px; padding: 30px; text-align: center; box-shadow: 0 5px 15px rgba(0,0,0,0.05);">
                        <img src="https://via.placeholder.com/80/00b19e/ffffff?text=LT" alt="Company" style="border-radius: 50%; margin-bottom: 15px;">
                        <h4 style="color: #2c3e50; font-weight: 600;">L&T Construction</h4>
                        <p style="color: #666; font-size: 14px;">Infrastructure & Construction</p>
                        <span style="background: #00b19e; color: white; padding: 5px 15px; border-radius: 20px; font-size: 12px;">20 Jobs</span>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
