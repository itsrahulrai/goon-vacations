@extends('frontend.layouts.app')

@section('content')

    <!-- hero area -->
    <section class="hero-section hs-2">
        <div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel">

            <!-- Indicators -->
            <div class="carousel-indicators">
                @foreach ($sliders as $i => $slide)
                    <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="{{ $i }}" class="{{ $i === 0 ? 'active' : '' }}"></button>
                @endforeach
            </div>

            <!-- Slides -->
            <div class="carousel-inner">
                @foreach ($sliders as $i => $slide)
                    <div class="carousel-item {{ $i === 0 ? 'active' : '' }}">
                        @if ($slide->link)
                            <a href="{{ $slide->link }}">
                                <img src="{{ media($slide->image) }}" class="d-block w-100" alt="{{ $slide->title ?: 'Banner '.($i + 1) }}">
                            </a>
                        @else
                            <img src="{{ media($slide->image) }}" class="d-block w-100" alt="{{ $slide->title ?: 'Banner '.($i + 1) }}">
                        @endif
                    </div>
                @endforeach
            </div>

            <!-- Previous -->
            <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
            </button>

            <!-- Next -->
            <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
            </button>

        </div>
    </section>
    <!-- hero area end -->

    <!-- Destinations-area -->
    <div class="activity-area py-120">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="site-heading inline wow fadeInDown" data-wow-delay=".2s">
                        <div>
                            <span class="site-title-tagline"><i class="far fa-backpack"></i>Popular Destinations</span>
                            <h3 class="site-title">Where Will You Go Next?</h3>
                        </div>
                        <div>
                            <a href="{{ route('packages.index') }}" class="theme-btn">Explore Tours<i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="activity-slider owl-carousel owl-theme wow fadeInUp" data-wow-delay=".2s">
                @foreach ($homeDestinations as $destination)
                    <div class="item">
                        <div class="activity-item">
                            <div class="activity-img">
                                <div class="ani-img">
                                    <img src="{{ media($destination->image) }}" alt="{{ $destination->name }}" />
                                </div>
                                <div class="activity-content">
                                    <div class="icon">
                                        <img src="{{ media($destination->icon, 'assets/img/icon/hiking.svg') }}" alt="" />
                                    </div>
                                    <h4><a href="{{ $destination->url }}">{{ $destination->name }}</a></h4>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    <!-- Destinations-area end -->

    <!-- banner area -->
    <div class="banner-area2 py-120" style="background-color: #FFF8EE;">
        <div class="container">
            <div class="row align-items-center">
                <!-- Left Side: Heading and Description -->
                <div class="col-lg-4">
                    <div class="site-heading mb-lg-0 wow fadeInLeft" data-wow-delay=".2s">
                        <span class="site-title-tagline"><i class="far fa-backpack"></i>Exclusive Offers</span>
                        <h3 class="site-title mb-3">Special Offers<br>For Your Next Journey</h3>
                        <p class="site-desc mb-4">Grab the best deals on top destinations and make your dream vacation a reality.</p>
                        <a href="{{ route('contact') }}" class="theme-btn">Explore All Deals<i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>

                <!-- Right Side: Offer Cards Slider -->
                <div class="col-lg-8">
                    <div class="banner-slider owl-carousel owl-theme row g-4 wow fadeInUp" data-wow-delay=".2s">
                        @foreach ($offers as $offer)
                            <div class="item col-12">
                                <div class="banner-item">
                                    <div class="banner-img">
                                        @if ($offer->link)
                                            <a href="{{ $offer->link }}"><img src="{{ media($offer->image) }}" alt="{{ $offer->title ?: 'Special Travel Offer' }}" /></a>
                                        @else
                                            <img src="{{ media($offer->image) }}" alt="{{ $offer->title ?: 'Special Travel Offer' }}" />
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

            </div>
        </div>
    </div>
    <!-- banner area end -->

    <!-- about area -->
    <div class="about-area3 pt-100 pb-120">
        <div class="container">
            <div class="row">
                <div class="col-lg-7">
                    <div class="about-left">
                        <div class="site-heading mb-4 wow fadeInUp" data-wow-delay=".2s">
                            <span class="site-title-tagline"><i class="far fa-backpack"></i>About Us</span>
                            <h3 class="site-title">{{ setting('home_about_title', 'YOUR JOURNEY AWAITS') }}</h3>
                        </div>
                        <div class="row g-lg-5">
                            <div class="col-lg-4">
                                <div class="img-1 wow fadeInUp d-none d-lg-block" data-wow-delay=".4s">
                                    <div class="ani-img">
                                        <img src="{{ media(setting('home_about_image'), 'assets/img/about/002.png') }}" alt="Happy travelers exploring breathtaking destinations with Go On Vacations" />
                                    </div>
                                </div>
                                <div class="ani-shape">
                                    <img class="ani-transY" src="{{ asset('assets/img/shape/08.png') }}" alt="" />
                                </div>
                            </div>
                            <div class="col-lg-8">
                                <div class="about-content my-0 wow fadeInUp" data-wow-delay=".6s">
                                    <p class="about-text">{{ setting('home_about_text', 'Welcome to Go On Vacations, where your ultimate travel journey begins. For decades, we have been dedicated to turning wanderlust into reality by designing seamless, personalized, and inspiring travel experiences tailored precisely to your dreams.') }}</p>
                                    <div class="about-content-wrap">
                                        <div class="about-item">
                                            <div class="icon">
                                                <img src="{{ asset('assets/img/icon/guide.svg') }}" alt="Expert Tour Guide Icon" />
                                            </div>
                                            <div class="content">
                                                <h4>Trusted Travel Experts</h4>
                                                <p>Your journey, elevated by insider knowledge and seamless guidance.</p>
                                            </div>
                                        </div>
                                        <div class="about-list">
                                            <ul>
                                                <li>
                                                    <img src="{{ asset('assets/img/icon/check.svg') }}" alt="Check Icon" />
                                                    <p>Best Price Guarantee</p>
                                                </li>
                                                <li>
                                                    <img src="{{ asset('assets/img/icon/check.svg') }}" alt="Check Icon" />
                                                    <p>Easy &amp; Quick Booking</p>
                                                </li>
                                                <li>
                                                    <img src="{{ asset('assets/img/icon/check.svg') }}" alt="Check Icon" />
                                                    <p>Customer Care 24/7</p>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                    <a href="{{ url('/about') }}" class="theme-btn">About Us More<i class="fas fa-arrow-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="about-right position-relative wow fadeInRight" data-wow-delay=".2s">
                        <div class="row g-3 pt-3">
                            @php
                                $smallCards = $aboutCards->where('featured', false)->values();
                                $wideCards = $aboutCards->where('featured', true)->values();
                                $columns = $smallCards->chunk((int) ceil(max($smallCards->count(), 1) / 2));
                            @endphp

                            @foreach ($columns as $column)
                                <div class="col-6">
                                    @foreach ($column as $index => $card)
                                        <div class="destination-card {{ $loop->last ? '' : 'mb-3' }}">
                                            <div class="ani-img">
                                                <img src="{{ media($card->image) }}" alt="{{ $card->title }}" />
                                            </div>
                                            <div class="destination-overlay"></div>
                                            <div class="destination-content">
                                                <div class="destination-info">
                                                    <span class="destination-title">{{ $card->title }}</span>
                                                    <span class="destination-subtitle">{{ $card->subtitle }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endforeach

                            @foreach ($wideCards as $card)
                                <div class="col-12">
                                    <div class="destination-card featured-card mb-3">
                                        <div class="ani-img">
                                            <img src="{{ media($card->image) }}" alt="{{ $card->title }}" />
                                        </div>
                                        <div class="destination-overlay"></div>
                                        <div class="destination-content destination-content-featured">
                                            <div class="destination-info">
                                                <h4 class="destination-featured-title">{{ $card->title }}</h4>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- about area end -->

    <!-- International tour-area -->
    @include('frontend.sections.tour-slider', [
        'items' => $intlDestinations,
        'tagline' => 'International Tours',
        'taglineIcon' => 'far fa-globe',
        'heading' => "Explore the World's Top Destinations",
        'bg' => true,
    ])
    <!-- International tour-area end -->

    <!-- Domestic tour-area -->
    @include('frontend.sections.tour-slider', [
        'items' => $domesticDestinations,
        'tagline' => 'Domestic Tours',
        'taglineIcon' => 'far fa-map-location-dot',
        'heading' => "Explore India's Top Destinations",
        'bg' => false,
    ])
    <!-- Domestic tour-area end -->

    <!-- Travel By Activity -->
    <div class="visa-area py-120"  style="background: #F8F3E3;">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="site-heading inline wow fadeInDown" data-wow-delay=".2s">
                        <div>
                            <span class="site-title-tagline">
                                <i class="far fa-backpack"></i>Travel By Activity
                            </span>
                            <h3 class="site-title">Complete Travel Solutions</h3>
                            <p class="site-description">
                                Flights, hotels, visas, cruises, and holiday packages—all in one place.
                            </p>
                        </div>
                        <div></div>
                    </div>
                </div>
            </div>
            <div class="row g-4 row-cols-1 row-cols-md-2 row-cols-lg-5">
                @foreach ($activities as $activity)
                    <div class="col">
                        <div class="visa-item">
                            <div class="visa-img">
                                <img src="{{ media($activity->image) }}" alt="{{ $activity->name }}" />
                            </div>
                            <div class="visa-content">
                                <h4><a href="{{ $activity->link ? url($activity->link) : '#' }}">{{ $activity->name }}</a></h4>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    <!-- Travel By Activity end -->

    <!-- testimonial-area -->
    <div class="testimonial-area bg pt-120 pb-120">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="site-heading inline wow fadeInDown" data-wow-delay=".2s">
                        <div>
                            <span class="site-title-tagline">
                                <i class="far fa-backpack"></i>Testimonials
                            </span>
                            <h3 class="site-title">Loved by Thousands of Happy Travelers</h3>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row g-4 align-items-center">
                <div class="col-lg-3">
                    <div class="testimonial-box">
                        <div class="img">
                            <div class="ani-img">
                                <img src="{{ asset('assets/img/testimonial/06.png') }}" alt="" />
                            </div>
                        </div>
                        <div class="content">
                            <div class="travel-elite-badge">
                                <div class="content">
                                    <p>{{ setting('testimonial_badge_text', 'Making Every Trip Simple, Safe, and Unforgettable') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-9">
                    <div class="testimonial-slider owl-carousel owl-theme wow fadeInUp" data-wow-delay=".1s">
                        @foreach ($testimonials as $testimonial)
                            <div class="testimonial-item">
                                <div class="content">
                                    <div class="icon">
                                        <img src="{{ asset('assets/img/icon/quote.svg') }}" alt="" />
                                    </div>
                                    <div class="rating">
                                        @for ($i = 0; $i < (int) $testimonial->rating; $i++)
                                            <i class="fas fa-star"></i>
                                        @endfor
                                    </div>
                                    <div class="quote">
                                        <p>{{ $testimonial->quote }}</p>
                                    </div>
                                    <div class="bottom">
                                        <div class="author">
                                            <div class="author-img">
                                                <img src="{{ media($testimonial->image, 'assets/img/testimonial/01.jpg') }}" alt="{{ $testimonial->name }}" />
                                            </div>
                                            <div class="author-info">
                                                <h4>{{ $testimonial->name }}</h4>
                                                <p>{{ $testimonial->designation ?: 'Customer' }}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

            </div>
        </div>
    </div>
    <!-- testimonial-area end -->

@endsection
