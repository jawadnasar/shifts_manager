@extends('layouts.app')

@section('title', 'About TRK Protectors | Trusted UK Security Specialists')
@section('meta_description', 'Learn more about TRK Protectors, a trusted UK-based security company committed to delivering professional event security, door supervision, mobile patrols, site protection, and corporate security services. Our trained and SIA-licensed team ensures safety, reliability, and excellence across the UK.')

@section('content')
@include('layouts.page-banner', [
    'title' => 'About us',
    'lead' => 'A UK private security company built around reliability, licensed officers, and a client-first brief.',
    'image' => asset('front-theme/images/trk-about-uk-security-officer.jpg') . '?v=faces2',
    'alt' => 'Black male security officer outside a UK office building at dusk',
    'crumb' => 'About',
])

<section class="page-section">
    <div class="container">
        <div class="split">
            <div class="prose-narrow" style="margin:0;">
                <p class="eyebrow">Who we are</p>
                <h2>Welcome to {{ config('app.company.name') ?: config('app.name') }}</h2>
                <p>At {{ config('app.company.name') ?: config('app.name') }}, we take pride in being a premier private security company serving the UK. We provide security solutions tailored to the site, the people, and the hours that matter.</p>
                <h3>Our mission</h3>
                <p>To be the trusted protectors of your safety, assets, and reputation. We deliver uncompromising security so you can focus on what matters most.</p>
                <h3>Why choose {{ config('app.company.name') ?: config('app.name') }}?</h3>
                <p><strong>Expertise.</strong> Our team comprises licensed security professionals with practical experience. We invest in training so the standard stays current.</p>
                <p><strong>Comprehensive solutions.</strong> Whether you need cover for a business, an event, or a personal requirement, the plan is built around that brief.</p>
                <p><strong>Reliability.</strong> You can expect vigilance, a proactive approach, and a response when something changes on site.</p>
                <p><strong>Client-centric approach.</strong> We build the assignment around the client’s operation, not a generic template.</p>
            </div>
            <div class="split__media">
                <img src="{{ asset('front-theme/images/trk-protectors-security-officer-lobby.jpg') }}?v=logo2" alt="TRK Protectors security officer in a navy blazer in a modern UK office lobby">
            </div>
        </div>
    </div>
</section>

<section class="section band">
    <div class="container">
        <div class="section-head center">
            <p class="eyebrow">What we cover</p>
            <h2>Services that sit behind the brief</h2>
        </div>
        <div class="feature-grid">
            <article class="feature-card">
                <i class="fa fa-user" aria-hidden="true"></i>
                <h3>Manned security</h3>
                <p>Trained officers who stay alert and handle situations with professionalism.</p>
            </article>
            <article class="feature-card">
                <i class="fa fa-ticket" aria-hidden="true"></i>
                <h3>Events Teams</h3>
                <p>Safe, smooth events, from smaller gatherings to larger functions.</p>
            </article>
            <article class="feature-card">
                <i class="fa fa-video-camera" aria-hidden="true"></i>
                <h3>CCTV surveillance</h3>
                <p>Monitoring that helps deter threats and supports a clear picture of the site.</p>
            </article>
            <article class="feature-card">
                <i class="fa fa-key" aria-hidden="true"></i>
                <h3>Key holding &amp; alarm response</h3>
                <p>Support when an alarm sounds and the premises need a prompt attendance.</p>
            </article>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="cta-band">
            <div>
                <h2>Safeguarding your world with security expertise</h2>
                <p>Get in touch and let’s design a security strategy that fits the way you operate.</p>
            </div>
            <div class="hero-actions">
                <a class="btn-gold" href="{{ route('contact') }}">Get in touch</a>
                <a class="btn-ghost" href="{{ route('services') }}">Learn more</a>
            </div>
        </div>
    </div>
</section>
@endsection
