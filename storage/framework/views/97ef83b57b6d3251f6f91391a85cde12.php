<header class="header">
    <!-- header top -->
    <div class="header-top d-none d-lg-block">
        <div class="shape"><img src="<?php echo e(asset('assets/img/shape/03.png')); ?>" alt="" /></div>
        <div class="container">
            <div class="header-top-wrap">
                <div class="header-top-left">
                    <div class="header-top-list">
                        <ul>
                            <li>
                                <a href="mailto:<?php echo e(setting('email', 'sales@goonvacations.in')); ?>"><i
                                        class="far fa-envelopes"></i>
                                    <?php echo e(setting('email', 'sales@goonvacations.in')); ?></a>
                            </li>
                            <li>
                                <a href="tel:<?php echo e(preg_replace('/\s+/', '', setting('phone', '+91-9354821965'))); ?>"><i
                                        class="far fa-phone-volume"></i> <?php echo e(setting('phone', '+91-9354821965')); ?></a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="header-top-right">
                    <div class="header-top-address text-white">
                        <i class="fas fa-map-marker-alt"></i>
                        <?php echo e(setting('address', 'H-120, LG 05 A, DR Business Park, Sector 63, Noida - 201301')); ?>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- header top end -->

    <!-- navbar -->
    <div class="main-navigation">
      <nav class="navbar navbar-expand-lg">
        <div class="container position-relative">
            <!-- Responsive Logo Brand -->
            <a href="<?php echo e(route('home')); ?>" class="navbar-brand d-flex align-items-center">
                <!-- Large Logo for Desktop Screens (Medium screens and up) -->
                <img src="<?php echo e(media(setting('logo'), 'assets/img/logo/logo2.png')); ?>"
                     alt="<?php echo e(setting('site_name', 'Go On Vacations')); ?>"
                     class="img-fluid d-none d-md-block"
                     style="max-height: 86px; width: auto;">

                <!-- Compact Logo for Mobile Screens (Small screens below md) -->
                <img src="<?php echo e(media(setting('logo'), 'assets/img/logo/logo2.png')); ?>"
                     alt="<?php echo e(setting('site_name', 'Go On Vacations')); ?>"
                     class="img-fluid d-block d-md-none"
                     style="max-height: 50px; width: auto;">
            </a>

            <div class="mobile-menu-right">
                <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas"
                    data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar"
                    aria-label="Toggle navigation">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
            </div>

            <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasNavbar">
                <div class="offcanvas-header">
                    <a href="<?php echo e(route('home')); ?>" class="offcanvas-brand" id="offcanvasNavbarLabel">
                        <img src="<?php echo e(media(setting('logo'), 'assets/img/logo/logo2.png')); ?>" alt=""
                            class="img-fluid rounded-3" style="height: 50px; width: auto;" />
                    </a>
                    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close">
                        <i class="far fa-xmark"></i>
                    </button>
                </div>
                <div class="offcanvas-body gap-xl-3">
                    <ul class="navbar-nav m-auto">
                        <?php $__currentLoopData = $headerMenu; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php if($item->children->isNotEmpty()): ?>
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle" href="#"
                                        data-bs-toggle="dropdown"><?php echo e($item->title); ?></a>
                                    <ul class="dropdown-menu fade-down">
                                        <?php $__currentLoopData = $item->children; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $child): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <li>
                                                <a class="dropdown-item" href="<?php echo e($child->link); ?>"
                                                    target="<?php echo e($child->target); ?>"><?php echo e($child->title); ?></a>
                                            </li>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </ul>
                                </li>
                            <?php else: ?>
                                <li class="nav-item">
                                    <a class="nav-link <?php echo e($item->isActive() ? 'active' : ''); ?>"
                                        href="<?php echo e($item->link); ?>"
                                        target="<?php echo e($item->target); ?>"><?php echo e($item->title); ?></a>
                                </li>
                            <?php endif; ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                    <div class="nav-right">
                        <div class="nav-btn d-flex align-items-center gap-2 flex-wrap">
                            
                            <!-- Travel Expert Call Button -->
                            <a href="tel:<?php echo e(preg_replace('/\s+/', '', setting('phone', '+91-9354821965'))); ?>" class="theme-btn travel-call-btn" aria-label="Call travel expert">
                                <span class="travel-icon-circle"><i class="fas fa-headset"></i></span>
                                <div class="travel-text-wrap">
                                    <small>Talk To Travel Expert</small>
                                    <strong><?php echo e(setting('phone', '+91-9354821965')); ?></strong>
                                </div>
                            </a>

                            <!-- Account / Login Button -->
                            <?php if(auth()->guard('web')->check()): ?>
                                <a href="<?php echo e(route('account.dashboard')); ?>" class="theme-btn account-btn">
                                    My Account <i class="fas fa-arrow-right"></i>
                                </a>
                            <?php else: ?>
                                <a href="<?php echo e(route('login')); ?>" class="theme-btn account-btn">
                                    Login <i class="fas fa-arrow-right"></i>
                                </a>
                            <?php endif; ?>

                        </div>
                    </div>
                </div>
            </div>
        </div>
      </nav>
    </div>
    <!-- navbar end-->
</header><?php /**PATH E:\xampp\htdocs\laravel\goonvacations-new\resources\views/frontend/partials/header.blade.php ENDPATH**/ ?>