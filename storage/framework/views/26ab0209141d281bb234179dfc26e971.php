
<!-- =========================================================
    2. TOUR CARD COMPONENT
========================================================= -->
<div class="tour-item tour-card-pro" style="background-color: #F8F9FA;">

    
    <div class="tour-card-image">

        <a href="<?php echo e($package->url); ?>" class="tour-image-link" aria-label="View details for <?php echo e($package->name); ?>">
            <img
                src="<?php echo e(media($package->thumbnail, 'assets/img/tour/single-1.png')); ?>"
                alt="<?php echo e($package->name); ?>"
                loading="lazy"
            />
        </a>

        
        <?php if($package->badge): ?>
            <span
                class="tour-card-badge"
                style="--badge-color: <?php echo e($package->badge_color ?: '#D8B649'); ?>;"
            >
                <?php echo e($package->badge); ?>

            </span>
        <?php endif; ?>

        
        <div class="tour-card-wishlist">
            <?php if(auth()->guard('web')->check()): ?>
                <form action="<?php echo e(route('account.wishlist.toggle')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="type" value="package">
                    <input type="hidden" name="id" value="<?php echo e($package->id); ?>">

                    <button type="submit" aria-label="Add <?php echo e($package->name); ?> to wishlist">
                        <i class="far fa-heart"></i>
                    </button>
                </form>
            <?php else: ?>
                <a href="<?php echo e(route('login')); ?>" aria-label="Login to add <?php echo e($package->name); ?> to wishlist">
                    <i class="far fa-heart"></i>
                </a>
            <?php endif; ?>
        </div>

        
        <div class="tour-image-gradient" aria-hidden="true"></div>

    </div>

    
    <div class="tour-card-body">

        
        <div class="tour-card-info">
            <?php if($package->location): ?>
                <span class="tour-location" title="<?php echo e($package->location); ?>">
                    <i class="far fa-location-dot" aria-hidden="true"></i>
                    <?php echo e($package->location); ?>

                </span>
            <?php endif; ?>

            <?php if($package->duration): ?>
                <span class="tour-duration">
                    <i class="far fa-clock" aria-hidden="true"></i>
                    <?php echo e($package->duration); ?>

                </span>
            <?php endif; ?>
        </div>

        
        <h3 class="tour-card-title">
            <a href="<?php echo e($package->url); ?>">
                <?php echo e($package->name); ?>

            </a>
        </h3>

        
        <?php if($package->short_description): ?>
            <div class="tour-card-excerpt">
                <p>
                   <?php echo e(Str::limit(strip_tags($package->short_description), 200)); ?>

                </p>
            </div>
        <?php endif; ?>

        
        <div class="tour-card-divider" aria-hidden="true"></div>

        
        <div class="tour-card-bottom">

            
            <div class="tour-card-price">
                <span>Starting from</span>
                <div class="price-wrapper">
                    <?php if($package->offer_price && $package->offer_price < $package->starting_price): ?>
                        <del><?php echo e(money($package->starting_price)); ?></del>
                        <strong><?php echo e(money($package->offer_price)); ?></strong>
                    <?php elseif($package->starting_price > 0): ?>
                        <strong><?php echo e(money($package->starting_price)); ?></strong>
                    <?php endif; ?>
                    <small>/ person</small>
                </div>
            </div>

            
            <div class="tour-card-actions">
                <a
                    href="<?php echo e(route('booking.create', [
                        'type' => 'package',
                        'slug' => $package->slug
                    ])); ?>"
                    class="tour-book-btn"
                >
                    <span>See More</span>
                    <span class="btn-icon-circle">
                        <i class="fas fa-arrow-right" aria-hidden="true"></i>
                    </span>
                </a>
            </div>

        </div>

    </div>

</div>


<!-- =========================================================
    3. STYLES (Optimized for 320px Ultra-Small Viewports)
========================================================= -->
<style>
/* =========================================================
    PREMIUM TOUR CARD
========================================================= */
.tour-card-pro,
.tour-card-pro * {
    box-sizing: border-box;
}

