@extends('layouts.app')

@section('title', 'Thank You')

@section('content')
@include('layouts.page-banner', [
    'title' => 'Thank you',
    'lead' => 'Your application has been received.',
    'image' => asset('front-theme/images/trk-security-careers-officer.jpg') . '?v=faces2',
    'alt' => 'Security officer ready for a shift outside a UK workplace',
    'crumb' => 'Thank you',
])

<section class="page-section">
    <div class="container">
        <div class="article-wrap thank-you-panel" style="text-align:center;max-width:720px;margin:0 auto;">
            <i class="fa fa-check-circle" style="font-size:64px;color:#b0893e;" aria-hidden="true"></i>
            <h2 style="margin-top:16px;">Thank you for your application</h2>
            <p>Your application has been successfully submitted. We will get back to you soon.</p>
            <a class="btn-ink" href="{{ route('home') }}">Back to home</a>
        </div>
    </div>
</section>
@endsection
