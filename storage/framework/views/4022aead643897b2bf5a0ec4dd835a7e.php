
<div class="tour-area <?php echo e($bg ? 'bg' : ''); ?> pt-90 pb-100" <?php if($bg): ?> style="background-color: #FFF8EE;" <?php endif; ?>>
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="site-heading inline wow fadeInDown" data-wow-delay=".2s">
                    <div>
                        <span class="site-title-tagline">
                            <i class="<?php echo e($taglineIcon); ?>"></i><?php echo e($tagline); ?>

                        </span>
                        <h3 class="site-title"><?php echo e($heading); ?></h3>
                    </div>
                    <div>
                        <a href="<?php echo e(route('packages.index')); ?>" class="theme-btn">
                            View All Tours <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="tour-slider owl-carousel owl-theme wow fadeInUp" data-wow-delay=".2s">
            <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="item">
                    <div class="tour-item">
                        <?php if($item->badge): ?>
                            <span class="tour-badge" style="background: <?php echo e($item->badge_color ?: '#28a745'); ?>;"><?php echo e($item->badge); ?></span>
                        <?php endif; ?>
                        <div class="tour-img">
                            <a href="#" class="favorite"><i class="far fa-heart"></i></a>
                            <img src="<?php echo e(media($item->thumbnail ?: $item->image)); ?>" alt="<?php echo e($item->name); ?>" />
                            <img class="shape" src="<?php echo e(asset('assets/img/shape/01.png')); ?>" alt="" />
                        </div>
                        <div class="tour-content">
                            <h4 class="tour-title"><a href="<?php echo e($item->url); ?>"><?php echo e($item->name); ?></a></h4>
                            <?php if($item->tagline): ?>
                                <p class="tour-location"><i class="far fa-location-dot"></i> <?php echo e($item->tagline); ?></p>
                            <?php endif; ?>

                            <div class="tour-bottom">
                                <a href="<?php echo e($item->url); ?>" class="theme-btn">See More<i class="fas fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</div>
<?php /**PATH E:\xampp\htdocs\laravel\goonvacations-new\resources\views/frontend/sections/tour-slider.blade.php ENDPATH**/ ?>