.tour-card-pro {
    position: relative;
    display: flex;
    flex-direction: column;
    height: 100%;
    padding: 0 !important;
    overflow: hidden;
    border: 1px solid #E4E8EC;
    border-radius: 20px !important;
    box-shadow: 0 6px 24px rgba(7, 27, 43, 0.05) !important;
    transition: 
        transform 0.35s cubic-bezier(0.16, 1, 0.3, 1),
        box-shadow 0.35s cubic-bezier(0.16, 1, 0.3, 1),
        border-color 0.35s ease;
}

.tour-card-pro:hover {
    transform: translateY(-6px) !important;
    border-color: rgba(216, 182, 73, 0.45);
    box-shadow: 0 20px 48px rgba(7, 27, 43, 0.11) !important;
}

/* IMAGE SECTION */
.tour-card-image {
    position: relative;
    width: 100%;
    height: 240px;
    overflow: hidden;
    background: #EEF1F3;
    border-radius: 20px 20px 0 0;
}

.tour-image-link {
    display: block;
    width: 100%;
    height: 100%;
}

.tour-card-image img {
    width: 100%;
    height: 100%;
    display: block;
    object-fit: cover;
    border-radius: 0 !important;
    transition: transform 0.65s cubic-bezier(0.2, 0.7, 0.2, 1);
}

.tour-card-pro:hover .tour-card-image img {
    transform: scale(1.06);
}

/* IMAGE GRADIENT OVERLAY */
.tour-image-gradient {
    position: absolute;
    left: 0;
    right: 0;
    bottom: 0;
    height: 80px;
    background: linear-gradient(to top, rgba(7, 27, 43, 0.35), transparent);
    pointer-events: none;
}

/* BADGE */
.tour-card-badge {
    position: absolute;
    top: 14px;
    left: 14px;
    display: inline-flex;
    align-items: center;
    min-height: 28px;
    padding: 0 12px;
    border-radius: 50px;
    background: var(--badge-color);
    color: #ffffff;
    font-size: 11px;
    line-height: 1;
    font-weight: 700;
    letter-spacing: 0.3px;
    box-shadow: 0 4px 14px rgba(0, 0, 0, 0.15);
    z-index: 5;
}

/* WISHLIST BUTTON */
.tour-card-wishlist {
    position: absolute;
    top: 14px;
    right: 14px;
    z-index: 6;
}

.tour-card-wishlist form {
    margin: 0;
}

.tour-card-wishlist button,
.tour-card-wishlist a {
    width: 38px;
    height: 38px;
    padding: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 1px solid rgba(255, 255, 255, 0.6);
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.95);
    color: #071B2B;
    font-size: 15px;
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.12);
    backdrop-filter: blur(8px);
    transition: all 0.25s ease;
}

.tour-card-wishlist button:hover,
.tour-card-wishlist a:hover {
    background: #D8B649;
    border-color: #D8B649;
    color: #071B2B;
    transform: translateY(-2px);
}

/* CARD BODY */
.tour-card-body {
    display: flex;
    flex-direction: column;
    flex-grow: 1;
    padding: 20px;
}

/* LOCATION & DURATION INFO */
.tour-card-info {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 8px;
    color: #6C7A85;
    font-size: 11.5px;
    font-weight: 500;
}

.tour-card-info span {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    min-width: 0;
}

.tour-card-info i {
    color: #D8B649;
    font-size: 11px;
}

.tour-location {
    overflow: hidden;
    white-space: nowrap;
    text-overflow: ellipsis;
}

/* TITLE */
.tour-card-title {
    margin: 0 0 8px !important;
    font-size: 18px;
    line-height: 1.35;
    font-weight: 700;
    letter-spacing: -0.2px;
}

.tour-card-title a {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    color: #071B2B !important;
    text-decoration: none;
    transition: color 0.25s ease;
}

.tour-card-title a:hover {
    color: #D8B649 !important;
}

/* SHORT DESCRIPTION / EXCERPT */
.tour-card-excerpt {
    margin-top: auto;
}

