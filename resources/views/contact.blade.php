@extends('layouts.app')

@section('title', 'Contact TRK Protectors | Get Professional Security Services in the UK')
@section('meta_description', 'Contact TRK Protectors today for reliable and professional security services across the UK. Get in touch for event security, door supervisors, mobile patrols, reception security, and construction site protection. Request a free consultation or security quote now.')

@section('content')
@include('layouts.page-banner', [
    'title' => 'Contact',
    'lead' => 'Available 24/7. Tell us about the site and we will come back with a clear next step.',
    'image' => asset('front-theme/images/trk-contact-security-reception.jpg') . '?v=faces2',
    'alt' => 'Security officer assisting a visitor at a reception desk',
    'crumb' => 'Contact',
])

<section class="page-section" id="contact_info_section">
    <div class="container">
        <div class="contact-layout" id="contact_form_section">
            <aside class="contact-card">
                <p class="eyebrow">Reach the team</p>
                <h2>Contact 24/7</h2>
                <p>Call, email, or send the form. We will pick up the brief and respond with the cover that fits.</p>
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
                <a href="{{ route('services') }}">
                    <i class="fa fa-shield" aria-hidden="true"></i>
                    <span>View the services we provide</span>
                </a>
            </aside>

            <div class="contact-panel">
                <div class="section-head">
                    <h2>Send us a message</h2>
                    <p>Share the site, the hours, and how we can help.</p>
                </div>
                <form id="contact_form">
                    @csrf
                    <div class="contact_form-container">
                        <div>
                            <div>
                                <input type="text" id="full_name" name="name" placeholder="Your Full Name" />
                            </div>
                            <div>
                                <input type="email" name="email" placeholder="Your Email" />
                            </div>
                            <div>
                                <input type="text" name="company_name" placeholder="Your Company Name" />
                            </div>
                            <div>
                                <input type="text" name="phone" placeholder="Your Phone Number" />
                            </div>
                            <div>
                                <input type="text" name="message" id="message" placeholder="Your Message" class="message_input" />
                            </div>
                            <div class="mt-3 mb-2">
                                <div class="g-recaptcha" data-sitekey="{{ env('RECAPTCHA_SITE_KEY') }}"></div>
                            </div>
                            <div class="btn-box">
                                <button type="submit">Send</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<script>
    $(document).ready(function() {
        const contactInfoSection = document.getElementById('contact_info_section');
        if (contactInfoSection) {
            contactInfoSection.scrollIntoView({ behavior: 'smooth' });
            setTimeout(function() {
                document.getElementById('full_name').focus();
            }, 800);
        }

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $('#contact_form').on('submit', function(e) {
            e.preventDefault();

            var formData = new FormData(this);

            $.ajax({
                type: "POST",
                url: "{{ route('contact.add') }}",
                dataType: 'json',
                data: formData,
                processData: false,
                contentType: false,
                success: function(data) {
                    if (data.status === 'success') {
                        Swal.fire({
                            icon: 'success',
                            title: 'Success',
                            text: data.msg,
                            confirmButtonText: 'OK'
                        }).then(function() {
                            window.location.href = "{{ route('home') }}";
                        });
                    } else {
                        toastr.error('Oops, Error: ' + data.msg);
                    }
                },
                error: function(request, status, error) {
                    $("#loading").hide();

                    if(request.status === 422) {
                        var errors = request.responseJSON.errors;
                        console.log(errors);
                        $.each(errors, function(key, value) {
                            toastr.error(value[0]);
                            $('#' + key).focus();
                            return false;
                        });
                    } else {
                        toastr.error('Oops, Error: ' + request.responseText + ' :(');
                    }
                }
            });
        });
    });
</script>
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
@endsection
