@php
    $seo = $seo ?? [];
    $siteName = setting('site_name', 'Go On Vacations');
    $metaTitle = $seo['title'] ?? $siteName;
    $metaDescription = $seo['description'] ?? setting('site_description', 'Go On Vacations is a leading travel and tour agency delivering custom holiday packages, domestic and international tours, adventure trips, and seamless travel booking experiences with professional service and on-time execution.');
    $metaKeywords = $seo['keywords'] ?? setting('home_meta_keywords', 'Go On Vacations, Travel Agency India, Holiday Packages, Tour Operators, Domestic Tours, International Tours, Honeymoon Packages, Adventure Travel, Hotel Booking, Flight Booking, Tourism Company');
    $canonical = $seo['canonical'] ?? url()->current();
    $ogImage = media($seo['og_image'] ?? setting('default_og_image'), 'assets/img/logo/logo2.png');
@endphp
<!doctype html>
<html lang="en">

<head>
    <!-- meta tags -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1">
    <title>{{ $metaTitle }}</title>
    <meta name="description" content="{{ $metaDescription }}">
    <meta name="keywords" content="{{ $metaKeywords }}">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="{{ $canonical }}">
    <meta name="author" content="{{ $siteName }}">

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:title" content="{{ $metaTitle }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:url" content="{{ $canonical }}">
    <meta property="og:image" content="{{ $ogImage }}">
    <meta name="twitter:card" content="summary_large_image">

    @if (setting('favicon'))
        <link rel="icon" href="{{ media(setting('favicon')) }}">
    @endif

    <!-- css -->
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/all-fontawesome.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/animate.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/magnific-popup.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/owl.carousel.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/slimselect.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/flatpickr.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}" />
    @stack('styles')

    @if (setting('google_analytics'))
        {!! setting('google_analytics') !!}
    @endif
</head>

<body class="h-bg">
    <!-- preloader -->
    <!-- <div class="preloader">
        <div class="loader-ripple">
            <div></div>
            <div></div>
        </div>
    </div> -->
    <!-- preloader end -->

    <!-- header area -->
    @include('frontend.partials.header')
    <!-- header area end -->

    <main class="main">
        @include('frontend.partials.alerts')

        @yield('content')
    </main>

    <!-- footer area -->
    @include('frontend.partials.footer')
    <!-- footer area end -->

    <!-- scroll-top -->
    <a href="#" id="scroll-top"><i class="fas fa-arrow-up-long"></i></a>
    <!-- scroll-top end -->

    <!-- js -->
    <script src="{{ asset('assets/js/jquery-3.7.1.min.js') }}"></script>
    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/jquery.magnific-popup.min.js') }}"></script>
    <script src="{{ asset('assets/js/isotope.pkgd.min.js') }}"></script>
    <script src="{{ asset('assets/js/jquery.appear.min.js') }}"></script>
    <script src="{{ asset('assets/js/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('assets/js/counter-up.js') }}"></script>
    <script src="{{ asset('assets/js/wow.min.js') }}"></script>
    <script src="{{ asset('assets/js/slimselect.min.js') }}"></script>
    <script src="{{ asset('assets/js/flatpickr.min.js') }}"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script>
    @stack('scripts')
</body>

</html>
