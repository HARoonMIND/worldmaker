@extends('layouts.app')

@section('title', 'Contact Us')

@section('content')
    <!-- Page Header -->
    <section class="page-header" style="background: linear-gradient(135deg, #368ba2 0%, #00b19e 100%); color: white; padding: 60px 0; text-align: center;">
        <div class="container">
            <h1 style="font-size: 42px; font-weight: 700; margin-bottom: 10px;">Contact Us</h1>
            <p style="font-size: 16px; opacity: 0.9;">Get in touch with our support team</p>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="contact-section" style="padding: 80px 0; background: #f8f9fa;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <!-- Email Info -->
                    <div class="contact-info text-center" style="background: white; padding: 40px; border-radius: 15px; box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1); margin-bottom: 30px;">
                        <h3 style="font-size: 24px; font-weight: 600; color: #368ba2; margin-bottom: 20px;">Get in Touch</h3>
                        <p style="font-size: 18px; color: #7f8c8d; margin-bottom: 10px;">Email - <a href="mailto:support@worldmakers.in" style="color: #368ba2; text-decoration: none;">support@worldmakers.in</a></p>
                        <p class="mt-3" style="font-weight: bold;"><strong>or</strong></p>
                    </div>

                    <!-- Contact Form -->
                    <div class="contact-form" style="background: white; padding: 40px; border-radius: 15px; box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);">
                        <h3 style="font-size: 24px; font-weight: 600; color: #368ba2; margin-bottom: 30px; text-align: center;">Send Us a Message</h3>

                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="fas fa-check-circle"></i> {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        @if(session('error'))
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        @if($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <ul class="mb-0">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <form action="{{ url('/contact/submit') }}" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="name" class="form-label" style="font-weight: 500; color: #2c3e50; margin-bottom: 8px;">Name</label>
                                    <input type="text" class="form-control" id="name" name="name"
                                           placeholder="Enter your name" required
                                           style="padding: 12px 15px; border: 2px solid #e9ecef; border-radius: 8px; font-size: 15px;">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="email" class="form-label" style="font-weight: 500; color: #2c3e50; margin-bottom: 8px;">Email</label>
                                    <input type="email" class="form-control" id="email" name="email"
                                           placeholder="Enter your email" required
                                           style="padding: 12px 15px; border: 2px solid #e9ecef; border-radius: 8px; font-size: 15px;">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="phone" class="form-label" style="font-weight: 500; color: #2c3e50; margin-bottom: 8px;">Phone</label>
                                    <input type="tel" class="form-control" id="phone" name="phone"
                                           placeholder="Enter your phone number" required
                                           style="padding: 12px 15px; border: 2px solid #e9ecef; border-radius: 8px; font-size: 15px;">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="subject" class="form-label" style="font-weight: 500; color: #2c3e50; margin-bottom: 8px;">Subject</label>
                                    <input type="text" class="form-control" id="subject" name="subject"
                                           placeholder="Enter subject" required
                                           style="padding: 12px 15px; border: 2px solid #e9ecef; border-radius: 8px; font-size: 15px;">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="message" class="form-label" style="font-weight: 500; color: #2c3e50; margin-bottom: 8px;">Message</label>
                                <textarea class="form-control" id="message" name="message" rows="5"
                                          placeholder="Write your message here..." required
                                          style="padding: 12px 15px; border: 2px solid #e9ecef; border-radius: 8px; font-size: 15px; min-height: 150px;"></textarea>
                            </div>
                            <div class="text-center">
                                <button type="submit" class="btn-submit" style="background: #00b19e; color: white; padding: 15px 50px; border: none; border-radius: 8px; font-size: 16px; font-weight: 600; cursor: pointer; transition: all 0.3s ease; width: 100%;">
                                    <i class="fas fa-paper-plane me-2"></i>Send Message
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Contact Details Box -->
                    <div class="contact-details-box" style="background: linear-gradient(135deg, #368ba2 0%, #00b19e 100%); color: white; padding: 40px; border-radius: 15px; margin-top: 30px;">
                        <div class="contact-item" style="display: flex; align-items: start; margin-bottom: 25px;">
                            <i class="fas fa-map-marker-alt" style="font-size: 24px; margin-right: 15px; margin-top: 5px;"></i>
                            <div class="contact-item-content">
                                <h4 style="font-size: 18px; font-weight: 600; margin-bottom: 5px;">Our Address</h4>
                                <p style="margin: 0; opacity: 0.9;">WorldMakers.in, India</p>
                            </div>
                        </div>
                        <div class="contact-item" style="display: flex; align-items: start; margin-bottom: 25px;">
                            <i class="fas fa-envelope" style="font-size: 24px; margin-right: 15px; margin-top: 5px;"></i>
                            <div class="contact-item-content">
                                <h4 style="font-size: 18px; font-weight: 600; margin-bottom: 5px;">Email Us</h4>
                                <p style="margin: 0; opacity: 0.9;">support@worldmakers.in</p>
                            </div>
                        </div>
                        <div class="contact-item" style="display: flex; align-items: start; margin-bottom: 25px;">
                            <i class="fas fa-phone" style="font-size: 24px; margin-right: 15px; margin-top: 5px;"></i>
                            <div class="contact-item-content">
                                <h4 style="font-size: 18px; font-weight: 600; margin-bottom: 5px;">Call Us</h4>
                                <p style="margin: 0; opacity: 0.9;">+91 1234567890</p>
                            </div>
                        </div>
                        <div class="contact-item" style="display: flex; align-items: start;">
                            <i class="fas fa-clock" style="font-size: 24px; margin-right: 15px; margin-top: 5px;"></i>
                            <div class="contact-item-content">
                                <h4 style="font-size: 18px; font-weight: 600; margin-bottom: 5px;">Working Hours</h4>
                                <p style="margin: 0; opacity: 0.9;">Monday - Saturday: 9:00 AM - 6:00 PM</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
