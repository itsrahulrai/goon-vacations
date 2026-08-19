<?php $__env->startSection('content'); ?>
    <?php echo $__env->make('frontend.sections.breadcrumb', ['title' => 'Contact Us'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<!-- contact area -->
<div class="contact-area py-120">
    <div class="container">
        <div class="row g-4">

            <!-- Contact Info -->
            <div class="col-lg-5">
                <div class="contact-content">

                    <div class="site-heading mb-3">
                        <span class="site-title-tagline">
                            <i class="far fa-backpack"></i>
                            <?php echo e(setting('contact_tagline', 'Contact Us')); ?>

                        </span>

                        <h3 class="site-title">
                            <?php echo e(setting('contact_title', 'Travel With Confidence')); ?>

                        </h3>

                        <p class="about-text">
                            <?php echo e(setting('contact_description', "Explore the world's hidden gems with seasoned experts who turn every journey into an unforgettable adventure.")); ?>

                        </p>
                    </div>

                    <!-- Address -->
                    <div class="contact-info">
                        <div class="icon">
                            <img src="<?php echo e(asset('assets/img/icon/address.svg')); ?>" alt="">
                        </div>
                        <div class="content">
                            <h4>Office Address</h4>
                            <p><?php echo e(setting('address', 'H-120, LG 05 A, DR Business Park, Sector 63, Noida - 201301')); ?></p>
                        </div>
                    </div>

                    <!-- Phone -->
                    <div class="contact-info">
                        <div class="icon">
                            <img src="<?php echo e(asset('assets/img/icon/call.svg')); ?>" alt="">
                        </div>
                        <div class="content">
                            <h4>Call Us</h4>

                            <?php if(setting('phone')): ?>
                                <p>
                                    <a href="tel:<?php echo e(preg_replace('/\D+/', '', setting('phone'))); ?>">
                                        <?php echo e(setting('phone')); ?>

                                    </a>
                                </p>
                            <?php endif; ?>

                            <?php if(setting('alternate_phone')): ?>
                                <p>
                                    <a href="tel:<?php echo e(preg_replace('/\D+/', '', setting('alternate_phone'))); ?>">
                                        <?php echo e(setting('alternate_phone')); ?>

                                    </a>
                                </p>
                            <?php endif; ?>

                        </div>
                    </div>

                    <!-- Email -->
                    <div class="contact-info">
                        <div class="icon">
                            <img src="<?php echo e(asset('assets/img/icon/email.svg')); ?>" alt="">
                        </div>
                        <div class="content">
                            <h4>Email Us</h4>

                            <?php if(setting('email')): ?>
                                <p>
                                    <a href="mailto:<?php echo e(setting('email')); ?>">
                                        <?php echo e(setting('email')); ?>

                                    </a>
                                </p>
                            <?php endif; ?>

                            <?php if(setting('alternate_email')): ?>
                                <p>
                                    <a href="mailto:<?php echo e(setting('alternate_email')); ?>">
                                        <?php echo e(setting('alternate_email')); ?>

                                    </a>
                                </p>
                            <?php endif; ?>

                        </div>
                    </div>

                </div>
            </div>

            <!-- Contact Form -->
            <div class="col-lg-7">
                <div class="contact-form">

                    <div class="contact-form-header">
                        <h3><?php echo e(setting('contact_form_title', 'Get In Touch')); ?></h3>

                        <p>
                            <?php echo e(setting('contact_form_description', 'Your dream escape is just a message away. Let\'s make it happen!')); ?>

                        </p>
                    </div>

                    <form action="<?php echo e(route('enquiry.store')); ?>" method="POST">
                        <?php echo csrf_field(); ?>

                        <input type="hidden" name="source" value="contact">

                        <div class="row">

                            <div class="col-md-6">
                                <div class="form-group">
                                    <div class="form-icon">
                                        <i class="far fa-user-tie"></i>

                                        <input type="text"
                                               class="form-control"
                                               name="name"
                                               placeholder="Your Name"
                                               value="<?php echo e(old('name')); ?>"
                                               required>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <div class="form-icon">
                                        <i class="far fa-envelope"></i>

                                        <input type="email"
                                               class="form-control"
                                               name="email"
                                               placeholder="Your Email"
                                               value="<?php echo e(old('email')); ?>">
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <div class="form-icon">
                                        <i class="far fa-phone"></i>

                                        <input type="text"
                                               class="form-control"
                                               name="phone"
                                               placeholder="Your Phone"
                                               value="<?php echo e(old('phone')); ?>"
                                               required>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <div class="form-icon">
                                        <i class="far fa-pen"></i>

                                        <input type="text"
                                               class="form-control"
                                               name="subject"
                                               placeholder="Subject"
                                               value="<?php echo e(old('subject')); ?>">
                                    </div>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="form-group">
                                    <div class="form-icon">
                                        <i class="far fa-comment-lines"></i>

                                        <textarea class="form-control"
                                                  name="message"
                                                  rows="5"
                                                  placeholder="Write Your Message"><?php echo e(old('message')); ?></textarea>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12">
                                <button type="submit" class="theme-btn">
                                    Send Message
                                    <i class="far fa-paper-plane"></i>
                                </button>
                            </div>

                        </div>
                    </form>

                </div>
            </div>

        </div>

        <?php if(setting('google_map')): ?>
            <div class="contact-map mt-5">
                <iframe
                    src="<?php echo e(setting('google_map')); ?>"
                    style="border:0;width:100%;height:420px;"
                    allowfullscreen
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>
        <?php endif; ?>

    </div>
</div>
<!-- end contact area -->
    <!-- map -->
    <div class="contact-map">
        <div class="container-fluid px-0">
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3502.0655186418735!2d77.37611757457266!3d28.627798384297325!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390cef616e6eb7cb%3A0xdf2b21503cafea1a!2sGO%20ON%20VACATIONS!5e0!3m2!1sen!2sin!4v1785171558030!5m2!1sen!2sin"
                width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                referrerpolicy="strict-origin-when-cross-origin"></iframe>
        </div>
    </div>
    <!-- map end -->
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\xampp\htdocs\laravel\goonvacations-new\resources\views/frontend/contact.blade.php ENDPATH**/ ?>