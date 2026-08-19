{{-- Reusable tour carousel used by both the International and Domestic homepage sections --}}
<div class="tour-area {{ $bg ? 'bg' : '' }} pt-90 pb-100" @if ($bg) style="background-color: #FFF8EE;" @endif>
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="site-heading inline wow fadeInDown" data-wow-delay=".2s">
                    <div>
                        <span class="site-title-tagline">
                            <i class="{{ $taglineIcon }}"></i>{{ $tagline }}
                        </span>
                        <h3 class="site-title">{{ $heading }}</h3>
                    </div>
                    <div>
                        <a href="{{ route('packages.index') }}" class="theme-btn">
                            View All Tours <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="tour-slider owl-carousel owl-theme wow fadeInUp" data-wow-delay=".2s">
            @foreach ($items as $item)
                <div class="item">
                    <div class="tour-item">
                        @if ($item->badge)
                            <span class="tour-badge" style="background: {{ $item->badge_color ?: '#28a745' }};">{{ $item->badge }}</span>
                        @endif
                        <div class="tour-img">
                            <a href="#" class="favorite"><i class="far fa-heart"></i></a>
                            <img src="{{ media($item->thumbnail ?: $item->image) }}" alt="{{ $item->name }}" />
                            <img class="shape" src="{{ asset('assets/img/shape/01.png') }}" alt="" />
                        </div>
                        <div class="tour-content">
                            <h4 class="tour-title"><a href="{{ $item->url }}">{{ $item->name }}</a></h4>
                            @if ($item->tagline)
                                <p class="tour-location"><i class="far fa-location-dot"></i> {{ $item->tagline }}</p>
                            @endif

                            <div class="tour-bottom">
                                <a href="{{ $item->url }}" class="theme-btn">See More<i class="fas fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
