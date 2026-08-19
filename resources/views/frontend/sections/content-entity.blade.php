{{-- Shared detail layout for Cruises and Services (matches the legacy cruise/service page design) --}}
@include('frontend.sections.breadcrumb', ['title' => $item->name])

<!-- tour-single -->
<div class="tour-single py-3 py-md-4 py-lg-5">
    <div class="container px-2 px-md-3">
        <div class="row g-2 g-md-3 g-lg-4 justify-content-center">

            <!-- Main Content Column -->
            <div class="col-12 col-lg-8">
                <div class="tour-single-wrap">

                    <!-- Top Info Section -->
                    <div class="tour-single-top mb-3 p-3 bg-white rounded shadow-sm border flex-column flex-md-row align-items-start align-items-md-center">
                        <div class="top-info w-100">
                            @if ($item->badge)
                                <span class="badge mb-2 px-3 py-2 text-uppercase">{{ $item->badge }}</span>
                            @endif

                            <h3 class="title mb-2">{{ $item->title ?: $item->name }}</h3>

                            @if ($item->location)
                                <div class="location">
                                    <i class="fas fa-map-marker-alt me-1"></i> {{ $item->location }}
                                </div>
                            @endif

                            @if ($item->intro)
                                <p class="text-muted mt-2 mb-0" style="font-size: 0.95rem; line-height: 1.6;">{{ $item->intro }}</p>
                            @endif
                        </div>
                    </div>

                    <!-- Featured Tour Banner Image -->
                    @if ($item->banner)
                        <div class="tour-single-image mb-3 mb-md-4">
                            <div class="rounded-4 overflow-hidden shadow-sm border bg-white p-2 text-center">
                                <img src="{{ media($item->banner) }}" alt="{{ $item->name }}" class="img-fluid rounded-3 w-100 h-auto object-fit-contain">
                            </div>
                        </div>
                    @endif

                    <div class="tour-details">

                        @foreach ($item->blocks as $block)
                            <div class="tour-highlight p-3 rounded-3 shadow-sm border bg-white mb-3">
                                <h4 class="mb-2" style="color: var(--color-dark, #0c1b33);">{{ $block->title }}</h4>

                                @if ($block->body)
                                    <p class="text-muted mb-0" style="font-size: 0.95rem; line-height: 1.6;">{{ $block->body }}</p>
                                @endif

                                @if (! empty($block->items))
                                    <ul class="list mb-0 {{ $block->body ? 'mt-2' : '' }}">
                                        @foreach ($block->items as $line)
                                            <li>{!! $line !!}</li>
                                        @endforeach
                                    </ul>
                                @endif
                            </div>
                        @endforeach

                        <!-- Booking / Contact Box -->
                        <div class="tour-highlight p-3 p-md-4 rounded-4 border shadow-sm" style="background-color: var(--theme-bg-light2, #f8f9fa);">
                            <div class="row align-items-center g-3">
                                <div class="col-12 col-lg-7">
                                    <h3 class="mb-2 fw-bold fs-4 fs-md-3" style="color: var(--color-dark, #0c1b33);">
                                        {{ $item->cta_title ?: 'Contact Us for Unforgettable Journeys' }}
                                    </h3>
                                    <p class="text-muted mb-0 lh-base" style="font-size: 0.95rem;">
                                        {{ $item->cta_text ?: 'Get in touch with us today for expert travel guidance and customized packages tailored to your preferences.' }}
                                    </p>
                                </div>
                                <div class="col-12 col-lg-5">
                                    <div class="bg-white p-3 rounded-3 shadow-sm border">
                                        <h6 class="fw-bold mb-2 border-bottom pb-2" style="color: var(--color-dark, #0c1b33);">
                                            <i class="far fa-address-card me-2" style="color: var(--theme-color);"></i> For Bookings &amp; Inquiries
                                        </h6>
                                        <ul class="list-unstyled mb-0">
                                            <li class="mb-2">
                                                <a href="tel:{{ preg_replace('/\D+/', '', setting('phone', '+919289985380')) }}" class="text-decoration-none text-dark d-flex align-items-center">
                                                    <span class="p-2 rounded-circle me-2 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 32px; height: 32px; background-color: rgba(247, 147, 30, 0.1); color: var(--theme-color);">
                                                        <i class="fas fa-phone-alt fa-sm"></i>
                                                    </span>
                                                    <strong style="color: var(--color-dark, #0c1b33); font-size: 0.9rem;">{{ setting('phone', '+91-9289985380') }}</strong>
                                                </a>
                                            </li>
                                            <li class="mb-2">
                                                <a href="{{ whatsapp_link('Hi, I am interested in '.$item->name) }}" target="_blank" class="text-decoration-none text-dark d-flex align-items-center">
                                                    <span class="p-2 rounded-circle me-2 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 32px; height: 32px; background-color: rgba(37, 211, 102, 0.1); color: #25d366;">
                                                        <i class="fab fa-whatsapp fa-sm"></i>
                                                    </span>
                                                    <strong style="color: #25d366; font-size: 0.9rem;">WhatsApp Chat</strong>
                                                </a>
                                            </li>
                                            <li class="mb-2">
                                                <a href="mailto:{{ setting('email', 'sales@goonvacations.in') }}" class="text-decoration-none text-dark d-flex align-items-center">
                                                    <span class="p-2 rounded-circle me-2 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 32px; height: 32px; background-color: rgba(247, 147, 30, 0.1); color: var(--theme-color);">
                                                        <i class="fas fa-envelope fa-sm"></i>
                                                    </span>
                                                    <span class="text-muted text-break" style="font-size: 0.85rem;">{{ setting('email', 'sales@goonvacations.in') }}</span>
                                                </a>
                                            </li>
                                            <li>
                                                <a href="{{ route('home') }}" class="text-decoration-none text-dark d-flex align-items-center">
                                                    <span class="p-2 rounded-circle me-2 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 32px; height: 32px; background-color: rgba(247, 147, 30, 0.1); color: var(--theme-color);">
                                                        <i class="fas fa-globe fa-sm"></i>
                                                    </span>
                                                    <span class="text-muted" style="font-size: 0.9rem;">{{ parse_url(config('app.url'), PHP_URL_HOST) ?: 'goonvacations.in' }}</span>
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @if ($showBooking ?? false)
                            <div class="mt-3">
                                <a href="{{ route('booking.create', ['type' => 'cruise', 'slug' => $item->slug]) }}" class="theme-btn">Book Now<i class="fas fa-arrow-right"></i></a>
                            </div>
                        @endif

                    </div>
                </div>
            </div>

            <!-- Sidebar Book on WhatsApp -->
            @include('frontend.partials.support-sidebar', ['subject' => $item->name.' Enquiry'])

        </div>
    </div>
</div>
<!-- tour-single end -->
