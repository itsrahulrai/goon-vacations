<?php $__env->startSection('content'); ?>

    <!-- hero area -->
    <section class="hero-section hs-2">
        <div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel">

            <!-- Indicators -->
            <div class="carousel-indicators">
                <?php $__currentLoopData = $sliders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $slide): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="<?php echo e($i); ?>" class="<?php echo e($i === 0 ? 'active' : ''); ?>"></button>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

            <!-- Slides -->
            <div class="carousel-inner">
                <?php $__currentLoopData = $sliders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $slide): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="carousel-item <?php echo e($i === 0 ? 'active' : ''); ?>">
                        <?php if($slide->link): ?>
                            <a href="<?php echo e($slide->link); ?>">
                                <img src="<?php echo e(media($slide->image)); ?>" class="d-block w-100" alt="<?php echo e($slide->title ?: 'Banner '.($i + 1)); ?>">
                            </a>
                        <?php else: ?>
                            <img src="<?php echo e(media($slide->image)); ?>" class="d-block w-100" alt="<?php echo e($slide->title ?: 'Banner '.($i + 1)); ?>">
                        <?php endif; ?>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
                            <a href="<?php echo e(route('packages.index')); ?>" class="theme-btn">Explore Tours<i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="activity-slider owl-carousel owl-theme wow fadeInUp" data-wow-delay=".2s">
                <?php $__currentLoopData = $homeDestinations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $destination): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="item">
                        <div class="activity-item">
                            <div class="activity-img">
                                <div class="ani-img">
                                    <img src="<?php echo e(media($destination->image)); ?>" alt="<?php echo e($destination->name); ?>" />
                                </div>
                                <div class="activity-content">
                                    <div class="icon">
                                        <img src="<?php echo e(media($destination->icon, 'assets/img/icon/hiking.svg')); ?>" alt="" />
                                    </div>
                                    <h4><a href="<?php echo e($destination->url); ?>"><?php echo e($destination->name); ?></a></h4>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
                        <a href="<?php echo e(route('contact')); ?>" class="theme-btn">Explore All Deals<i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>

                <!-- Right Side: Offer Cards Slider -->
                <div class="col-lg-8">
                    <div class="banner-slider owl-carousel owl-theme row g-4 wow fadeInUp" data-wow-delay=".2s">
                        <?php $__currentLoopData = $offers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $offer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="item col-12">
                                <div class="banner-item">
                                    <div class="banner-img">
                                        <?php if($offer->link): ?>
                                            <a href="<?php echo e($offer->link); ?>"><img src="<?php echo e(media($offer->image)); ?>" alt="<?php echo e($offer->title ?: 'Special Travel Offer'); ?>" /></a>
                                        <?php else: ?>
                                            <img src="<?php echo e(media($offer->image)); ?>" alt="<?php echo e($offer->title ?: 'Special Travel Offer'); ?>" />
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
                            <h3 class="site-title"><?php echo e(setting('home_about_title', 'YOUR JOURNEY AWAITS')); ?></h3>
                        </div>
                        <div class="row g-lg-5">
                            <div class="col-lg-4">
                                <div class="img-1 wow fadeInUp d-none d-lg-block" data-wow-delay=".4s">
                                    <div class="ani-img">
                                        <img src="<?php echo e(media(setting('home_about_image'), 'assets/img/about/002.png')); ?>" alt="Happy travelers exploring breathtaking destinations with Go On Vacations" />
                                    </div>
                                </div>
                                <div class="ani-shape">
                                    <img class="ani-transY" src="<?php echo e(asset('assets/img/shape/08.png')); ?>" alt="" />
                                </div>
                            </div>
                            <div class="col-lg-8">
                                <div class="about-content my-0 wow fadeInUp" data-wow-delay=".6s">
                                    <p class="about-text"><?php echo e(setting('home_about_text', 'Welcome to Go On Vacations, where your ultimate travel journey begins. For decades, we have been dedicated to turning wanderlust into reality by designing seamless, personalized, and inspiring travel experiences tailored precisely to your dreams.')); ?></p>
                                    <div class="about-content-wrap">
                                        <div class="about-item">
                                            <div class="icon">
                                                <img src="<?php echo e(asset('assets/img/icon/guide.svg')); ?>" alt="Expert Tour Guide Icon" />
                                            </div>
                                            <div class="content">
                                                <h4>Trusted Travel Experts</h4>
                                                <p>Your journey, elevated by insider knowledge and seamless guidance.</p>
                                            </div>
                                        </div>
                                        <div class="about-list">
                                            <ul>
                                                <li>
                                                    <img src="<?php echo e(asset('assets/img/icon/check.svg')); ?>" alt="Check Icon" />
                                                    <p>Best Price Guarantee</p>
                                                </li>
                                                <li>
                                                    <img src="<?php echo e(asset('assets/img/icon/check.svg')); ?>" alt="Check Icon" />
                                                    <p>Easy &amp; Quick Booking</p>
                                                </li>
                                                <li>
                                                    <img src="<?php echo e(asset('assets/img/icon/check.svg')); ?>" alt="Check Icon" />
                                                    <p>Customer Care 24/7</p>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                    <a href="<?php echo e(url('/about')); ?>" class="theme-btn">About Us More<i class="fas fa-arrow-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="about-right position-relative wow fadeInRight" data-wow-delay=".2s">
                        <div class="row g-3 pt-3">
                            <?php
                                $smallCards = $aboutCards->where('featured', false)->values();
                                $wideCards = $aboutCards->where('featured', true)->values();
                                $columns = $smallCards->chunk((int) ceil(max($smallCards->count(), 1) / 2));
                            ?>

                            <?php $__currentLoopData = $columns; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $column): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="col-6">
                                    <?php $__currentLoopData = $column; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $card): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="destination-card <?php echo e($loop->last ? '' : 'mb-3'); ?>">
                                            <div class="ani-img">
                                                <img src="<?php echo e(media($card->image)); ?>" alt="<?php echo e($card->title); ?>" />
                                            </div>
                                            <div class="destination-overlay"></div>
                                            <div class="destination-content">
                                                <div class="destination-info">
                                                    <span class="destination-title"><?php echo e($card->title); ?></span>
                                                    <span class="destination-subtitle"><?php echo e($card->subtitle); ?></span>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                            <?php $__currentLoopData = $wideCards; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $card): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="col-12">
                                    <div class="destination-card featured-card mb-3">
                                        <div class="ani-img">
                                            <img src="<?php echo e(media($card->image)); ?>" alt="<?php echo e($card->title); ?>" />
                                        </div>
                                        <div class="destination-overlay"></div>
                                        <div class="destination-content destination-content-featured">
                                            <div class="destination-info">
                                                <h4 class="destination-featured-title"><?php echo e($card->title); ?></h4>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- about area end -->

    <!-- International tour-area -->
    <?php echo $__env->make('frontend.sections.tour-slider', [
        'items' => $intlDestinations,
        'tagline' => 'International Tours',
        'taglineIcon' => 'far fa-globe',
        'heading' => "Explore the World's Top Destinations",
        'bg' => true,
    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <!-- International tour-area end -->

    <!-- Domestic tour-area -->
    <?php echo $__env->make('frontend.sections.tour-slider', [
        'items' => $domesticDestinations,
        'tagline' => 'Domestic Tours',
        'taglineIcon' => 'far fa-map-location-dot',
        'heading' => "Explore India's Top Destinations",
        'bg' => false,
    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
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
                <?php $__currentLoopData = $activities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $activity): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="col">
                        <div class="visa-item">
                            <div class="visa-img">
                                <img src="<?php echo e(media($activity->image)); ?>" alt="<?php echo e($activity->name); ?>" />
                            </div>
                            <div class="visa-content">
                                <h4><a href="<?php echo e($activity->link ? url($activity->link) : '#'); ?>"><?php echo e($activity->name); ?></a></h4>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
                                <img src="<?php echo e(asset('assets/img/testimonial/06.png')); ?>" alt="" />
                            </div>
                        </div>
                        <div class="content">
                            <div class="travel-elite-badge">
                                <div class="content">
                                    <p><?php echo e(setting('testimonial_badge_text', 'Making Every Trip Simple, Safe, and Unforgettable')); ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-9">
                    <div class="testimonial-slider owl-carousel owl-theme wow fadeInUp" data-wow-delay=".1s">
                        <?php $__currentLoopData = $testimonials; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $testimonial): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="testimonial-item">
                                <div class="content">
                                    <div class="icon">
                                        <img src="<?php echo e(asset('assets/img/icon/quote.svg')); ?>" alt="" />
                                    </div>
                                    <div class="rating">
                                        <?php for($i = 0; $i < (int) $testimonial->rating; $i++): ?>
                                            <i class="fas fa-star"></i>
                                        <?php endfor; ?>
                                    </div>
                                    <div class="quote">
                                        <p><?php echo e($testimonial->quote); ?></p>
                                    </div>
                                    <div class="bottom">
                                        <div class="author">
                                            <div class="author-img">
                                                <img src="<?php echo e(media($testimonial->image, 'assets/img/testimonial/01.jpg')); ?>" alt="<?php echo e($testimonial->name); ?>" />
                                            </div>
                                            <div class="author-info">
                                                <h4><?php echo e($testimonial->name); ?></h4>
                                                <p><?php echo e($testimonial->designation ?: 'Customer'); ?></p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <!-- testimonial-area end -->

<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\xampp\htdocs\laravel\goonvacations-new\resources\views/frontend/home.blade.php ENDPATH**/ ?>