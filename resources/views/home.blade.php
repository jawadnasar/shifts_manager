@extends('layouts.app')

@section('title', 'TRK Protectors | Professional Security Services Across the UK')
@section('meta_description', 'TRK Protectors is a UK-based security company providing professional Events Teams, Door Supervisors, mobile patrols, Retail Security, Concierge, construction site security, and tailored protection services. Reliable, trained, and trusted security solutions across the UK.')

@section('content')
@php
    $heroSlides = [
        [
            'eyebrow' => 'United Kingdom · Professional security',
            'title' => 'Protect your business',
            'title_html' => 'Protect your business <span>with expert security.</span>',
            'lead' => 'Dedicated, SIA-licensed teams for retail, construction, events, and commercial sites. Reliable protection, tailored to the way you operate.',
            'image' => 'front-theme/images/hero-bg.jpg',
            'alt' => 'Security officer in a vehicle, ready to respond',
            'href' => route('services'),
            'cta' => 'View Services',
            'position' => '72% center',
        ],
        [
            'eyebrow' => 'Clients we protect',
            'title' => 'Concierge',
            'lead' => 'Front-of-house security that welcomes visitors, screens arrivals, and keeps access under control at offices, hotels, and commercial buildings.',
            'image' => 'front-theme/images/trk-reception-security-officer.jpg',
            'alt' => 'Female concierge security officer in a TRK uniform at a bright office front desk',
            'href' => route('reception-security-detail'),
            'cta' => 'View Concierge',
            'position' => '58% 18%',
        ],
        [
            'eyebrow' => 'Clients we protect',
            'title' => 'Construction Site',
            'lead' => 'Construction security that protects equipment, materials, and premises from theft, vandalism, and unauthorised access.',
            'image' => 'front-theme/images/trk-construction-site-security-officer.jpg',
            'alt' => 'Construction site security officer in a hard hat at a daylight building site',
            'href' => route('site-security-detail'),
            'cta' => 'View Construction Site',
            'position' => '28% 18%',
        ],
        [
            'eyebrow' => 'Clients we protect',
            'title' => 'Door Supervisors',
            'lead' => 'Licensed door supervisors for crowd control, identity checks, entry management, and venue compliance.',
            'image' => 'front-theme/images/trk-door-supervisor-security.jpg',
            'alt' => 'Door supervisor at a well-lit venue entrance with guests',
            'href' => route('door-security-detail'),
            'cta' => 'View Door Supervisors',
            'position' => '32% 20%',
        ],
        [
            'eyebrow' => 'Clients we protect',
            'title' => 'Retail Security',
            'lead' => 'A calm, visible presence that keeps shoppers, staff, and retailers safe across stores and shopping centres.',
            'image' => 'front-theme/images/trk-shopping-mall-security-officer.jpg',
            'alt' => 'Retail security officer walking through a bright shopping centre',
            'href' => route('shopping-malls-security-detail'),
            'cta' => 'View Retail Security',
            'position' => '62% 16%',
        ],
        [
            'eyebrow' => 'Clients we protect',
            'title' => 'Events Teams',
            'lead' => 'Crowd management, access control, and incident prevention for events of every size.',
            'image' => 'front-theme/images/trk-event-security-officer.jpg',
            'alt' => 'Events team officer managing a crowd at a daytime outdoor event',
            'href' => route('events-security-detail'),
            'cta' => 'View Events Teams',
            'position' => '30% 18%',
        ],
        [
            'eyebrow' => 'Clients we protect',
            'title' => 'Mobile Patrolling',
            'lead' => 'Regular inspections and a rapid response across one site or several locations, with TRK-branded patrol cover.',
            'image' => 'front-theme/images/trk-mobile-patrol-security-officer.jpg',
            'alt' => 'Mobile patrol security officer beside a TRK-branded patrol vehicle',
            'href' => route('mobile-patrolling-security-detail'),
            'cta' => 'View Mobile Patrolling',
            'position' => '42% 30%',
        ],
    ];
@endphp

