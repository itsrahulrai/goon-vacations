@extends('frontend.layouts.app')

@section('content')

    @include('frontend.sections.breadcrumb', [
        'title' => $package->destination->name ?? $package->name,
        'banner' => null,
    ])

    <!-- tour-single -->
    <div class="tour-single py-120">
        <div class="container">
            <div class="row g-4 g-lg-5">

                <!-- Main Content Column -->
                <div class="col-lg-8 order-1 order-lg-1">
                    <div class="tour-single-wrap">

                        @if ($package->galleries->isNotEmpty())
                            <div class="tour-single-slider owl-carousel owl-theme overflow-hidden rounded shadow-sm">
                                @foreach ($package->galleries as $image)
                                    <img src="{{ media($image->image) }}" alt="{{ $image->alt ?: $package->name }}" />
                                @endforeach
                            </div>
                        @elseif ($package->banner)
                            <div class="tour-single-slider owl-carousel owl-theme overflow-hidden rounded shadow-sm">
                                <img src="{{ media($package->banner) }}" alt="{{ $package->name }}" />
                            </div>
                        @endif

                        <!-- .tour-single-top with standard rounded styling applied -->
                        <div class="tour-single-top p-4 rounded shadow-sm mt-4" style="background: linear-gradient(135deg, #071B2B 0%, #0c2d48 100%); border: 1px solid rgba(255, 255, 255, 0.1);">
                            <div class="top-info mb-3">
                                <h4 class="title text-white fw-bold mb-2" style="font-size: 24px; letter-spacing: -0.5px;">{{ $package->name }}</h4>
                                @if ($package->location)
                                    <p class="location text-light mb-2"><i class="far fa-location-dot"></i> {{ $package->location }}</p>
                                @endif

                                @if ($package->price || $package->starting_price)
                                    <div class="d-flex align-items-center gap-2 mt-2">
                                        <span class="badge px-2 py-1 rounded" style="background: rgba(229, 184, 56, 0.2); color: #E5B838;"><i class="fas fa-percent"></i></span>
                                        <span class="text-light fw-semibold" style="font-size: 15px;">Starting Price:</span>
                                        <span class="fw-bold" style="color: #E5B838; font-size: 18px;">Rs. {{ number_format($package->price ?? $package->starting_price) }}/- Per Person</span>
                                    </div>
                                @endif
                            </div>

                            <!-- Action Buttons with updated color harmony (#E5B838) -->
                            <div class="d-flex flex-wrap justify-content-start align-items-center gap-3 pt-2">
                                <!-- Book Now Button -->
                                <a href="{{ route('booking.create', ['type' => 'package', 'slug' => $package->slug]) }}" class="btn d-inline-flex align-items-center justify-content-between p-1 ps-4 fw-bold rounded text-white text-decoration-none shadow-sm" style="background: #E5B838; border: none; min-width: 190px;">
                                    <span>Book Now</span>
                                    <span class="d-inline-flex align-items-center justify-content-center text-white rounded ms-3" style="width: 38px; height: 38px; background: rgba(7, 27, 43, 0.25);">
                                        <i class="fas fa-arrow-right" style="font-size: 14px; color: #ffffff;"></i>
                                    </span>
                                </a>

                                @auth('web')
                                    <form action="{{ route('account.wishlist.toggle') }}" method="POST" class="mb-0">
                                        @csrf
                                        <input type="hidden" name="type" value="package">
                                        <input type="hidden" name="id" value="{{ $package->id }}">
                                        <button type="submit" class="btn rounded px-4 py-3 fw-bold text-white shadow-sm" style="background: rgba(255, 255, 255, 0.1); border: 1px solid rgba(255, 255, 255, 0.2);">
                                            <i class="far fa-heart me-1" style="color: #E5B838;"></i>
                                            {{ auth('web')->user()->hasWished($package->getMorphClass(), $package->id) ? 'Remove from Wishlist' : 'Add to Wishlist' }}
                                        </button>
                                    </form>
                                @endauth
                            </div>
                        </div>

                        <div class="tour-single-info">
                            <div class="row g-4">
                                <div class="col-md-6 col-lg-3">
                                    <div class="feature">
                                        <div class="icon">
                                            <i class="far fa-clock"></i>
                                        </div>
                                        <div class="content">
                                            <h6>Duration</h6>
                                            <span>{{ $package->duration ?: ($package->days ? $package->days.' Days' : 'Flexible') }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 col-lg-3">
                                    <div class="feature">
                                        <div class="icon">
                                            <i class="far fa-calendar-days"></i>
                                        </div>
                                        <div class="content">
                                            <h6>Date</h6>
                                            <span>{{ $package->date_text ?: 'Flexible Dates' }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 col-lg-3">
                                    <div class="feature">
                                        <div class="icon">
                                            <i class="far fa-users"></i>
                                        </div>
                                        <div class="content">
                                            <h6>Group Size</h6>
                                            <span>{{ $package->group_size ?: 'Customizable' }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 col-lg-3">
                                    <div class="feature">
                                        <div class="icon">
                                            <i class="far fa-earth-americas"></i>
                                        </div>
                                        <div class="content">
                                            <h6>Tour Type</h6>
                                            <span>{{ $package->package_type ?: 'Holiday / Adventure' }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="tour-details">
                            <h4 class="mb-3">Description</h4>
                            {!! $package->description !!}

                            @foreach ($package->groupedHighlights() as $groupTitle => $items)
                                <div class="tour-highlight {{ $loop->first ? '' : 'mt-4' }}">
                                    <h5>{{ $groupTitle ?: 'Highlights' }}</h5>
                                    <div class="row">
                                        @if ($items->count() > 3)
                                            @foreach ($items->chunk((int) ceil($items->count() / 2)) as $chunk)
                                                <div class="col-lg-6">
                                                    <ul class="list">
                                                        @foreach ($chunk as $item)
                                                            <li>{{ $item->content }}</li>
                                                        @endforeach
                                                    </ul>
                                                </div>
                                            @endforeach
                                        @else
                                            <div class="col-lg-12">
                                                <ul class="list">
                                                    @foreach ($items as $item)
                                                        <li>{{ $item->content }}</li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach

                            @if ($package->inclusions()->isNotEmpty() || $package->exclusions()->isNotEmpty())
                                <div class="row mt-4">
                                    <div class="col-lg-6">
                                        <div class="list-included">
                                            <h5>Included</h5>
                                            <ul class="list">
                                                @foreach ($package->inclusions() as $item)
                                                    <li>{{ $item->content }}</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="list-notincluded">
                                            <h5>Not Included</h5>
                                            <ul class="list">
                                                @foreach ($package->exclusions() as $item)
                                                    <li>{{ $item->content }}</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>

                        @if ($package->hotels->isNotEmpty())
                            <div class="tour-details mt-4">
                                <h4 class="mb-3">Hotels</h4>
                                <div class="table-responsive">
                                    <table class="table table-bordered align-middle">
                                        <thead>
                                            <tr>
                                                <th>Hotel</th>
                                                <th>Category</th>
                                                <th>Room Type</th>
                                                <th>Nights</th>
                                                <th>Meal Plan</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($package->hotels as $hotel)
                                                <tr>
                                                    <td>{{ $hotel->hotel_name }}</td>
                                                    <td>{{ $hotel->hotel_category }}</td>
                                                    <td>{{ $hotel->room_type }}</td>
                                                    <td>{{ $hotel->nights }}</td>
                                                    <td>{{ $hotel->meal_plan }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        @endif

                        @if ($package->itineraries->isNotEmpty())
                            <div class="itinerary-wrap mt-4">
                                <h4 class="my-3">Tour Plan</h4>
                                <div class="itinerary-content-box">
                                    @foreach ($package->itineraries as $day)
                                        <div class="itinerary-single-box {{ $loop->last ? 'pb-0' : '' }}">
                                            <span>{{ str_pad($day->day_number, 2, '0', STR_PAD_LEFT) }}</span>
                                            @if ($day->time_slot)
                                                <h4>{{ $day->time_slot }}</h4>
                                            @endif
                                            <h3>{{ $day->title }}</h3>
                                            <p>{{ $day->description }}</p>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        @if ($package->departures->isNotEmpty())
                            <div class="tour-details mt-4">
                                <h4 class="mb-3">Departure Dates</h4>
                                <div class="row g-3">
                                    @foreach ($package->departures as $departure)
                                        <div class="col-md-6 col-lg-4">
                                            <div class="p-3 rounded border bg-light d-flex align-items-center justify-content-between shadow-sm">
                                                <div class="d-flex align-items-center">
                                                    <div class="rounded text-white d-flex align-items-center justify-content-center me-3 shadow-sm" style="width: 40px; height: 40px; font-size: 16px; background: #071B2B;">
                                                        <i class="far fa-calendar-alt" style="color: #E5B838;"></i>
                                                    </div>
                                                    <div>
                                                        <span class="d-block fw-bold text-dark" style="font-size: 14px;">{{ $departure->departure_date->format('d M Y') }}</span>
                                                        <small class="text-muted">Available Date</small>
                                                    </div>
                                                </div>
                                                @if ($departure->price)
                                                    <span class="fw-bold" style="font-size: 14px; color: #071B2B;">{{ money($departure->price) }}</span>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <!-- Clean Minimalist Tabs Layout for Policies & Notes with Dynamic Underline JS -->
                        @php
                            $policyItems = [];
                            foreach (['terms_conditions' => ['label' => 'Terms & Conditions', 'icon' => 'far fa-file-contract'], 'important_notes' => ['label' => 'Important Notes', 'icon' => 'far fa-circle-exclamation'], 'cancellation_policy' => ['label' => 'Cancellation Policy', 'icon' => 'far fa-ban'], 'payment_policy' => ['label' => 'Payment Policy', 'icon' => 'far fa-credit-card']] as $field => $meta) {
                                if (filled($package->{$field})) {
                                    $policyItems[$field] = $meta;
                                }
                            }
                        @endphp

                        @if (!empty($policyItems))
                            <div class="tour-details mt-4">
                                <h4 class="mb-3">Important Information & Policies</h4>
                                
                                <ul class="nav nav-tabs border-bottom mb-3 position-relative" id="policyTab" role="tablist">
                                    @foreach ($policyItems as $field => $meta)
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link px-3 py-2 fw-semibold border-0 bg-transparent position-relative {{ $loop->first ? 'active text-dark' : 'text-muted' }}" id="{{ $field }}-tab" data-bs-toggle="tab" data-bs-target="#{{ $field }}" type="button" role="tab" aria-controls="{{ $field }}" aria-selected="{{ $loop->first ? 'true' : 'false' }}" style="font-size: 14px;">
                                                <i class="{{ $meta['icon'] }} me-1" style="{{ $loop->first ? 'color: #E5B838;' : '' }}"></i> {{ $meta['label'] }}
                                            </button>
                                        </li>
                                    @endforeach
                                    <!-- Moving underline indicator -->
                                    <span id="tab-indicator" class="position-absolute bottom-0 bg-dark" style="height: 3px; border-radius: 2px 2px 0 0; background-color: #071B2B !important; transition: all 0.3s ease;"></span>
                                </ul>

                                <div class="tab-content pt-2 pb-3 px-1" id="policyTabContent">
                                    @foreach ($policyItems as $field => $meta)
                                        <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}" id="{{ $field }}" role="tabpanel" aria-labelledby="{{ $field }}-tab">
                                            {!! $package->{$field} !!}
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            @push('scripts')
                            <script>
                                document.addEventListener("DOMContentLoaded", function() {
                                    const tabs = document.querySelectorAll('#policyTab button[data-bs-toggle="tab"]');
                                    const indicator = document.getElementById('tab-indicator');

                                    function updateIndicator(activeTab) {
                                        const tabRect = activeTab.getBoundingClientRect();
                                        const parentRect = activeTab.closest('ul').getBoundingClientRect();
                                        indicator.style.left = (activeTab.offsetLeft) + 'px';
                                        indicator.style.width = activeTab.offsetWidth + 'px';
                                    }

                                    // Initialize on load
                                    const activeBtn = document.querySelector('#policyTab button.active');
                                    if (activeBtn) {
                                        updateIndicator(activeBtn);
                                    }

                                    // Update on click
                                    tabs.forEach(tab => {
                                        tab.addEventListener('shown.bs.tab', function (e) {
                                            tabs.forEach(t => {
                                                t.classList.remove('text-dark');
                                                t.classList.add('text-muted');
                                                let icon = t.querySelector('i');
                                                if(icon) icon.style.color = '';
                                            });
                                            e.target.classList.remove('text-muted');
                                            e.target.classList.add('text-dark');
                                            let activeIcon = e.target.querySelector('i');
                                            if(activeIcon) activeIcon.style.color = '#E5B838';

                                            updateIndicator(e.target);
                                        });
                                    });
                                });
                            </script>
                            @endpush
                        @endif

                        @if ($package->faqs->isNotEmpty())
                            <div class="faq-area pt-40">
                                <h4 class="mb-4">FAQ - General Tour Information</h4>
                                <div class="faq-content">
                                    <div class="accordion" id="accordionExample">
                                        @foreach ($package->faqs as $faq)
                                            <div class="accordion-item">
                                                <h4 class="accordion-header" id="heading{{ $faq->id }}">
                                                    <button class="accordion-button {{ $loop->first ? '' : 'collapsed' }}" type="button" data-bs-toggle="collapse" data-bs-target="#collapse{{ $faq->id }}">
                                                        <span><i class="far fa-question"></i></span> {{ $faq->question }}
                                                    </button>
                                                </h4>
                                                <div id="collapse{{ $faq->id }}" class="accordion-collapse collapse {{ $loop->first ? 'show' : '' }}" data-bs-parent="#accordionExample">
                                                    <div class="accordion-body">
                                                        {!! $faq->answer !!}
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @endif

                    </div>
                </div>

                <!-- Sidebar Support -->
                @include('frontend.partials.support-sidebar', ['subject' => $package->name.' Enquiry'])

            </div>

            @if ($related->isNotEmpty())
                <div class="row mt-5" style="background:#FFF8EE; padding: 36px 28px; border-radius: 8px; box-shadow: 0 12px 30px rgba(7, 27, 43, 0.05); border: 1px solid rgba(228, 232, 236, 0.8);">
                    <div class="col-12">
                        <h4 class="mb-4" style="font-weight: 800; color: #071B2B; letter-spacing: -0.4px; font-size: 22px;">Related Packages</h4>
                    </div>
                    @foreach ($related as $item)
                        <div class="col-md-6 col-lg-4 mb-4">
                            @include('frontend.packages.card', ['package' => $item])
                        </div>
                    @endforeach
                </div>
            @endif

        </div>
    </div>
    <!-- tour-single end -->

@endsection