.tour-card-excerpt p {
    margin: 0;
    color: #6A7680;
    font-size: 12.5px;
    line-height: 1.5;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

/* DIVIDER */
.tour-card-divider {
    width: 100%;
    height: 1px;
    margin: 14px 0 16px;
    background: #EEF2F5;
}

/* BOTTOM SECTION (PRICE + ACTIONS) */
.tour-card-bottom {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 12px;
}

/* PRICE STYLING */
.tour-card-price > span {
    display: block;
    margin-bottom: 2px;
    color: #7F8C95;
    font-size: 9.5px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.6px;
}

.tour-card-price .price-wrapper {
    display: flex;
    align-items: baseline;
    flex-wrap: wrap;
    gap: 4px;
}

.tour-card-price strong {
    color: #071B2B;
    font-size: 19px;
    line-height: 1.1;
    font-weight: 800;
}

.tour-card-price del {
    color: #9AA6AF;
    font-size: 11px;
}

.tour-card-price small {
    color: #7F8C95;
    font-size: 10.5px;
    font-weight: 500;
}

/* ACTION BUTTONS */
.tour-card-actions {
    display: flex;
    align-items: center;
    gap: 6px;
    flex-shrink: 0;
}

.tour-book-btn {
    min-height: 42px;
    display: inline-flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 4px 6px 4px 16px;
    border-radius: 50px;
    background: #D8B649;
    color: #ffffff;
    font-size: 12px;
    font-weight: 700;
    text-decoration: none;
    white-space: nowrap;
    transition: all 0.3s ease;
}

.tour-book-btn .btn-icon-circle {
    width: 32px;
    height: 32px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: #ffffff;
    color: #071B2B;
    font-size: 10px;
    transition: transform 0.3s ease;
}

.tour-book-btn:hover {
    background: #071B2B;
    color: #ffffff;
}

.tour-book-btn:hover .btn-icon-circle {
    transform: translateX(2px);
}

/* =========================================================
    PAGINATION RESPONSIVE & HIDE "SHOWING X TO Y" TEXT
========================================================= */
.d-flex.justify-content-between.align-items-center > div:first-child p,
.pagination-wrapper .text-muted,
.row .col-md-6 > p.text-muted {
    display: none !important;
}

.pagination-container nav, 
.pagination {
    width: 100%;
    display: flex;
    justify-content: center !important;
}

/* RESPONSIVE MEDIA QUERIES */
@media (max-width: 991px) {
    .tour-card-image { height: 220px; }
    .tour-card-body { padding: 16px; }
    .tour-card-title { font-size: 17px; }
}

@media (max-width: 575px) {
    .tour-card-pro { border-radius: 16px !important; }
    .tour-card-image { height: 210px; border-radius: 16px 16px 0 0; }
    .tour-card-body { padding: 15px; }
    .tour-card-title { font-size: 17px; }
    .tour-card-price strong { font-size: 18px; }
    .tour-book-btn { padding: 3px 5px 3px 14px; font-size: 11px; }

    .pagination {
        flex-wrap: wrap;
        justify-content: center !important;
        gap: 4px;
    }
    .pagination .page-item .page-link {
        padding: 6px 10px;
        font-size: 12px;
        border-radius: 6px !important;
    }
}

/* =========================================================
    ULTRA-SMALL SCREENS (320px & Below) OPTIMIZATIONS
========================================================= */
@media (max-width: 360px) {
    .tour-card-image {
        height: 180px;
    }
    .tour-card-body {
        padding: 12px;
    }
    .tour-card-title {
        font-size: 15px;
    }
    .tour-card-bottom {
        flex-direction: row;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
    }
    .tour-card-price strong {
        font-size: 16px;
    }
    .tour-card-price > span {
        font-size: 8.5px;
    }
    .tour-card-actions {
        flex-shrink: 1;
        min-width: 0;
    }
    .tour-book-btn {
        width: 100%;
        min-height: 36px;
        padding: 2px 4px 2px 12px;
        font-size: 11px;
        gap: 6px;
    }
    .tour-book-btn .btn-icon-circle {
        width: 28px;
        height: 28px;
        font-size: 9px;
    }
}
</style><?php /**PATH E:\xampp\htdocs\laravel\goonvacations-new\resources\views/frontend/packages/card.blade.php ENDPATH**/ ?>