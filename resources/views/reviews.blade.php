@extends('layouts.app')

@section('body_class', 'reviews-page')
@section('content')
@section('title', 'Customer Reviews | TRK Protectors')
@section('meta_description',
    'Read and submit reviews for TRK Protectors security services. Filter customer reviews by
    star rating and see the most relevant feedback first.')

    @include('layouts.page-banner', [
        'title' => 'Customer reviews',
        'lead' => 'See what clients say, filter by rating, and leave your own experience.',
        'image' => asset('front-theme/images/trk-security-supervisor-client-review.jpg') . '?v=faces2',
        'alt' => 'Security supervisor reviewing a client site on a tablet',
        'crumb' => 'Reviews',
    ])

    <div class="container page-section" id="reviews_section">
        <div class="row gx-4">
            <aside class="col-lg-4 col-md-5 mb-4" id="reviewsSidebar">
                <div class="card sticky-top" style="top:80px">
                    <div class="card-body">
                        <div class="review-summary mb-3 text-center">
                            <div class="display-4 mb-0">{{ $averageRating }}</div>
                            <div class="mb-1">
                                @for ($i = 1; $i <= 5; $i++)
                                    <i
                                        class="fa fa-star{{ $i <= round($averageRating) ? ' text-warning' : ' text-secondary' }}"></i>
                                @endfor
                            </div>
                            <div class="text-muted mb-2">Average rating</div>
                            <div class="h5 mb-0">{{ $totalReviews }} reviews</div>
                        </div>

                        <div class="rating-distribution mb-3">
                            @foreach (range(5, 1) as $star)
                                <div class="mb-2">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <div><strong>{{ $star }} star</strong> <span
                                                class="text-muted">({{ $counts[$star] ?? 0 }})</span></div>
                                        <div class="text-muted small">
                                            {{ $totalReviews ? round((($counts[$star] ?? 0) / $totalReviews) * 100) : 0 }}%
                                        </div>
                                    </div>
                                    <div class="progress" style="height:8px">
                                        <div class="progress-bar bg-info" role="progressbar"
                                            data-percent="{{ $totalReviews ? round((($counts[$star] ?? 0) / $totalReviews) * 100) : 0 }}"
                                            style="width:0%"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="review-filter">
                            <form method="GET" action="{{ route('reviews') }}">
                                <div class="mb-2">
                                    <label class="form-label small">Filter by rating</label>
                                    <select class="form-select" name="filter">
                                        <option value="all" {{ $filter === 'all' ? 'selected' : '' }}>All ratings
                                        </option>
                                        @foreach (range(5, 1) as $star)
                                            <option value="{{ $star }}" {{ $filter == $star ? 'selected' : '' }}>
                                                {{ $star }} star</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-2">
                                    <label class="form-label small">Sort</label>
                                    <select class="form-select" name="sort">
                                        <option value="rating_desc" {{ $sort === 'rating_desc' ? 'selected' : '' }}>Highest
                                            rating first</option>
                                        <option value="rating_asc" {{ $sort === 'rating_asc' ? 'selected' : '' }}>Lowest
                                            rating first</option>
                                    </select>
                                </div>
                                <div class="d-grid">
                                    <button type="submit" class="btn btn-info">Apply</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </aside>

            <main class="col-lg-8 col-md-7" id="reviewsMain">
                <div class="heading_container heading_left mb-3">
                    <h2>Customer Reviews</h2>
                    <p>See what clients say about our security services. Filter by rating, read the best reviews first, and
                        submit your own.</p>
                </div>

                <div class="review-list mb-4">
                    @forelse($reviews as $review)
                        <div class="review-card mb-3 p-4 bg-white shadow-sm rounded">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-circle bg-secondary text-white me-3 mr-2">
                                        <i class="fa fa-user"></i>
                                    </div>
                                    <div>
                                        <h5 class="mb-1">{{ $review->name }}</h5>
                                        <div class="text-muted">{{ $review->created_at->format('d M Y') }}</div>
                                    </div>
                                </div>
                                <div class="review-stars">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <i
                                            class="fa fa-star{{ $i <= $review->rating ? ' text-warning' : ' text-secondary' }}"></i>
                                    @endfor
                                </div>
                            </div>
                            <p class="mb-0 review-text ml-3">{{ $review->message }}</p>
                            @if (strlen($review->message) > 240)
                                <a href="#" class="read-more" data-message="{{ e($review->message) }}">Read more</a>
                            @endif
                        </div>
                    @empty
                        <div class="alert alert-secondary">No reviews found yet.</div>
                    @endforelse
                </div>

                <div class="d-flex justify-content-center">
                    {{ $reviews->links() }}
                </div>

                <div class="review-form mt-5 p-4 bg-white shadow-sm rounded">
                    <div class="heading_container mb-3">
                        <h4>Leave a review</h4>
                        <p class="text-muted">Tell us about your experience with our services.</p>
                    </div>
                    <form id="review_form">
                        @csrf
                        <div class="row gy-3">
                            <div class="col-md-6">
                                <input type="text" class="form-control" name="name" placeholder="Your Full Name"
                                    required>
                            </div>
                            <div class="col-md-6">
                                <input type="email" class="form-control" name="email"
                                    placeholder="Your Email (optional)">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Rating</label>
                                <div class="star-input">
                                    <input type="hidden" name="rating" required value="5">
                                    <div class="stars" role="radiogroup" aria-label="Rating">
                                        @foreach (range(1, 5) as $star)
                                            <span role="radio" tabindex="0" class="fa fa-star star"
                                                data-value="{{ $star }}"
                                                aria-checked="{{ $star == 5 ? 'true' : 'false' }}"></span>
                                        @endforeach
                                    </div>
                                    <div class="small text-muted mt-1">Click a star to rate (hover to preview)</div>
                                </div>
                            </div>
                            <div class="col-12">
                                <textarea class="form-control" name="message" rows="4" placeholder="Your review" required></textarea>
                            </div>
                            <div class="col-12 text-end">
                                <button type="submit" class="btn btn-info float-right mt-2">Submit Review</button>
                            </div>
                        </div>
                    </form>
                </div>
        </div>
    </div>
    </div>

    <style>
        .reviews-page .review-card {
            width: 100%;
        }

        .reviews-page .heading_left {
            text-align: left;
        }

        .stars .star {
            cursor: pointer;
            font-size: 1.4rem;
            color: #d6d6d6;
            margin-right: 4px;
        }

        .stars .star.hover,
        .stars .star.selected {
            color: #ffc107;
        }

        /* Make sidebar and main use the full height spacing */
        @media (min-width: 992px) {
            #reviewsSidebar .card {
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
            }
        }

        .avatar-circle {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 1rem;
        }

        .avatar-img {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            object-fit: cover;
        }
    </style>

    <script>
        $(function() {

            // Scroll to contact info section and focus on full name input
            const reviews_section = document.getElementById('reviews_section');
            if (reviews_section) {
                reviews_section.scrollIntoView({
                    behavior: 'smooth'
                });
                // Focus on full name input after scrolling (delayed slightly to ensure scroll completes)
                setTimeout(function() {
                    document.getElementById('full_name').focus();
                }, 800);
            }

            // Star rating interaction
            function highlightStars($container, value, cls) {
                $container.find('.star').each(function() {
                    var v = parseInt($(this).data('value'));
                    if (v <= value) $(this).addClass(cls);
                    else $(this).removeClass(cls);
                });
            }

            $(document).on('mouseenter', '.stars .star', function() {
                var $container = $(this).closest('.stars');
                var value = parseInt($(this).data('value'));
                highlightStars($container, value, 'hover');
            });
            $(document).on('mouseleave', '.stars', function() {
                $(this).find('.star').removeClass('hover');
            });
            $(document).on('click', '.stars .star', function() {
                var $container = $(this).closest('.star-input');
                var value = parseInt($(this).data('value'));
                $container.find('input[name="rating"]').val(value);
                highlightStars($container.find('.stars'), value, 'selected');
                $container.find('.stars .star').attr('aria-checked', 'false');
                $container.find('.stars .star[data-value="' + value + '"]').attr('aria-checked', 'true');
            });
            // keyboard accessibility
            $(document).on('keydown', '.stars .star', function(e) {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    $(this).trigger('click');
                }
            });

            // Form submit via AJAX
            $('#review_form').on('submit', function(e) {
                e.preventDefault();
                var formData = new FormData(this);

                $.ajax({
                    url: '{{ route('reviews.add') }}',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        if (response.status === 'success') {
                            Swal.fire({
                                icon: 'success',
                                title: 'Thank you!',
                                text: response.msg
                            }).then(function() {
                                location.reload();
                            });
                        }
                    },
                    error: function(xhr) {
                        if (xhr.status === 422) {
                            var errors = xhr.responseJSON.errors;
                            var firstField = Object.keys(errors)[0];
                            toastr.error(errors[firstField][0]);
                        } else {
                            toastr.error('Unable to submit review. Please try again.');
                        }
                    }
                });
            });

            // Animate progress bars when visible
            var observer = new IntersectionObserver(function(entries) {
                entries.forEach(function(entry) {
                    if (entry.isIntersecting) {
                        $(entry.target).find('.progress-bar[data-percent]').each(function() {
                            var pct = $(this).data('percent');
                            $(this).css('width', pct + '%');
                        });
                        observer.unobserve(entry.target);
                    }
                });
            }, {
                threshold: 0.25
            });

            // Observe rating distribution area(s)
            $('.rating-distribution, .review-summary').each(function() {
                observer.observe(this);
            });

            // Read more modal
            $(document).on('click', '.read-more', function(e) {
                e.preventDefault();
                var message = $(this).data('message');
                Swal.fire({
                    title: 'Full review',
                    html: '<p style="text-align:left">' + message + '</p>',
                    confirmButtonText: 'Close'
                });
            });

            // Initialize default selected stars from hidden input
            $('.star-input').each(function() {
                var v = parseInt($(this).find('input[name="rating"]').val() || 0);
                highlightStars($(this).find('.stars'), v, 'selected');
            });
        });
    </script>

@endsection
