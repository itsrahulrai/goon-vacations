@extends('frontend.layouts.app')

@section('content')

    @include('frontend.sections.breadcrumb', ['title' => 'Book ' . $bookable->name])

    <div class="tour-single py-5" style="background-color: #f8f9fa;">
        <div class="container">
            <div class="row g-lg-5">
                <!-- Left: Booking Form -->
                <div class="col-lg-8">
                    <div class="bg-white p-4 p-md-5 rounded-4 shadow-sm border-0">
                        <div class="d-flex align-items-center mb-4">
                            <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                <i class="fas fa-calendar-check fa-lg"></i>
                            </div>
                            <h4 class="mb-0 fw-bold">Complete Your Booking</h4>
                        </div>
                        
                        <form action="{{ route('booking.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="type" value="{{ $type }}">
                            <input type="hidden" name="slug" value="{{ $bookable->slug }}">
                            
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Full Name *</label>
                                    <input type="text" name="customer_name" class="form-control form-control-lg" value="{{ old('customer_name', auth('web')->user()->name ?? '') }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Email *</label>
                                    <input type="email" name="customer_email" class="form-control form-control-lg" value="{{ old('customer_email', auth('web')->user()->email ?? '') }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Phone *</label>
                                    <input type="tel" name="customer_phone" class="form-control form-control-lg" value="{{ old('customer_phone', auth('web')->user()->phone ?? '') }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Travel Date *</label>
                                    <input type="date" name="travel_date" class="form-control form-control-lg" min="{{ date('Y-m-d') }}" value="{{ old('travel_date') }}" required>
                                </div>
                                
                                <div class="col-6 col-md-3">
                                    <label class="form-label fw-semibold">Adults *</label>
                                    <input type="number" name="adults" class="form-control form-control-lg" min="1" value="{{ old('adults', 1) }}" required>
                                </div>
                                <div class="col-6 col-md-3">
                                    <label class="form-label fw-semibold">Children</label>
                                    <input type="number" name="children" class="form-control form-control-lg" min="0" value="{{ old('children', 0) }}">
                                </div>
                                <div class="col-6 col-md-3">
                                    <label class="form-label fw-semibold">Infants</label>
                                    <input type="number" name="infants" class="form-control form-control-lg" min="0" value="{{ old('infants', 0) }}">
                                </div>
                                <div class="col-6 col-md-3">
                                    <label class="form-label fw-semibold">Rooms *</label>
                                    <input type="number" name="rooms" class="form-control form-control-lg" min="1" value="{{ old('rooms', 1) }}" required>
                                </div>
                                
                                <div class="col-12">
                                    <label class="form-label fw-semibold">Special Request</label>
                                    <textarea name="special_request" class="form-control form-control-lg" rows="3" placeholder="Anything else we should know?">{{ old('special_request') }}</textarea>
                                </div>
                                
                                <div class="col-12 mt-4">
                                    <button type="submit" class="theme-btn w-100 py-3 fw-bold fs-5" style="border:none; border-radius: 10px;">
                                        Confirm Booking Request <i class="fas fa-arrow-right ms-2"></i>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Right: Sticky Summary Card -->
                <div class="col-lg-4">
                    <div class="sidebar sticky-top" style="top: 20px;">
                        <div class="bg-white rounded-4 shadow-sm border-0 overflow-hidden">
                            <img src="{{ media($bookable->thumbnail ?: $bookable->banner) }}" class="img-fluid w-100" style="height: 200px; object-fit: cover;" alt="{{ $bookable->name }}">
                            <div class="p-4">
                                <h5 class="fw-bold mb-2">{{ $bookable->name }}</h5>
                                <p class="text-muted mb-4"><i class="far fa-location-dot me-1 text-primary"></i>{{ $bookable->location }}</p>
                                
                                <div class="bg-light p-3 rounded-3 mb-4">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="text-muted">Price per person</span>
                                        <strong class="fs-4 text-primary">{{ money($bookable->final_price) }}</strong>
                                    </div>
                                </div>
                                
                                <div class="alert alert-info border-0 small m-0" style="background: #eef7ff; color: #084298;">
                                    <i class="fas fa-shield-check me-2"></i> Taxes ({{ rtrim(rtrim(number_format($bookable->gst_percentage ?? 5, 2), '0'), '.') }}% GST) included. Our team will verify availability.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection