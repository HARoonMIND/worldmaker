@extends('layouts.app')

@section('title', 'About Us')

@section('content')
    <section style="background: linear-gradient(135deg, #368ba2 0%, #00b19e 100%); color: white; padding: 60px 0; text-align: center;">
        <div class="container">
            <h1 style="font-size: 42px; font-weight: 700;">About Us</h1>
            <p>Learn more about WorldMakers.in</p>
        </div>
    </section>

    <section style="padding: 60px 0;">
        <div class="container">
            <div class="row">
                <div class="col-md-8 mx-auto">
                    <h2 style="color: #368ba2; margin-bottom: 20px;">Who We Are</h2>
                    <p style="font-size: 16px; line-height: 1.8; color: #555;">
                        WorldMakers.in is India's leading job portal for civil engineering professionals. 
                        We connect talented engineers with top construction companies, real estate developers, 
                        and infrastructure companies across the country.
                    </p>
                    <h3 style="color: #368ba2; margin-top: 30px; margin-bottom: 20px;">Our Mission</h3>
                    <p style="font-size: 16px; line-height: 1.8; color: #555;">
                        To bridge the gap between civil engineering talent and industry opportunities, 
                        providing a platform for students, professionals, and companies to connect and grow together.
                    </p>
                </div>
            </div>
        </div>
    </section>
@endsection
