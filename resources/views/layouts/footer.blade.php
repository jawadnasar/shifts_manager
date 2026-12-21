<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <div>
                <a class="footer-brand" href="{{ route('home') }}">
                    <img src="{{ asset('front-theme/images/main_logo.png') }}" alt="{{ config('app.name') }}">
                    <strong>{{ config('app.name') }}</strong>
                </a>
                <p>Your safety, our responsibility. Professional, SIA-licensed security for businesses across the UK.</p>
            </div>
            <div>
                <h2>Company</h2>
                <ul>
                    <li><a href="{{ route('about') }}">About us</a></li>
                    <li><a href="{{ route('services') }}">Services</a></li>
                    <li><a href="{{ route('reviews') }}">Reviews</a></li>
                    <li><a href="{{ route('blog') }}">Blog</a></li>
                    <li><a href="{{ route('security_agency_recruitment_form.create') }}">Careers</a></li>
                </ul>
            </div>
            <div>
                <h2>Services</h2>
                <ul>
                    <li><a href="{{ route('reception-security-detail') }}">Reception</a></li>
                    <li><a href="{{ route('site-security-detail') }}">Construction site</a></li>
                    <li><a href="{{ route('door-security-detail') }}">Door supervisor</a></li>
                    <li><a href="{{ route('events-security-detail') }}">Event security</a></li>
                    <li><a href="{{ route('mobile-patrolling-security-detail') }}">Mobile patrolling</a></li>
                    <li><a href="{{ route('shopping-malls-security-detail') }}">Shopping malls</a></li>
                </ul>
            </div>
            <div class="footer-contact">
                <h2>Contact</h2>
                @php
                    $companyPhone = config('app.company.phone') ?: '+44 7404 989621';
                    $companyEmail = config('app.company.email') ?: 'admin@trkprotectors.com';
                @endphp
                <a href="tel:{{ $companyPhone }}">
                    <i class="fa fa-phone" aria-hidden="true"></i>
                    <span>{{ $companyPhone }}</span>
                </a>
                <a href="mailto:{{ $companyEmail }}">
                    <i class="fa fa-envelope" aria-hidden="true"></i>
                    <span>{{ $companyEmail }}</span>
                </a>
                <a href="{{ route('contact') }}">
                    <i class="fa fa-clock-o" aria-hidden="true"></i>
                    <span>Available 24/7</span>
                </a>
                <div class="socials" aria-label="Social links">
                    <a href="{{ env('COMPANY_FACEBOOK') }}" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><i class="fa fa-facebook" aria-hidden="true"></i></a>
                    <a href="#" aria-label="Twitter"><i class="fa fa-twitter" aria-hidden="true"></i></a>
                    <a href="#" aria-label="YouTube"><i class="fa fa-youtube" aria-hidden="true"></i></a>
                    <a href="#" aria-label="Instagram"><i class="fa fa-instagram" aria-hidden="true"></i></a>
                </div>
            </div>
        </div>
        <div class="footer-base">
            <span>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</span>
            <span>United Kingdom</span>
        </div>
    </div>
</footer>
