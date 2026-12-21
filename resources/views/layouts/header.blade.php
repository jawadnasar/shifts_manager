<a class="skip-link" href="#main">Skip to content</a>
<header class="site-header" id="siteHeader">
    <div class="utility-bar">
        <div class="container utility-bar__inner">
            <p>SIA-licensed security across the United Kingdom</p>
            @php
                $companyPhone = config('app.company.phone') ?: '+44 7404 989621';
                $companyEmail = config('app.company.email') ?: 'admin@trkprotectors.com';
            @endphp
            <div class="utility-bar__links">
                <a href="tel:{{ $companyPhone }}">
                    <i class="fa fa-phone" aria-hidden="true"></i>
                    <span>{{ $companyPhone }}</span>
                </a>
                <a href="mailto:{{ $companyEmail }}">
                    <i class="fa fa-envelope" aria-hidden="true"></i>
                    <span>{{ $companyEmail }}</span>
                </a>
                <span class="utility-bar__hours">
                    <i class="fa fa-clock-o" aria-hidden="true"></i>
                    24/7
                </span>
            </div>
        </div>
    </div>

    <div class="nav-bar">
        <div class="container nav-bar__inner">
            <a class="brand" href="{{ route('home') }}">
                <img src="{{ asset('front-theme/images/main_logo.png') }}" alt="{{ config('app.name') }}">
                <span class="brand__text">
                    <strong>{{ config('app.name') }}</strong>
                    <small>Your safety, our responsibility</small>
                </span>
            </a>

            <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="primaryNav" aria-label="Open menu">
                <span></span>
                <span></span>
                <span></span>
            </button>

            <div class="nav-panel" id="primaryNav">
                <ul class="nav-list">
                    <li class="{{ Route::currentRouteName() == 'home' ? 'is-active' : '' }}">
                        <a href="{{ route('home') }}">Home</a>
                    </li>
                    <li class="{{ Route::currentRouteName() == 'about' ? 'is-active' : '' }}">
                        <a href="{{ route('about') }}">About</a>
                    </li>
                    <li class="nav-drop {{ Route::is('services', 'reception-security-detail', 'site-security-detail', 'door-security-detail', 'events-security-detail', 'mobile-patrolling-security-detail', 'shopping-malls-security-detail') ? 'is-active' : '' }}">
                        <a class="nav-drop__link" href="{{ route('services') }}">Services</a>
                        <button class="nav-drop__toggle" type="button" aria-label="Show services"></button>
                        <ul class="nav-drop__menu">
                            <li><a class="{{ Route::currentRouteName() == 'reception-security-detail' ? 'is-active' : '' }}" href="{{ route('reception-security-detail') }}">Reception</a></li>
                            <li><a class="{{ Route::currentRouteName() == 'site-security-detail' ? 'is-active' : '' }}" href="{{ route('site-security-detail') }}">Construction Site</a></li>
                            <li><a class="{{ Route::currentRouteName() == 'door-security-detail' ? 'is-active' : '' }}" href="{{ route('door-security-detail') }}">Door Supervisor</a></li>
                            <li><a class="{{ Route::currentRouteName() == 'events-security-detail' ? 'is-active' : '' }}" href="{{ route('events-security-detail') }}">Event Security</a></li>
                            <li><a class="{{ Route::currentRouteName() == 'mobile-patrolling-security-detail' ? 'is-active' : '' }}" href="{{ route('mobile-patrolling-security-detail') }}">Mobile Patrolling</a></li>
                            <li><a class="{{ Route::currentRouteName() == 'shopping-malls-security-detail' ? 'is-active' : '' }}" href="{{ route('shopping-malls-security-detail') }}">Shopping Malls</a></li>
                        </ul>
                    </li>
                    <li class="{{ Route::currentRouteName() == 'reviews' ? 'is-active' : '' }}">
                        <a href="{{ route('reviews') }}">Reviews</a>
                    </li>
                    <li class="{{ Route::is('blog', 'blog.detail') ? 'is-active' : '' }}">
                        <a href="{{ route('blog') }}">Blog</a>
                    </li>
                    <li class="{{ Route::currentRouteName() == 'contact' ? 'is-active' : '' }}">
                        <a href="{{ route('contact') }}">Contact</a>
                    </li>
                    <li class="{{ Route::currentRouteName() == 'security_agency_recruitment_form.create' ? 'is-active' : '' }}">
                        <a href="{{ route('security_agency_recruitment_form.create') }}">Careers</a>
                    </li>
                </ul>

                <div class="nav-actions">
                    @if (auth()->check())
                        @if (auth()->user()->user_type === 'admin')
                            <a class="btn-ink btn-sm-pill" href="{{ route('dashboard') }}">Dashboard</a>
                        @endif
                        <form id="logout-form" action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button class="btn-line btn-sm-pill" type="submit">Logout</button>
                        </form>
                    @else
                        <a class="btn-ink btn-sm-pill" href="{{ route('login') }}">Login</a>
                    @endif
                    <a class="btn-gold btn-sm-pill" href="{{ route('contact') }}">Get a Quote</a>
                </div>
            </div>
        </div>
    </div>
</header>