<section class="home-hero home-hero--slider" aria-roledescription="carousel" aria-label="Home highlights">
    <div class="hero-slider" id="heroSlider">
        @foreach ($heroSlides as $index => $slide)
            <article class="hero-slide{{ $index === 0 ? ' is-active' : '' }}" data-hero-slide="{{ $index }}" aria-hidden="{{ $index === 0 ? 'false' : 'true' }}">
                <img class="home-hero__image" src="{{ asset($slide['image']) }}{{ $index === 0 ? '' : '?v=logo1' }}" alt="{{ $slide['alt'] }}" style="object-position: {{ $slide['position'] }};">
                <div class="home-hero__veil"></div>
                <div class="container">
                    <p class="eyebrow">{{ $slide['eyebrow'] }}</p>
                    @if ($index === 0)
                        <h1>{!! $slide['title_html'] !!}</h1>
                    @else
                        <h2 class="hero-slide__title">{{ $slide['title'] }}</h2>
                    @endif
                    <p class="home-hero__lead">{{ $slide['lead'] }}</p>
                    <div class="hero-actions">
                        <a class="btn-gold" href="{{ route('contact') }}">Request a Quote</a>
                        <a class="btn-ghost" href="{{ $slide['href'] }}">{{ $slide['cta'] }}</a>
                    </div>
                    <ul class="hero-points">
                        <li><strong>SIA licensed</strong><span>Trained, professional officers</span></li>
                        <li><strong>24/7 cover</strong><span>Available every day of the year</span></li>
                        <li><strong>Nation Wide</strong><span>Protection where you need it</span></li>
                    </ul>
                </div>
            </article>
        @endforeach
    </div>
    <div class="hero-slider__ui">
        <button class="hero-slider__arrow" type="button" data-hero-prev aria-label="Previous slide">
            <i class="fa fa-chevron-left" aria-hidden="true"></i>
        </button>
        <div class="hero-slider__dots" role="tablist" aria-label="Hero slides">
            @foreach ($heroSlides as $index => $slide)
                <button class="hero-slider__dot{{ $index === 0 ? ' is-active' : '' }}" type="button" role="tab" aria-selected="{{ $index === 0 ? 'true' : 'false' }}" aria-label="{{ $slide['title'] }}" data-hero-dot="{{ $index }}"></button>
            @endforeach
        </div>
        <button class="hero-slider__arrow" type="button" data-hero-next aria-label="Next slide">
            <i class="fa fa-chevron-right" aria-hidden="true"></i>
        </button>
    </div>
</section>

