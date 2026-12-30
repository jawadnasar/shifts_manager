@extends('layouts.app')

@section('title', 'TRK Protectors | Professional Security Services Across the UK')
@section('meta_description', 'TRK Protectors is a UK-based security company providing professional event security, door supervisors, mobile patrols, shopping mall security, reception security, construction site security, and tailored protection services. Reliable, trained, and trusted security solutions across the UK.')

@section('content')
<section class="home-hero">
    <img class="home-hero__image" src="{{ asset('front-theme/images/hero-bg.jpg') }}" alt="Security officer in a vehicle, ready to respond">
    <div class="home-hero__veil"></div>
    <div class="container">
        <p class="eyebrow reveal">United Kingdom · Professional security</p>
        <h1 class="reveal reveal-delay-1">Protect your business <span>with expert security.</span></h1>
        <p class="home-hero__lead reveal reveal-delay-2">
            Dedicated, SIA-licensed teams for retail, construction, events, and commercial sites. Reliable protection, tailored to the way you operate.
        </p>
        <div class="hero-actions reveal reveal-delay-3">
            <a class="btn-gold" href="{{ route('contact') }}">Request a Quote</a>
            <a class="btn-ghost" href="{{ route('services') }}">View Services</a>
        </div>
        <ul class="hero-points reveal">
            <li><strong>SIA licensed</strong><span>Trained, professional officers</span></li>
            <li><strong>24/7 cover</strong><span>Available every day of the year</span></li>
            <li><strong>UK wide</strong><span>Protection where you need it</span></li>
        </ul>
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
                <img src="{{ asset('front-theme/images/trk-reception-security-officer.jpg') }}?v=env1" alt="Reception security officer at a bright office front desk">
                <div class="service-card__body">
                    <h3>Concierge</h3>
                    <p>Front-of-house security that welcomes visitors while keeping access under control.</p>
                    <span>Read more</span>
                </div>
            </a>
            <a class="service-card reveal-on-scroll" href="{{ route('site-security-detail') }}">
                <img src="{{ asset('front-theme/images/trk-construction-site-security-officer.jpg') }}?v=env1" alt="Construction site security officer in a hard hat at a daylight building site">
                <div class="service-card__body">
                    <h3>Construction Site</h3>
                    <p>Protect equipment, materials, and premises from theft and unauthorised access.</p>
                    <span>Read more</span>
                </div>
            </a>
            <a class="service-card reveal-on-scroll" href="{{ route('door-security-detail') }}">
                <img src="{{ asset('front-theme/images/trk-door-supervisor-security.jpg') }}?v=env1" alt="Door supervisor at a well-lit venue entrance with guests">
                <div class="service-card__body">
                    <h3>Door Supervisor</h3>
                    <p>Licensed door supervisors for crowd control, entry, and venue compliance.</p>
                    <span>Read more</span>
                </div>
            </a>
            <a class="service-card reveal-on-scroll" href="{{ route('shopping-malls-security-detail') }}">
                <img src="{{ asset('front-theme/images/trk-shopping-mall-security-officer.jpg') }}?v=env1" alt="Shopping mall security officer walking through a bright shopping centre">
                <div class="service-card__body">
                    <h3>Shopping Malls</h3>
                    <p>A calm, visible presence that keeps shoppers, staff, and retailers safe.</p>
                    <span>Read more</span>
                </div>
            </a>
            <a class="service-card reveal-on-scroll" href="{{ route('events-security-detail') }}">
                <img src="{{ asset('front-theme/images/trk-event-security-officer.jpg') }}?v=env1" alt="Event security officer managing a crowd at a daytime outdoor event">
                <div class="service-card__body">
                    <h3>Event Security</h3>
                    <p>Crowd management, access control, and incident prevention for events of every size.</p>
                    <span>Read more</span>
                </div>
            </a>
            <a class="service-card reveal-on-scroll" href="{{ route('mobile-patrolling-security-detail') }}">
                <img src="{{ asset('front-theme/images/trk-mobile-patrol-security-officer.jpg') }}?v=env1" alt="Mobile patrol security officer beside a patrol vehicle in a daylight industrial yard">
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
                    <li><strong>SIA-licensed teams</strong><span>Static guards, mobile patrols, and event officers briefed for the site.</span></li>
                    <li><strong>Vetted before deployment</strong><span>Clear DBS and BS7858 checks before anyone starts a shift.</span></li>
                    <li><strong>A proactive brief</strong><span>The aim is to deter problems early and keep people, property, and operations moving.</span></li>
                </ul>
                <div class="hero-actions">
                    <a class="btn-ink" href="{{ route('about') }}">About the company</a>
                    <a class="btn-gold" href="{{ route('contact') }}">Talk to the team</a>
                </div>
            </div>
            <div class="about-feature__media">
                <img src="{{ asset('front-theme/images/trk-protectors-security-officer-lobby.jpg') }}?v=faces2" alt="TRK Protectors security officer in a modern UK office lobby">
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
                <h3>First class service</h3>
                <p>Officers who represent your site with a professional, consistent presence.</p>
            </article>
            <article class="feature-card reveal-on-scroll">
                <i class="fa fa-clock-o" aria-hidden="true"></i>
                <h3>24/7/365</h3>
                <p>Cover that does not clock off when the building does.</p>
            </article>
            <article class="feature-card reveal-on-scroll">
                <i class="fa fa-user-secret" aria-hidden="true"></i>
                <h3>Health &amp; safety</h3>
                <p>Working practices aligned with the standards your site already expects.</p>
            </article>
            <article class="feature-card reveal-on-scroll">
                <i class="fa fa-check-circle" aria-hidden="true"></i>
                <h3>Vetted staff</h3>
                <p>Clear DBS and BS7858 screening before anyone is deployed.</p>
            </article>
            <article class="feature-card reveal-on-scroll">
                <i class="fa fa-star" aria-hidden="true"></i>
                <h3>Experienced teams</h3>
                <p>People who have worked doors, sites, malls, and live events.</p>
            </article>
            <article class="feature-card reveal-on-scroll">
                <i class="fa fa-line-chart" aria-hidden="true"></i>
                <h3>Fair, clear rates</h3>
                <p>Competitive pricing without thinning out the quality of the cover.</p>
            </article>
            <article class="feature-card reveal-on-scroll">
                <i class="fa fa-globe" aria-hidden="true"></i>
                <h3>UK-wide coverage</h3>
                <p>One partner for locations across the United Kingdom.</p>
            </article>
            <article class="feature-card reveal-on-scroll">
                <i class="fa fa-puzzle-piece" aria-hidden="true"></i>
                <h3>Tailored plans</h3>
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
