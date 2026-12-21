@extends('layouts.app')

@section('content')

@section('title', 'Recruitment') <!-- Set the title for this page -->
@include('layouts.page-banner', [
    'title' => 'Recruitment',
    'lead' => 'Your application details.',
    'image' => asset('front-theme/images/trk-security-careers-officer.jpg') . '?v=faces2',
    'alt' => 'Security officer ready for a shift outside a UK workplace',
    'crumb' => 'Recruitment',
])

<section class="about_section layout_padding">
    <div class="container">
        <div class="row">
            <div class="col-12 mb-5">

            </div>
        </div>
    </div>
</section>

@endsection
