<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <script>
            if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                document.documentElement.classList.add('motion-on');
            }
        </script>
        <noscript>
            <style>
                .reveal, .reveal-on-scroll, .motion-item { opacity: 1 !important; transform: none !important; }
            </style>
        </noscript>
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <link rel="stylesheet" type="text/css" href="{{ asset('front-theme/css/bootstrap.css') }}" />
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700&family=Outfit:wght@500;600;700;800&display=swap" rel="stylesheet">
        <link href="{{ asset('front-theme/css/font-awesome.min.css') }}" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <link href="{{ asset('front-theme/css/redesign.css') }}?v=env1" rel="stylesheet" />
    </head>
    <body class="site-body auth-body auth-page">
        @include('layouts.header')

        <div class="auth-shell">
            <aside class="auth-aside">
                <p class="eyebrow">{{ config('app.name') }}</p>
                <h1>Secure access for the team.</h1>
                <p>Sign in to manage operations. The public site stays available for clients, reviews, and careers.</p>
            </aside>
            <div class="auth-main">
                <a class="auth-brand" href="{{ route('home') }}">
                    <img src="{{ asset('front-theme/images/main_logo.png') }}" alt="{{ config('app.name') }}">
                    <strong>{{ config('app.name') }}</strong>
                </a>
                <div class="auth-card">
                    {{ $slot }}
                </div>
            </div>
        </div>

        @include('layouts.footer')
        <script src="{{ asset('front-theme/js/custom.js') }}?v=motion1" onerror="document.documentElement.classList.remove('motion-on')"></script>
    </body>
</html>
