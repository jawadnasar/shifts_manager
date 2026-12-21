<section class="page-banner">
    <img class="page-banner__image" src="{{ $image }}" alt="{{ $alt ?? $title }}">
    <div class="page-banner__veil"></div>
    <div class="container">
        <p class="eyebrow">{{ $eyebrow ?? config('app.name') }}</p>
        <h1>{{ $title }}</h1>
        @if (!empty($lead))
            <p>{{ $lead }}</p>
        @endif
        <nav class="crumbs" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">Home</a>
            <span aria-hidden="true">/</span>
            <span>{{ $crumb ?? $title }}</span>
        </nav>
    </div>
</section>
