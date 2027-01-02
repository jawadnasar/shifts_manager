@extends('layouts.app')

@section('title', 'Our Security Services | TRK Protectors UK')
@section('meta_description', 'Discover professional security services from TRK Protectors, including Events Teams, Door Supervisors, mobile patrols, Retail Security, Concierge, and construction site protection. Trusted, SIA-licensed security solutions tailored for businesses across the UK.')

@section('content')
@include('layouts.page-banner', [
    'title' => 'Our services',
    'lead' => 'A full range of professional security services, tailored to the protection your site actually needs.',
    'image' => asset('front-theme/images/trk-security-services-team.jpg') . '?v=logo1',
    'alt' => 'Team of professional security officers in a bright commercial lobby',
    'crumb' => 'Services',
])

<section class="page-section">
    <div class="container">
        <article class="service-row reveal-on-scroll">
            <img src="{{ asset('front-theme/images/trk-reception-security-officer.jpg') }}?v=logo1" alt="Female reception security officer in a TRK uniform at a bright office front desk">
            <div>
                <h2>Concierge</h2>
                <p>Reception security is the first line of defence for your premises. Our team manages visitor access, screens entrants, and keeps visitor logs while holding a welcoming presence. Entry points are monitored and incidents are met with a rapid response.</p>
                <a class="btn-ink" href="{{ route('reception-security-detail') }}">Learn more</a>
            </div>
        </article>

        <article class="service-row reveal-on-scroll">
            <img src="{{ asset('front-theme/images/trk-construction-site-security-officer.jpg') }}?v=logo1" alt="Construction site security officer at a daylight UK building site">
            <div>
                <h2>Construction Site</h2>
                <p>Construction site security protects projects from theft, vandalism, and unauthorised access. Officers monitor the site, support health and safety compliance, and carry out access control, perimeter checks, and incident response.</p>
                <a class="btn-ink" href="{{ route('site-security-detail') }}">Learn more</a>
            </div>
        </article>

        <article class="service-row reveal-on-scroll">
            <img src="{{ asset('front-theme/images/trk-door-supervisor-security.jpg') }}?v=logo1" alt="Door supervisor at a well-lit venue entrance">
            <div>
                <h2>Door Supervisors</h2>
                <p>Door security keeps entry points controlled. Officers monitor entrances, verify identities, and manage access efficiently, with a visible presence that deters unauthorised entry and protects staff, visitors, and property.</p>
                <a class="btn-ink" href="{{ route('door-security-detail') }}">Learn more</a>
            </div>
        </article>

        <article class="service-row reveal-on-scroll">
            <img src="{{ asset('front-theme/images/trk-event-security-officer.jpg') }}?v=logo1" alt="Event security officer at a daytime outdoor event">
            <div>
                <h2>Events Teams</h2>
                <p>Event security covers crowd control, access points, and emergency situations. The team monitors risk and responds quickly so guests stay safe and the occasion can run as planned.</p>
                <a class="btn-ink" href="{{ route('events-security-detail') }}">Learn more</a>
            </div>
        </article>

        <article class="service-row reveal-on-scroll">
            <img src="{{ asset('front-theme/images/trk-mobile-patrol-security-officer.jpg') }}?v=logo1" alt="Mobile patrol security officer beside a TRK-branded patrol vehicle in a daylight industrial yard">
            <div>
                <h2>Mobile Patrolling</h2>
                <p>Mobile patrols keep property secure across one location or several. Officers complete regular checks, watch for suspicious activity, and respond quickly from the perimeter to the interior.</p>
                <a class="btn-ink" href="{{ route('mobile-patrolling-security-detail') }}">Learn more</a>
            </div>
        </article>

        <article class="service-row reveal-on-scroll">
            <img src="{{ asset('front-theme/images/trk-shopping-mall-security-officer.jpg') }}?v=logo1" alt="Shopping mall security officer in a bright shopping centre">
            <div>
                <h2>Retail Security</h2>
                <p>Shopping mall security keeps a safe, welcoming environment for shoppers, retailers, and staff. Officers monitor entrances, patrol common areas, manage crowds, and help prevent theft and anti-social behaviour.</p>
                <a class="btn-ink" href="{{ route('shopping-malls-security-detail') }}">Learn more</a>
            </div>
        </article>
    </div>
</section>
@endsection
