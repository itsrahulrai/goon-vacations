<?php
    $seo = $seo ?? [];
    $siteName = setting('site_name', 'Go On Vacations');
    $metaTitle = $seo['title'] ?? $siteName;
    $metaDescription = $seo['description'] ?? setting('site_description', 'Go On Vacations is a leading travel and tour agency delivering custom holiday packages, domestic and international tours, adventure trips, and seamless travel booking experiences with professional service and on-time execution.');
    $metaKeywords = $seo['keywords'] ?? setting('home_meta_keywords', 'Go On Vacations, Travel Agency India, Holiday Packages, Tour Operators, Domestic Tours, International Tours, Honeymoon Packages, Adventure Travel, Hotel Booking, Flight Booking, Tourism Company');
    $canonical = $seo['canonical'] ?? url()->current();
    $ogImage = media($seo['og_image'] ?? setting('default_og_image'), 'assets/img/logo/logo2.png');
?>
<!doctype html>
<html lang="en">

<head>
    <!-- meta tags -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1">
    <title><?php echo e($metaTitle); ?></title>
    <meta name="description" content="<?php echo e($metaDescription); ?>">
    <meta name="keywords" content="<?php echo e($metaKeywords); ?>">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="<?php echo e($canonical); ?>">
    <meta name="author" content="<?php echo e($siteName); ?>">

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="<?php echo e($siteName); ?>">
    <meta property="og:title" content="<?php echo e($metaTitle); ?>">
    <meta property="og:description" content="<?php echo e($metaDescription); ?>">
    <meta property="og:url" content="<?php echo e($canonical); ?>">
    <meta property="og:image" content="<?php echo e($ogImage); ?>">
    <meta name="twitter:card" content="summary_large_image">

    <?php if(setting('favicon')): ?>
        <link rel="icon" href="<?php echo e(media(setting('favicon'))); ?>">
    <?php endif; ?>

    <!-- css -->
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/bootstrap.min.css')); ?>" />
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/all-fontawesome.min.css')); ?>" />
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/animate.min.css')); ?>" />
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/magnific-popup.min.css')); ?>" />
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/owl.carousel.min.css')); ?>" />
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/slimselect.min.css')); ?>" />
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/flatpickr.min.css')); ?>" />
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/style.css')); ?>" />
    <?php echo $__env->yieldPushContent('styles'); ?>

    <?php if(setting('google_analytics')): ?>
        <?php echo setting('google_analytics'); ?>

    <?php endif; ?>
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
    <?php echo $__env->make('frontend.partials.header', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <!-- header area end -->

    <main class="main">
        <?php echo $__env->make('frontend.partials.alerts', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <!-- footer area -->
    <?php echo $__env->make('frontend.partials.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <!-- footer area end -->

    <!-- scroll-top -->
    <a href="#" id="scroll-top"><i class="fas fa-arrow-up-long"></i></a>
    <!-- scroll-top end -->

    <!-- js -->
    <script src="<?php echo e(asset('assets/js/jquery-3.7.1.min.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/js/bootstrap.bundle.min.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/js/jquery.magnific-popup.min.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/js/isotope.pkgd.min.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/js/jquery.appear.min.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/js/owl.carousel.min.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/js/counter-up.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/js/wow.min.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/js/slimselect.min.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/js/flatpickr.min.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/js/main.js')); ?>"></script>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>

</html>
<?php /**PATH E:\xampp\htdocs\laravel\goonvacations-new\resources\views/frontend/layouts/app.blade.php ENDPATH**/ ?>