<div class="container">
    <div class="stat-grid">
        <div class="stat reveal-on-scroll">
            <strong data-count="24" data-suffix="/7">0</strong>
            <span>Response-ready cover</span>
        </div>
        <div class="stat reveal-on-scroll">
            <strong data-count="6">0</strong>
            <span>Core security services</span>
        </div>
        <div class="stat reveal-on-scroll">
            <strong data-count="365">0</strong>
            <span>Days of availability</span>
        </div>
        <div class="stat reveal-on-scroll">
            <strong>UK</strong>
            <span>Nationwide coverage</span>
        </div>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="section-head reveal-on-scroll">
            <p class="eyebrow">Services</p>
            <h2>Security shaped around your site</h2>
            <p>From a front desk to a live event, each service is delivered by trained officers with clear protocols and a visible, professional presence.</p>
        </div>
        <div class="service-grid">
            <a class="service-card reveal-on-scroll" href="{{ route('reception-security-detail') }}">
                <img src="{{ asset('front-theme/images/trk-reception-security-officer.jpg') }}?v=logo1" alt="Female reception security officer in a TRK uniform at a bright office front desk">
                <div class="service-card__body">
                    <h3>Concierge</h3>
                    <p>Front-of-house security that welcomes visitors while keeping access under control.</p>
                    <span>Read more</span>
                </div>
            </a>
            <a class="service-card reveal-on-scroll" href="{{ route('site-security-detail') }}">
                <img src="{{ asset('front-theme/images/trk-construction-site-security-officer.jpg') }}?v=logo1" alt="Construction site security officer in a hard hat at a daylight building site">
                <div class="service-card__body">
                    <h3>Construction Site</h3>
                    <p>Protect equipment, materials, and premises from theft and unauthorised access.</p>
                    <span>Read more</span>
                </div>
            </a>
            <a class="service-card reveal-on-scroll" href="{{ route('door-security-detail') }}">
                <img src="{{ asset('front-theme/images/trk-door-supervisor-security.jpg') }}?v=logo1" alt="Door supervisor at a well-lit venue entrance with guests">
                <div class="service-card__body">
                    <h3>Door Supervisors</h3>
                    <p>Licensed door supervisors for crowd control, entry, and venue compliance.</p>
                    <span>Read more</span>
                </div>
            </a>
            <a class="service-card reveal-on-scroll" href="{{ route('shopping-malls-security-detail') }}">
                <img src="{{ asset('front-theme/images/trk-shopping-mall-security-officer.jpg') }}?v=logo1" alt="Shopping mall security officer walking through a bright shopping centre">
                <div class="service-card__body">
                    <h3>Retail Security</h3>
                    <p>A calm, visible presence that keeps shoppers, staff, and retailers safe.</p>
                    <span>Read more</span>
                </div>
            </a>
            <a class="service-card reveal-on-scroll" href="{{ route('events-security-detail') }}">
                <img src="{{ asset('front-theme/images/trk-event-security-officer.jpg') }}?v=logo1" alt="Event security officer managing a crowd at a daytime outdoor event">
                <div class="service-card__body">
                    <h3>Events Teams</h3>
                    <p>Crowd management, access control, and incident prevention for events of every size.</p>
                    <span>Read more</span>
                </div>
            </a>
            <a class="service-card reveal-on-scroll" href="{{ route('mobile-patrolling-security-detail') }}">
                <img src="{{ asset('front-theme/images/trk-mobile-patrol-security-officer.jpg') }}?v=logo1" alt="Mobile patrol security officer beside a TRK-branded patrol vehicle in a daylight industrial yard">
                <div class="service-card__body">
                    <h3>Mobile Patrolling</h3>
                    <p>Regular inspections and a rapid response across one site or several locations.</p>
                    <span>Read more</span>
                </div>
            </a>
        </div>
    </div>
</section>

