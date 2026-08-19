@php
    $nav = [
        ['heading' => 'Main'],
        ['label' => 'Dashboard', 'icon' => 'fas fa-gauge-high', 'route' => 'admin.dashboard'],

        ['heading' => 'Catalogue'],
        ['label' => 'Package Categories', 'icon' => 'far fa-layer-group', 'route' => 'admin.categories.index'],
        ['label' => 'Destinations', 'icon' => 'far fa-location-dot', 'route' => 'admin.destinations.index'],
        ['label' => 'Packages', 'icon' => 'far fa-suitcase-rolling', 'route' => 'admin.packages.index'],
        ['label' => 'Cruises', 'icon' => 'far fa-ship', 'route' => 'admin.cruises.index'],
        ['label' => 'Services', 'icon' => 'far fa-concierge-bell', 'route' => 'admin.services.index'],
        ['label' => 'Activities', 'icon' => 'far fa-hiking', 'route' => 'admin.activities.index'],

        ['heading' => 'Homepage'],
        ['label' => 'Hero Slider', 'icon' => 'far fa-images', 'route' => 'admin.sliders.index'],
        ['label' => 'Offer Banners', 'icon' => 'far fa-badge-percent', 'route' => 'admin.offer-banners.index'],
        ['label' => 'About Cards', 'icon' => 'far fa-grid-2', 'route' => 'admin.home-cards.index'],
        ['label' => 'Testimonials', 'icon' => 'far fa-comment-dots', 'route' => 'admin.testimonials.index'],
        ['label' => 'Navigation Menus', 'icon' => 'far fa-bars', 'route' => 'admin.menus.index'],

        ['heading' => 'Sales'],
        ['label' => 'Bookings', 'icon' => 'far fa-calendar-check', 'route' => 'admin.bookings.index'],
        ['label' => 'Payments', 'icon' => 'far fa-credit-card', 'route' => 'admin.payments.index'],
        ['label' => 'Customers', 'icon' => 'far fa-users', 'route' => 'admin.customers.index'],

        ['heading' => 'Content'],
        ['label' => 'Blogs', 'icon' => 'far fa-newspaper', 'route' => 'admin.blogs.index'],
        ['label' => 'Pages', 'icon' => 'far fa-file-lines', 'route' => 'admin.pages.index'],
        ['label' => 'Contact Enquiries', 'icon' => 'far fa-envelope', 'route' => 'admin.enquiries.index'],
        ['label' => 'Newsletter', 'icon' => 'far fa-paper-plane', 'route' => 'admin.newsletters.index'],

        ['heading' => 'System'],
        ['label' => 'Settings', 'icon' => 'far fa-gear', 'route' => 'admin.settings.index'],
        ['label' => 'Roles & Permissions', 'icon' => 'far fa-shield-check', 'route' => 'admin.roles.index'],
        ['label' => 'Admin Users', 'icon' => 'far fa-user-shield', 'route' => 'admin.admins.index'],
    ];
@endphp

<aside class="admin-sidebar">
    <div class="brand">
        <a href="{{ route('admin.dashboard') }}">
            <img class="rounded" src="{{ media(setting('logo'), 'assets/img/logo/logo2.png') }}"
                alt="{{ setting('site_name') }}">
        </a>
    </div>
    <ul class="nav flex-column py-2">
        @foreach ($nav as $item)
            @if (isset($item['heading']))
                <li class="nav-heading">{{ $item['heading'] }}</li>
            @else
                @continue(!Route::has($item['route']))
                @php $base = str_replace('.index', '', $item['route']); @endphp
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs($base . '*') ? 'active' : '' }}"
                        href="{{ route($item['route']) }}">
                        <i class="{{ $item['icon'] }} me-2"></i>{{ $item['label'] }}
                    </a>
                </li>
            @endif
        @endforeach
    </ul>
</aside>
