<?php $__env->startSection('content'); ?>

    <?php echo $__env->make('frontend.sections.breadcrumb', [
        'title' => $package->destination->name ?? $package->name,
        'banner' => null,
    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <!-- tour-single -->
    <div class="tour-single py-120">
        <div class="container">
            <div class="row g-4 g-lg-5">

                <!-- Main Content Column -->
                <div class="col-lg-8 order-1 order-lg-1">
                    <div class="tour-single-wrap">

                        <?php if($package->galleries->isNotEmpty()): ?>
                            <div class="tour-single-slider owl-carousel owl-theme overflow-hidden rounded shadow-sm">
                                <?php $__currentLoopData = $package->galleries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $image): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <img src="<?php echo e(media($image->image)); ?>" alt="<?php echo e($image->alt ?: $package->name); ?>" />
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        <?php elseif($package->banner): ?>
                            <div class="tour-single-slider owl-carousel owl-theme overflow-hidden rounded shadow-sm">
                                <img src="<?php echo e(media($package->banner)); ?>" alt="<?php echo e($package->name); ?>" />
                            </div>
                        <?php endif; ?>

                        <!-- .tour-single-top with standard rounded styling applied -->
                        <div class="tour-single-top p-4 rounded shadow-sm mt-4" style="background: linear-gradient(135deg, #071B2B 0%, #0c2d48 100%); border: 1px solid rgba(255, 255, 255, 0.1);">
                            <div class="top-info mb-3">
                                <h4 class="title text-white fw-bold mb-2" style="font-size: 24px; letter-spacing: -0.5px;"><?php echo e($package->name); ?></h4>
                                <?php if($package->location): ?>
                                    <p class="location text-light mb-2"><i class="far fa-location-dot"></i> <?php echo e($package->location); ?></p>
                                <?php endif; ?>

                                <?php if($package->price || $package->starting_price): ?>
                                    <div class="d-flex align-items-center gap-2 mt-2">
                                        <span class="badge px-2 py-1 rounded" style="background: rgba(229, 184, 56, 0.2); color: #E5B838;"><i class="fas fa-percent"></i></span>
                                        <span class="text-light fw-semibold" style="font-size: 15px;">Starting Price:</span>
                                        <span class="fw-bold" style="color: #E5B838; font-size: 18px;">Rs. <?php echo e(number_format($package->price ?? $package->starting_price)); ?>/- Per Person</span>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <!-- Action Buttons with updated color harmony (#E5B838) -->
                            <div class="d-flex flex-wrap justify-content-start align-items-center gap-3 pt-2">
                                <!-- Book Now Button -->
                                <a href="<?php echo e(route('booking.create', ['type' => 'package', 'slug' => $package->slug])); ?>" class="btn d-inline-flex align-items-center justify-content-between p-1 ps-4 fw-bold rounded text-white text-decoration-none shadow-sm" style="background: #E5B838; border: none; min-width: 190px;">
                                    <span>Book Now</span>
                                    <span class="d-inline-flex align-items-center justify-content-center text-white rounded ms-3" style="width: 38px; height: 38px; background: rgba(7, 27, 43, 0.25);">
                                        <i class="fas fa-arrow-right" style="font-size: 14px; color: #ffffff;"></i>
                                    </span>
                                </a>

                                <?php if(auth()->guard('web')->check()): ?>
                                    <form action="<?php echo e(route('account.wishlist.toggle')); ?>" method="POST" class="mb-0">
                                        <?php echo csrf_field(); ?>
                                        <input type="hidden" name="type" value="package">
                                        <input type="hidden" name="id" value="<?php echo e($package->id); ?>">
                                        <button type="submit" class="btn rounded px-4 py-3 fw-bold text-white shadow-sm" style="background: rgba(255, 255, 255, 0.1); border: 1px solid rgba(255, 255, 255, 0.2);">
                                            <i class="far fa-heart me-1" style="color: #E5B838;"></i>
                                            <?php echo e(auth('web')->user()->hasWished($package->getMorphClass(), $package->id) ? 'Remove from Wishlist' : 'Add to Wishlist'); ?>

                                        </button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="tour-single-info">
                            <div class="row g-4">
                                <div class="col-md-6 col-lg-3">
                                    <div class="feature">
                                        <div class="icon">
                                            <i class="far fa-clock"></i>
                                        </div>
                                        <div class="content">
                                            <h6>Duration</h6>
                                            <span><?php echo e($package->duration ?: ($package->days ? $package->days.' Days' : 'Flexible')); ?></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 col-lg-3">
                                    <div class="feature">
                                        <div class="icon">
                                            <i class="far fa-calendar-days"></i>
                                        </div>
                                        <div class="content">
                                            <h6>Date</h6>
                                            <span><?php echo e($package->date_text ?: 'Flexible Dates'); ?></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 col-lg-3">
                                    <div class="feature">
                                        <div class="icon">
                                            <i class="far fa-users"></i>
                                        </div>
                                        <div class="content">
                                            <h6>Group Size</h6>
                                            <span><?php echo e($package->group_size ?: 'Customizable'); ?></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 col-lg-3">
                                    <div class="feature">
                                        <div class="icon">
                                            <i class="far fa-earth-americas"></i>
                                        </div>
                                        <div class="content">
                                            <h6>Tour Type</h6>
                                            <span><?php echo e($package->package_type ?: 'Holiday / Adventure'); ?></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="tour-details">
                            <h4 class="mb-3">Description</h4>
                            <?php echo $package->description; ?>


                            <?php $__currentLoopData = $package->groupedHighlights(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $groupTitle => $items): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="tour-highlight <?php echo e($loop->first ? '' : 'mt-4'); ?>">
                                    <h5><?php echo e($groupTitle ?: 'Highlights'); ?></h5>
                                    <div class="row">
                                        <?php if($items->count() > 3): ?>
                                            <?php $__currentLoopData = $items->chunk((int) ceil($items->count() / 2)); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $chunk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <div class="col-lg-6">
                                                    <ul class="list">
                                                        <?php $__currentLoopData = $chunk; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                            <li><?php echo e($item->content); ?></li>
                                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                    </ul>
                                                </div>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        <?php else: ?>
                                            <div class="col-lg-12">
                                                <ul class="list">
                                                    <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                        <li><?php echo e($item->content); ?></li>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                </ul>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                            <?php if($package->inclusions()->isNotEmpty() || $package->exclusions()->isNotEmpty()): ?>
                                <div class="row mt-4">
                                    <div class="col-lg-6">
                                        <div class="list-included">
                                            <h5>Included</h5>
                                            <ul class="list">
                                                <?php $__currentLoopData = $package->inclusions(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <li><?php echo e($item->content); ?></li>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="list-notincluded">
                                            <h5>Not Included</h5>
                                            <ul class="list">
                                                <?php $__currentLoopData = $package->exclusions(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <li><?php echo e($item->content); ?></li>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>

                        <?php if($package->hotels->isNotEmpty()): ?>
                            <div class="tour-details mt-4">
                                <h4 class="mb-3">Hotels</h4>
                                <div class="table-responsive">
                                    <table class="table table-bordered align-middle">
                                        <thead>
                                            <tr>
                                                <th>Hotel</th>
                                                <th>Category</th>
                                                <th>Room Type</th>
                                                <th>Nights</th>
                                                <th>Meal Plan</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $__currentLoopData = $package->hotels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hotel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <tr>
                                                    <td><?php echo e($hotel->hotel_name); ?></td>
                                                    <td><?php echo e($hotel->hotel_category); ?></td>
                                                    <td><?php echo e($hotel->room_type); ?></td>
                                                    <td><?php echo e($hotel->nights); ?></td>
                                                    <td><?php echo e($hotel->meal_plan); ?></td>
                                                </tr>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        <?php endif; ?>

                        <?php if($package->itineraries->isNotEmpty()): ?>
                            <div class="itinerary-wrap mt-4">
                                <h4 class="my-3">Tour Plan</h4>
                                <div class="itinerary-content-box">
                                    <?php $__currentLoopData = $package->itineraries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $day): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="itinerary-single-box <?php echo e($loop->last ? 'pb-0' : ''); ?>">
                                            <span><?php echo e(str_pad($day->day_number, 2, '0', STR_PAD_LEFT)); ?></span>
                                            <?php if($day->time_slot): ?>
                                                <h4><?php echo e($day->time_slot); ?></h4>
                                            <?php endif; ?>
                                            <h3><?php echo e($day->title); ?></h3>
                                            <p><?php echo e($day->description); ?></p>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            </div>
                        <?php endif; ?>

                        <?php if($package->departures->isNotEmpty()): ?>
                            <div class="tour-details mt-4">
                                <h4 class="mb-3">Departure Dates</h4>
                                <div class="row g-3">
                                    <?php $__currentLoopData = $package->departures; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $departure): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="col-md-6 col-lg-4">
                                            <div class="p-3 rounded border bg-light d-flex align-items-center justify-content-between shadow-sm">
                                                <div class="d-flex align-items-center">
                                                    <div class="rounded text-white d-flex align-items-center justify-content-center me-3 shadow-sm" style="width: 40px; height: 40px; font-size: 16px; background: #071B2B;">
                                                        <i class="far fa-calendar-alt" style="color: #E5B838;"></i>
                                                    </div>
                                                    <div>
                                                        <span class="d-block fw-bold text-dark" style="font-size: 14px;"><?php echo e($departure->departure_date->format('d M Y')); ?></span>
                                                        <small class="text-muted">Available Date</small>
                                                    </div>
                                                </div>
                                                <?php if($departure->price): ?>
                                                    <span class="fw-bold" style="font-size: 14px; color: #071B2B;"><?php echo e(money($departure->price)); ?></span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            </div>
                        <?php endif; ?>

                        <!-- Clean Minimalist Tabs Layout for Policies & Notes with Dynamic Underline JS -->
                        <?php
                            $policyItems = [];
                            foreach (['terms_conditions' => ['label' => 'Terms & Conditions', 'icon' => 'far fa-file-contract'], 'important_notes' => ['label' => 'Important Notes', 'icon' => 'far fa-circle-exclamation'], 'cancellation_policy' => ['label' => 'Cancellation Policy', 'icon' => 'far fa-ban'], 'payment_policy' => ['label' => 'Payment Policy', 'icon' => 'far fa-credit-card']] as $field => $meta) {
                                if (filled($package->{$field})) {
                                    $policyItems[$field] = $meta;
                                }
                            }
                        ?>

                        <?php if(!empty($policyItems)): ?>
                            <div class="tour-details mt-4">
                                <h4 class="mb-3">Important Information & Policies</h4>
                                
                                <ul class="nav nav-tabs border-bottom mb-3 position-relative" id="policyTab" role="tablist">
                                    <?php $__currentLoopData = $policyItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $field => $meta): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link px-3 py-2 fw-semibold border-0 bg-transparent position-relative <?php echo e($loop->first ? 'active text-dark' : 'text-muted'); ?>" id="<?php echo e($field); ?>-tab" data-bs-toggle="tab" data-bs-target="#<?php echo e($field); ?>" type="button" role="tab" aria-controls="<?php echo e($field); ?>" aria-selected="<?php echo e($loop->first ? 'true' : 'false'); ?>" style="font-size: 14px;">
                                                <i class="<?php echo e($meta['icon']); ?> me-1" style="<?php echo e($loop->first ? 'color: #E5B838;' : ''); ?>"></i> <?php echo e($meta['label']); ?>

                                            </button>
                                        </li>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    <!-- Moving underline indicator -->
                                    <span id="tab-indicator" class="position-absolute bottom-0 bg-dark" style="height: 3px; border-radius: 2px 2px 0 0; background-color: #071B2B !important; transition: all 0.3s ease;"></span>
                                </ul>

                                <div class="tab-content pt-2 pb-3 px-1" id="policyTabContent">
                                    <?php $__currentLoopData = $policyItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $field => $meta): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="tab-pane fade <?php echo e($loop->first ? 'show active' : ''); ?>" id="<?php echo e($field); ?>" role="tabpanel" aria-labelledby="<?php echo e($field); ?>-tab">
                                            <?php echo $package->{$field}; ?>

                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            </div>

                            <?php $__env->startPush('scripts'); ?>
                            <script>
                                document.addEventListener("DOMContentLoaded", function() {
                                    const tabs = document.querySelectorAll('#policyTab button[data-bs-toggle="tab"]');
                                    const indicator = document.getElementById('tab-indicator');

                                    function updateIndicator(activeTab) {
                                        const tabRect = activeTab.getBoundingClientRect();
                                        const parentRect = activeTab.closest('ul').getBoundingClientRect();
                                        indicator.style.left = (activeTab.offsetLeft) + 'px';
                                        indicator.style.width = activeTab.offsetWidth + 'px';
                                    }

                                    // Initialize on load
                                    const activeBtn = document.querySelector('#policyTab button.active');
                                    if (activeBtn) {
                                        updateIndicator(activeBtn);
                                    }

                                    // Update on click
                                    tabs.forEach(tab => {
                                        tab.addEventListener('shown.bs.tab', function (e) {
                                            tabs.forEach(t => {
                                                t.classList.remove('text-dark');
                                                t.classList.add('text-muted');
                                                let icon = t.querySelector('i');
                                                if(icon) icon.style.color = '';
                                            });
                                            e.target.classList.remove('text-muted');
                                            e.target.classList.add('text-dark');
                                            let activeIcon = e.target.querySelector('i');
                                            if(activeIcon) activeIcon.style.color = '#E5B838';

                                            updateIndicator(e.target);
                                        });
                                    });
                                });
                            </script>
                            <?php $__env->stopPush(); ?>
                        <?php endif; ?>

                        <?php if($package->faqs->isNotEmpty()): ?>
                            <div class="faq-area pt-40">
                                <h4 class="mb-4">FAQ - General Tour Information</h4>
                                <div class="faq-content">
                                    <div class="accordion" id="accordionExample">
                                        <?php $__currentLoopData = $package->faqs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $faq): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <div class="accordion-item">
                                                <h4 class="accordion-header" id="heading<?php echo e($faq->id); ?>">
                                                    <button class="accordion-button <?php echo e($loop->first ? '' : 'collapsed'); ?>" type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?php echo e($faq->id); ?>">
                                                        <span><i class="far fa-question"></i></span> <?php echo e($faq->question); ?>

                                                    </button>
                                                </h4>
                                                <div id="collapse<?php echo e($faq->id); ?>" class="accordion-collapse collapse <?php echo e($loop->first ? 'show' : ''); ?>" data-bs-parent="#accordionExample">
                                                    <div class="accordion-body">
                                                        <?php echo $faq->answer; ?>

                                                    </div>
                                                </div>
                                            </div>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>

                    </div>
                </div>

                <!-- Sidebar Support -->
                <?php echo $__env->make('frontend.partials.support-sidebar', ['subject' => $package->name.' Enquiry'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

            </div>

            <?php if($related->isNotEmpty()): ?>
                <div class="row mt-5" style="background:#FFF8EE; padding: 36px 28px; border-radius: 8px; box-shadow: 0 12px 30px rgba(7, 27, 43, 0.05); border: 1px solid rgba(228, 232, 236, 0.8);">
                    <div class="col-12">
                        <h4 class="mb-4" style="font-weight: 800; color: #071B2B; letter-spacing: -0.4px; font-size: 22px;">Related Packages</h4>
                    </div>
                    <?php $__currentLoopData = $related; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="col-md-6 col-lg-4 mb-4">
                            <?php echo $__env->make('frontend.packages.card', ['package' => $item], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php endif; ?>

        </div>
    </div>
    <!-- tour-single end -->

<?php $__env->stopSection(); ?>
<?php echo $__env->make('frontend.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\xampp\htdocs\laravel\goonvacations-new\resources\views/frontend/packages/show.blade.php ENDPATH**/ ?>