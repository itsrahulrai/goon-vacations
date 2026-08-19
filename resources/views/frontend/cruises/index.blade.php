@extends('frontend.layouts.app')

@section('content')

    @include('frontend.sections.breadcrumb', ['title' => 'Cruises'])

    <div class="tour-area py-120">
        <div class="container">
            <div class="row g-4">
                @forelse ($cruises as $cruise)
                    <div class="col-md-6 col-lg-4">
                        <div class="tour-item">
                            @if ($cruise->badge)
                                <span class="tour-badge" style="background: #17a2b8;">{{ $cruise->badge }}</span>
                            @endif
                            <div class="tour-img">
                                <img src="{{ media($cruise->thumbnail ?: $cruise->banner) }}" alt="{{ $cruise->name }}" />
                                <img class="shape" src="{{ asset('assets/img/shape/01.png') }}" alt="" />
                            </div>
                            <div class="tour-content">
                                <h4 class="tour-title"><a href="{{ $cruise->url }}">{{ $cruise->name }}</a></h4>
                                @if ($cruise->location)
                                    <p class="tour-location"><i class="far fa-location-dot"></i> {{ $cruise->location }}</p>
                                @endif
                                <div class="tour-bottom">
                                    <a href="{{ $cruise->url }}" class="theme-btn">See More<i class="fas fa-arrow-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12"><div class="alert alert-info">No cruises available right now.</div></div>
                @endforelse
            </div>
            <div class="mt-4">{{ $cruises->links() }}</div>
        </div>
    </div>

@endsection