<section class="section band">
    <div class="container">
        <div class="about-feature reveal-on-scroll">
            <div class="about-feature__copy">
                <p class="eyebrow">About {{ config('app.name') }}</p>
                <h2>Licensed officers who protect the way your site actually runs</h2>
                <p class="lede">
                    TRK Protectors places professional security guards with shops, offices, construction sites, and commercial properties across the UK. Cover is available 24 hours a day, including nights, weekends, and bank holidays.
                </p>
                <ul class="about-points">
                    <li><strong>SIA-Licensed Teams</strong><span>Static guards, mobile patrols, and event officers briefed for the site.</span></li>
                    <li><strong>Vetted Before Deployment</strong><span>Clear DBS and Vetted Staff</span></li>
                    <li><strong>A Proactive Brief</strong><span>The aim is to deter problems early and keep people, property, and operations moving.</span></li>
                </ul>
                <div class="hero-actions">
                    <a class="btn-ink" href="{{ route('about') }}">About the company</a>
                    <a class="btn-gold" href="{{ route('contact') }}">Talk to the team</a>
                </div>
            </div>
            <div class="about-feature__media">
                <img src="{{ asset('front-theme/images/trk-protectors-security-officer-lobby.jpg') }}?v=logo2" alt="TRK Protectors security officer in a navy blazer in a modern UK office lobby">
                <div class="about-feature__note">
                    <strong>Clear DBS</strong>
                    <span>BS7858 vetted officers</span>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head center reveal-on-scroll">
            <p class="eyebrow">Why clients stay</p>
            <h2>A standard you can brief with confidence</h2>
        </div>
        <div class="feature-grid">
            <article class="feature-card reveal-on-scroll">
                <i class="fa fa-shield" aria-hidden="true"></i>
                <h3>First Class Service</h3>
                <p>Officers who represent your site with a professional, consistent presence.</p>
            </article>
            <article class="feature-card reveal-on-scroll">
                <i class="fa fa-clock-o" aria-hidden="true"></i>
                <h3>24/7/365</h3>
                <p>Cover that does not clock off when the building does.</p>
            </article>
            <article class="feature-card reveal-on-scroll">
                <i class="fa fa-user-secret" aria-hidden="true"></i>
                <h3>Health &amp; Safety</h3>
                <p>Working practices aligned with the standards your site already expects.</p>
            </article>
            <article class="feature-card reveal-on-scroll">
                <i class="fa fa-check-circle" aria-hidden="true"></i>
                <h3>Vetted Staff</h3>
                <p>Clear DBS and BS7858 screening before anyone is deployed.</p>
            </article>
            <article class="feature-card reveal-on-scroll">
                <i class="fa fa-star" aria-hidden="true"></i>
                <h3>Experienced Teams</h3>
                <p>People who have worked doors, sites, malls, and live events.</p>
            </article>
            <article class="feature-card reveal-on-scroll">
                <i class="fa fa-line-chart" aria-hidden="true"></i>
                <h3>Fair, Clear Rates</h3>
                <p>Competitive pricing without thinning out the quality of the cover.</p>
            </article>
            <article class="feature-card reveal-on-scroll">
                <i class="fa fa-globe" aria-hidden="true"></i>
                <h3>UK-Wide Coverage</h3>
                <p>One partner for locations across the United Kingdom.</p>
            </article>
            <article class="feature-card reveal-on-scroll">
                <i class="fa fa-puzzle-piece" aria-hidden="true"></i>
                <h3>Tailored Plans</h3>
                <p>Assignments shaped to the site, the hours, and the risk.</p>
            </article>
        </div>
    </div>
</section>

<section class="section band-navy">
    <div class="container">
        <div class="section-head reveal-on-scroll">
            <p class="eyebrow">How it works</p>
            <h2>From first call to officers on site</h2>
        </div>
        <div class="steps">
            <article class="step-card reveal-on-scroll">
                <em>01</em>
                <h3>Tell us the brief</h3>
                <p>Share the site, the hours, and what a good shift looks like for you.</p>
            </article>
            <article class="step-card reveal-on-scroll">
                <em>02</em>
                <h3>We shape the cover</h3>
                <p>A practical plan covering access, patrols, and how incidents are handled.</p>
            </article>
            <article class="step-card reveal-on-scroll">
                <em>03</em>
                <h3>The team is deployed</h3>
                <p>Vetted, licensed officers arrive ready to protect people, property, and reputation.</p>
            </article>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head center reveal-on-scroll">
            <p class="eyebrow">Standards</p>
            <h2>Pioneers in comprehensive security</h2>
            <p>Security is a priority for any business establishing a presence. TRK Protectors delivers professional cover so teams can focus on the work in front of them.</p>
        </div>
        <div class="logo-row reveal-on-scroll">
            @foreach ($certificates as $certificate)
                <img src="{{ asset('storage/certificates/' . $certificate->logo) }}?v={{ env('APP_VERSION') }}" alt="Accreditation">
            @endforeach
        </div>
    </div>
</section>

<section class="section" style="padding-top: 0;">
    <div class="container">
        <div class="cta-band reveal-on-scroll">
            <div>
                <h2>Ready for a security partner you can brief once?</h2>
                <p>Tell us about the site. We’ll come back with a clear, practical proposal.</p>
            </div>
            <div class="hero-actions">
                <a class="btn-gold" href="{{ route('contact') }}#contact_form_section">Make an inquiry</a>
                <a class="btn-ghost" href="{{ route('security_agency_recruitment_form.create') }}">Join the team</a>
            </div>
        </div>
    </div>
</section>
@endsection
