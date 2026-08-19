@extends('frontend.layouts.app')

@section('content')

    @include('frontend.sections.breadcrumb', ['title' => 'Packages'])

    <div class="tour-area py-120">
        <div class="container">
            
           <!-- HORIZONTAL FILTER BAR -->
           <div class="row mb-5">
                <div class="col-12">
                    <div class="bg-white p-3 rounded-4 border-0 border-top border-4 border-warning" style="box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05), 0 4px 6px -2px rgba(0, 0, 0, 0.025) !important;">
                        <form action="{{ route('packages.index') }}" method="GET" class="row g-3 align-items-end">
                            
                            <!-- Search -->
                            <div class="col-md-4">
                                <label class="d-block small text-uppercase text-dark mb-1" style="font-size: 11px; font-weight: 800; letter-spacing: 1.5px;">Search</label>
                                <input type="text" name="q" value="{{ request('q') }}" class="form-control bg-white py-2 shadow-none" placeholder="Where to go?" style="border: 1px solid #dee2e6 !important; box-shadow: none !important;">
                            </div>

                            <!-- Category -->
                            <div class="col-md-3">
                                <label class="d-block small text-uppercase text-dark mb-1" style="font-size: 11px; font-weight: 800; letter-spacing: 1.5px;">Experience</label>
                                <select name="category" class="form-select bg-white py-2 shadow-none" style="border: 1px solid #dee2e6 !important; box-shadow: none !important;">
                                    <option value="">All Categories</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->slug }}" @selected(request('category') === $category->slug)>{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Destination -->
                            <div class="col-md-3">
                                <label class="d-block small text-uppercase text-dark mb-1" style="font-size: 11px; font-weight: 800; letter-spacing: 1.5px;">Destination</label>
                                <select name="destination" class="form-select bg-white py-2 shadow-none" style="border: 1px solid #dee2e6 !important; box-shadow: none !important;">
                                    <option value="">All Destinations</option>
                                    @foreach ($destinations as $destination)
                                        <option value="{{ $destination->slug }}" @selected(request('destination') === $destination->slug)>{{ $destination->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Buttons (Optimized for Mobile & Desktop) -->
                            <div class="col-12 col-md-2 d-flex gap-2">
                                <button type="submit" class="theme-btn btn-sm text-white px-4 py-2 border-0 rounded-3 flex-grow-1" style="background-color: #D8B649;">
                                    <i class="far fa-search me-1"></i> Search
                                </button>
                                @if(request()->hasAny(['q', 'category', 'destination']))
                                    <a href="{{ route('packages.index') }}" class="btn btn-outline-secondary btn-sm py-2 px-3 rounded-3 d-flex align-items-center justify-content-center">
                                        <i class="far fa-undo"></i>
                                    </a>
                                @endif
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- PACKAGES LIST -->
            <div class="row g-4">
                @forelse ($packages as $package)
                    <div class="col-md-6 col-xl-4">
                        @include('frontend.packages.card', ['package' => $package])
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-info">No packages found for the selected filters.</div>
                    </div>
                @endforelse
            </div>

            <!-- "SEE MORE" BUTTON (Small & Compact) -->
            @if ($packages->hasMorePages())
                <div class="row mt-5">
                    <div class="col-12 text-center">
                        <a href="{{ $packages->nextPageUrl() }}" class="theme-btn px-4 py-2 text-white rounded-3 text-decoration-none d-inline-flex align-items-center gap-2" style="background-color: #D8B649; font-size: 13px; font-weight: 600; transition: all 0.3s ease;">
                            <span>See More Packages</span>
                            <i class="far fa-arrow-down" style="font-size: 11px;"></i>
                        </a>
                    </div>
                </div>
            @endif

        </div>
    </div>

@endsection