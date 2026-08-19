<!-- footer area -->
<footer class="footer-area fta-2 light">
    <div class="footer-shape">
        <img class="shape-1" src="{{ asset('assets/img/shape/05.webp') }}" alt="" />
        <img class="shape-2" src="{{ asset('assets/img/shape/06.webp') }}" alt="" />
        <img class="shape-3" src="{{ asset('assets/img/shape/07.webp') }}" alt="" />
    </div>
    <div class="footer-widget">
        <div class="container">
            <div class="footer-widget-wrap pt-100">
                <div class="row g-4">
                    <div class="col-lg-5">
                        <div class="footer-widget-box about-us">
                            <a href="{{ route('home') }}" class="footer-logo">
                                <img src="{{ media(setting('footer_logo') ?: setting('logo'), 'assets/img/logo/logo2.png') }}"
                                    alt="" class="img-fluid rounded-3"class="img-fluid"
                                     style="max-height:86px; width: auto;"/>
                            </a>
                            <p>{{ setting('footer_about', 'Welcome to Go On Vacations, your trusted travel partner for unforgettable journeys, handcrafted itineraries, personalized tours, premium accommodations, and seamless travel experiences designed around your dreams.') }}
                            </p>

                            @php
                                $socials = collect([
                                    'facebook' => 'fab fa-facebook-f',
                                    'twitter' => 'fab fa-x-twitter',
                                    'linkedin' => 'fab fa-linkedin-in',
                                    'instagram' => 'fab fa-instagram',
                                    'youtube' => 'fab fa-youtube',
                                ])->filter(fn($icon, $key) => filled(setting($key)));
                            @endphp

                            @if ($socials->isNotEmpty())
                                <div class="footer-download mt-4">
                                    <h4>Follow Us</h4>
                                    <ul class="footer-social">
                                        @foreach ($socials as $key => $icon)
                                            <li><a href="{{ setting($key) }}" target="_blank" rel="noopener"><i
                                                        class="{{ $icon }}"></i></a></li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="col-6 col-lg-2">
                        <div class="footer-widget-box list">
                            <h4 class="footer-widget-title">Company</h4>
                            <ul class="footer-list">
                                @foreach ($footerCompanyMenu as $item)
                                    <li>
                                        <a href="{{ $item->link }}" target="{{ $item->target }}"><i
                                                class="far fa-angle-double-right"></i>{{ $item->title }}</a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                    <div class="col-6 col-lg-2">
                        <div class="footer-widget-box list">
                            <h4 class="footer-widget-title">Destinations</h4>
                            <ul class="footer-list">
                                @foreach ($footerDestinationMenu as $item)
                                    <li>
                                        <a href="{{ $item->link }}" target="{{ $item->target }}"><i
                                                class="far fa-angle-double-right"></i>{{ $item->title }}</a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="footer-widget-box">
                            <h4 class="footer-widget-title">Get In Touch</h4>
                            <div class="footer-contact">
                                <div class="footer-contact-item">
                                    <div class="icon">
                                        <img src="{{ asset('assets/img/icon/address.svg') }}" alt="" />
                                    </div>
                                    <div class="content">
                                        <h5>Office Address</h5>
                                        <div class="d-flex flex-column gap-2">
                                            <p class="mb-0">
                                                {{ setting('address', 'H-120, LG 05 A, DR Business Park, Sector 63, Noida - 201301') }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="footer-contact-item">
                                    <div class="icon">
                                        <img src="{{ asset('assets/img/icon/call.svg') }}" alt="" />
                                    </div>
                                    <div class="content">
                                        <h5>Call Us</h5>
                                        <div class="d-flex flex-column gap-2">
                                            <a
                                                href="tel:{{ preg_replace('/\D+/', '', setting('phone', '+919354821965')) }}">{{ setting('phone', '+91-9354821965') }}</a>
                                            @if (setting('phone_alt'))
                                                <a
                                                    href="tel:{{ preg_replace('/\D+/', '', setting('phone_alt')) }}">{{ setting('phone_alt') }}</a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="footer-contact-item">
                                    <div class="icon">
                                        <img src="{{ asset('assets/img/icon/email.svg') }}" alt="" />
                                    </div>
                                    <div class="content">
                                        <h5>Mail Us</h5>
                                        <a
                                            href="mailto:{{ setting('email', 'sales@goonvacations.in') }}">{{ setting('email', 'sales@goonvacations.in') }}</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container">
        <div class="copyright text-center">
            <p class="copyright-text">&copy; Copyright <span id="date">{{ date('Y') }}</span>
                <a href="{{ route('home') }}"> {{ setting('copyright', 'GO ON Vacations') }} </a> All Rights Reserved.
                |
                Developed By <a href="{{ setting('developed_by_url', 'https://hoverbusinessservices.com/') }}"
                    target="_blank" rel="noopener">{{ setting('developed_by', 'Hover Business Services LLP') }}</a>
            </p>
        </div>
    </div>
</footer>
<!-- footer area end -->
