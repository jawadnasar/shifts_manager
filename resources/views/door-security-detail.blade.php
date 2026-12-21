
@extends('layouts.app')

@section('content')

@section('title', 'Door Security Services | TRK Protectors UK')

@section('meta_description', 'Protect your premises with TRK Protectors’ professional door security services. Our UK-based, SIA-licensed door supervisors manage access control, entry screening, and crowd safety for clubs, offices, events, and commercial properties.')
@include('layouts.page-banner', [
    'title' => 'Door security',
    'lead' => 'Licensed door supervisors for controlled entry, crowd safety, and a calm venue.',
    'image' => asset('front-theme/images/trk-door-supervisor-security-banner.jpg') . '?v=faces2',
    'alt' => 'Door supervisor standing at a venue entrance at night',
    'crumb' => 'Door security',
])
<div class="container page-section">
<div class="article-wrap">

    <div class="row">
            <div class="col-12">
                <h2 class="mb-3"><b>Securing Your World: The Power of TRK Protectors’ Door Security Solutions</b></h2>
                <p>
                In an era where security is paramount, ensuring the safety of your home or business is of utmost importance. One crucial aspect of this safety net is the protection offered by robust door security systems. When it comes to fortifying your entryways, TRK Protectors stands out as a reliable and innovative solution provider. Let’s delve into the world of door security and explore why TRK Protectors should be your top choice.
                </p>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <h3 class="mt-4"><b>Cutting-Edge Technology for Ultimate Protection</b></h3>
                <p>
                TRK Protectors takes pride in its commitment to integrating cutting-edge technology into its door security solutions. Whether you’re looking for residential security or commercial protection, their range of offerings caters to diverse needs. From smart locks that enable keyless entry to advanced biometric systems that recognize only authorized individuals, TRK Protectors understands that security technology is ever-evolving, and they strive to stay ahead of the curve.
                </p>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <h3 class="mt-4"><b>Tailored Solutions for Every Requirement</b></h3>
                <p>
                No two security needs are exactly alike, which is why TRK Protectors emphasizes providing tailored solutions. Whether you require a comprehensive access control system for a business or a smart lock with remote monitoring for your home, TRK Protectors’ solutions can be customized to fit your specific requirements. This personalized approach ensures that you get the security features you need without paying for unnecessary extras.
                </p>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <h3 class="mt-4"><b>Reliability and Trustworthiness</b></h3>
                <p>
                When it comes to door security, reliability is non-negotiable. You need a system that works flawlessly every time, giving you peace of mind whether you’re at home or away. TRK Protectors understands this need and has built a reputation for offering products that are not only technologically advanced but also reliable and durable. Their systems are designed to withstand the test of time and the challenges of real-world usage.
                </p>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <h3 class="mt-4"><b>User-Friendly Interfaces for Seamless Control</b></h3>
                <p>
                In an era dominated by smartphones and smart devices, convenience is key. TRK Protectors’ door security solutions often come equipped with user-friendly interfaces, allowing you to control and monitor your security systems with ease. Whether it’s locking and unlocking your doors remotely, receiving real-time alerts, or granting access to guests, these interfaces put the power of security in the palm of your hand.
                </p>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <h3 class="mt-4"><b>Expert Support for Your Peace of Mind</b></h3>
                <p>
                  A comprehensive security solution is only as good as the support that backs it. TRK Protectors prides itself on offering expert customer support to guide you through the installation process, address any concerns, and ensure that your security system operates seamlessly. With TRK Protectors, you’re not just buying a product – you’re investing in a partnership that prioritizes your safety.

                  In a world where security challenges are constantly evolving, TRK Protectors remains a steadfast guardian of your entryways. Their commitment to innovation, customization, reliability, user-friendliness, and expert support makes them a standout choice for all your door security needs. Choose TRK Protectors and take the first step towards securing your world with confidence.
                </p>
               
            </div>
        </div>


        <!-- Leave A Reply Section -->
        <section class="reply_section layout_padding mt-5" style="background-color: #f0f0f0;">
  <div class="container">
    <div class="heading_container heading_center mb-2">
      <h2>
        Leave a Reply
      </h2>
    </div>
    <div class="">
      <div class="row">
        <div class="col-md-7 mx-auto">
        <form id="contact_form">
            @csrf
            <div class="reply_form-container">
              <div>
                <div>
                  <input type="text" placeholder="Your Full Name" name="name" class="form-control mb-3" />
                </div>
                <div>
                  <input type="email" placeholder="Your Email (Optional)" name="email" class="form-control mb-3" />
                </div>
                <div>
                <div>
                  <input type="text" placeholder="Your Phone" name="phone" class="form-control mb-3" />
                </div>
                  <textarea rows="5" placeholder="Your Comment" name="message" class="form-control mb-3"></textarea>
                </div>
                <div class="btn-box text-center">
                  <button type="submit" class="btn btn-primary">
                    Submit
                  </button>
                </div>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>
</div>
</div>

<script>
    $(document).ready(function() {
    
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
                        console.log(errors); // Debugging: log errors to console
                        $.each(errors, function(key, value) {
                            toastr.error(value[0]); // Display the first validation message
                            $('#' + key).focus();
                            return false; // Focus on the first error field and break the loop
                        });
                    } else {
                        toastr.error('Oops, Error: ' + request.responseText + ' :(');
                    }
                }
            });
        });
    });
</script>
  @endsection
