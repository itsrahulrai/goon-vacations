<?php
    $subject = $subject ?? 'Travel Enquiry';
?>
<!-- Sidebar Column -->
<div class="col-lg-4 order-2 order-lg-2">
    <div class="sidebar shadow-sm rounded-4 bg-white p-3 p-md-4 border">
        <!-- Header / Title -->
        <div class="sidebar-header p-3 mb-3 rounded-4 text-white d-flex align-items-center justify-content-between shadow-sm position-relative overflow-hidden" style="background: linear-gradient(135deg, #0A2F73 0%, #05193B 100%);">
            <div style="z-index: 2;">
                <span class="badge bg-success text-white px-2.5 py-1 rounded mb-1 fw-bold shadow-sm" style="font-size: 0.68rem; letter-spacing: 0.5px;">
                    <i class="fas fa-headset me-1"></i> QUICK TRIP BOOKING
                </span>
                <h5 class="mb-0 fw-bold text-white" style="font-size: 1.1rem; letter-spacing: 0.2px;">Plan Your Trip With Us</h5>
            </div>
            <div class="support-icon-badge bg-white rounded-circle p-2 text-success d-flex align-items-center justify-content-center shadow-sm" style="width: 42px; height: 42px; z-index: 2;">
                <i class="fab fa-whatsapp fs-4"></i>
            </div>
            <!-- Decorative background glow effect -->
            <div style="position: absolute; right: -20px; bottom: -20px; width: 80px; height: 80px; background: rgba(255, 255, 255, 0.08); border-radius: 50%; z-index: 1;"></div>
        </div>

        <!-- Booking Form -->
        <div class="booking-form mt-0">
            <div class="booking-form-wrap">
                <form id="whatsapp-booking-form" action="<?php echo e(route('enquiry.store')); ?>" method="POST" onsubmit="return sendToWhatsApp(event)">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="source" value="sidebar">
                    <input type="hidden" name="subject" value="<?php echo e($subject); ?>">
                    <div class="row g-2 g-md-3">
                        <div class="col-12">
                            <div class="form-group">
                                <div class="form-icon position-relative">
                                    <i class="far fa-user position-absolute top-50 start-0 translate-middle-y ms-3 text-muted" style="font-size: 0.85rem;"></i>
                                    <input type="text" class="form-control form-control-sm ps-5 py-2 rounded-3 border-light-subtle shadow-none bg-light bg-opacity-50" id="wa-name" name="name" value="<?php echo e(old('name')); ?>" placeholder="Name" required style="font-size: 0.9rem;" />
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group">
                                <div class="form-icon position-relative">
                                    <i class="far fa-envelope position-absolute top-50 start-0 translate-middle-y ms-3 text-muted" style="font-size: 0.85rem;"></i>
                                    <input type="email" class="form-control form-control-sm ps-5 py-2 rounded-3 border-light-subtle shadow-none bg-light bg-opacity-50" id="wa-email" name="email" value="<?php echo e(old('email')); ?>" placeholder="Email" required style="font-size: 0.9rem;" />
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group">
                                <div class="form-icon position-relative">
                                    <i class="far fa-phone position-absolute top-50 start-0 translate-middle-y ms-3 text-muted" style="font-size: 0.85rem;"></i>
                                    <input type="tel" class="form-control form-control-sm ps-5 py-2 rounded-3 border-light-subtle shadow-none bg-light bg-opacity-50" id="wa-phone" name="phone" value="<?php echo e(old('phone')); ?>" placeholder="Phone" required style="font-size: 0.9rem;" />
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group">
                                <div class="form-icon position-relative">
                                    <i class="far fa-comment-alt position-absolute top-0 start-0 mt-2 ms-3 text-muted" style="font-size: 0.85rem;"></i>
                                    <textarea class="form-control form-control-sm ps-5 py-2 rounded-3 border-light-subtle shadow-none bg-light bg-opacity-50" id="wa-message" name="message" rows="2" placeholder="Message" style="font-size: 0.9rem; resize: none;"><?php echo e(old('message')); ?></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="theme-btn w-100 text-center py-2 px-3 shadow-sm d-flex align-items-center justify-content-center" style="border: none; cursor: pointer; background: linear-gradient(135deg, #25d366 0%, #128c7e 100%); color: #fff; font-weight: 600; border-radius: 8px; font-size: 0.925rem; transition: all 0.3s ease;">
                                <i class="fab fa-whatsapp me-2 fs-5"></i>Book on WhatsApp
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Trust Badges -->
        <div class="sidebar-trust-card mt-4">
            <div class="trust-header">
                <div class="trust-item">
                    <div class="trust-icon">
                        <i class="far fa-circle-check"></i>
                    </div>
                    <div class="trust-content">
                        <h6>100% Verified Paperwork</h6>
                        <p>Checked by experts so your visa gets approved smoothly.</p>
                    </div>
                </div>
                <div class="trust-item">
                    <div class="trust-icon">
                        <i class="far fa-shield-check"></i>
                    </div>
                    <div class="trust-content">
                        <h6>Clear &amp; Honest Pricing</h6>
                        <p>No surprise charges. You only pay what we agree on.</p>
                    </div>
                </div>
            </div>
            <div class="trust-footer-note">
                <p><i class="far fa-circle-info"></i> *Visa approval is decided solely by the embassy.</p>
            </div>
        </div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
    // Saves the enquiry to the database, then opens WhatsApp with the same details.
    function sendToWhatsApp(event) {
        var form = event.target;
        var name = document.getElementById('wa-name').value;
        var email = document.getElementById('wa-email').value;
        var phone = document.getElementById('wa-phone').value;
        var message = document.getElementById('wa-message').value;

        var text = "*New Enquiry - <?php echo e(setting('site_name', 'Go On Vacations')); ?>*\n" +
            "----------------------------------------\n" +
            "*Subject:* <?php echo e($subject); ?>\n" +
            "*Name:* " + name + "\n" +
            "*Email:* " + email + "\n" +
            "*Phone:* " + phone + "\n" +
            "*Message:* " + message;

        window.open("https://wa.me/<?php echo e(preg_replace('/\D+/', '', setting('whatsapp', '919354821965'))); ?>?text=" + encodeURIComponent(text), '_blank');

        return true; // let the form post to the server as well
    }
</script>
<?php $__env->stopPush(); ?>
<?php /**PATH E:\xampp\htdocs\laravel\goonvacations-new\resources\views/frontend/partials/support-sidebar.blade.php ENDPATH**/ ?>