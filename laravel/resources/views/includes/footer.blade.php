<!-- Footer -->
<footer class="footer">
    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <a href="/" class="d-flex align-items-center mb-3 text-decoration-none">
                    <img src="{{ asset('la-assets/img/logo.png') }}" alt="WorldMakers.in" height="40" class="me-2">
                    <span style="font-size: 20px; font-weight: 700; color: #368ba2;">World<span style="color: #3498db;">Makers</span>.in</span>
                </a>
                <p>India's leading job portal for civil engineering professionals. Connecting talent with opportunities in construction, architecture, and infrastructure since 2020.</p>
                <div class="mt-3">
                    <i class="fas fa-map-marker-alt me-2" style="color: #00b19e;"></i> Delhi NCR, India<br>
                    <i class="fas fa-phone-alt me-2 mt-2" style="color: #00b19e;"></i> +91 1234567890<br>
                    <i class="far fa-envelope me-2 mt-2" style="color: #00b19e;"></i> contact@worldmakers.in
                </div>
            </div>
            <div class="col-md-2">
                <h5>Quick Links</h5>
                <ul>
                    <li><a href="{{ url('/about') }}"><i class="fas fa-chevron-right me-2" style="font-size: 12px;"></i>About Us</a></li>
                    <li><a href="{{ route('blog.index') }}"><i class="fas fa-chevron-right me-2" style="font-size: 12px;"></i>Blog</a></li>
                    <li><a href="{{ url('/contact') }}"><i class="fas fa-chevron-right me-2" style="font-size: 12px;"></i>Contact Us</a></li>
                    <li><a href="{{ route('privacy') }}"><i class="fas fa-chevron-right me-2" style="font-size: 12px;"></i>Privacy Policy</a></li>
                    <li><a href="{{ route('terms') }}"><i class="fas fa-chevron-right me-2" style="font-size: 12px;"></i>Terms of Use</a></li>
                </ul>
            </div>
            <div class="col-md-3">
                <h5>For Candidates</h5>
                <ul>
                    <li><a href="{{ url('/#') }}"><i class="fas fa-chevron-right me-2" style="font-size: 12px;"></i>Browse Jobs</a></li>
                    <li><a href="{{ url('/companies') }}"><i class="fas fa-chevron-right me-2" style="font-size: 12px;"></i>Search Companies</a></li>
                    <li><a href="{{ route('subscription') }}"><i class="fas fa-chevron-right me-2" style="font-size: 12px;"></i>Purchase Subscription</a></li>
                    <li><a href="{{ route('refund') }}"><i class="fas fa-chevron-right me-2" style="font-size: 12px;"></i>Refund Policy</a></li>
                </ul>
            </div>
            <div class="col-md-3">
                <h5>For Employers</h5>
                <ul>
                    <li><a href="{{ url('/#') }}"><i class="fas fa-chevron-right me-2" style="font-size: 12px;"></i>Post a Job</a></li>
                    <li><a href="#"><i class="fas fa-chevron-right me-2" style="font-size: 12px;"></i>Search Resume</a></li>
                    <li><a href="#"><i class="fas fa-chevron-right me-2" style="font-size: 12px;"></i>Pricing Plans</a></li>
                    <li><a href="{{ url('/login') }}"><i class="fas fa-chevron-right me-2" style="font-size: 12px;"></i>Employer Login</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <div class="row">
                <div class="col-md-6 text-md-start text-center">
                    <p>&copy; {{ date('Y') }} WorldMakers.in - All Rights Reserved</p>
                </div>
                <div class="col-md-6 text-md-end text-center">
                    <p>Designed with <i class="fas fa-heart" style="color: #00b19e;"></i> for Civil Engineers</p>
                </div>
            </div>
        </div>
    </div>
</footer>
