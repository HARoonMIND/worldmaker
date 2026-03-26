@extends('layouts.app')

@section('title', 'Privacy Policy')

@section('content')
    <section style="background: linear-gradient(135deg, #368ba2 0%, #00b19e 100%); color: white; padding: 60px 0; text-align: center;">
        <div class="container">
            <h1 style="font-size: 42px; font-weight: 700;">Privacy Policy</h1>
            <p>How we protect your data</p>
        </div>
    </section>

    <section style="padding: 60px 0;">
        <div class="container">
            <div class="row">
                <div class="col-md-8 mx-auto">
                    <h3 style="color: #368ba2; margin-bottom: 20px;">Privacy Policy</h3>
                    <p style="font-size: 16px; line-height: 1.8; color: #555;">
                        At WorldMakers.in, we value your privacy and are committed to protecting your personal information. 
                        This Privacy Policy explains how we collect, use, and safeguard your data when you use our platform.
                    </p>
                    <h4 style="color: #368ba2; margin-top: 30px;">Information We Collect</h4>
                    <ul style="color: #555; line-height: 1.8;">
                        <li>Personal identification information (Name, email address, phone number)</li>
                        <li>Professional information (Resume, work experience, education)</li>
                        <li>Usage data and cookies</li>
                    </ul>
                    <h4 style="color: #368ba2; margin-top: 30px;">How We Use Your Information</h4>
                    <p style="font-size: 16px; line-height: 1.8; color: #555;">
                        We use your information to provide job matching services, connect you with employers, 
                        and improve our platform experience. Your data is never sold to third parties.
                    </p>
                </div>
            </div>
        </div>
    </section>
@endsection
