<!-- breadcrumb -->
<div class="site-breadcrumb" style="background: url(<?php echo e(media($banner ?? null, 'assets/img/breadcrumb/01.png')); ?>)">
    <div class="container">
        <h3 class="breadcrumb-title"><?php echo e($title); ?></h3>
        <ul class="breadcrumb-menu">
            <li><a href="<?php echo e(route('home')); ?>">Home</a></li>
            <?php $__currentLoopData = $crumbs ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $label => $link): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li><a href="<?php echo e($link); ?>"><?php echo e($label); ?></a></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <li class="active"><?php echo e($title); ?></li>
        </ul>
    </div>
</div>
<!-- breadcrumb end -->
<?php /**PATH E:\xampp\htdocs\laravel\goonvacations-new\resources\views/frontend/sections/breadcrumb.blade.php ENDPATH**/ ?>