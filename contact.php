<?php
require_once __DIR__.'/inc/config.php';
require_once 'inc/header.php';

$success_msg = '';
$error_msg = '';
if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $recaptcha_response = $_POST['g-recaptcha-response'] ?? '';
    
    if(!verifyRecaptcha($recaptcha_response)) {
        $error_msg = "Please complete the reCAPTCHA verification.";
    } else {
        // Basic simulation of form submission
        $success_msg = "Thank you for reaching out! Our team will get back to you within 24 hours.";
    }
}
?>

<div class="container">

    <div style="display: flex; flex-wrap: wrap; gap: 40px; max-width: 1000px; margin: 0 auto;">
        
        <div style="flex: 1; min-width: 300px;">
            <div class="form-card" style="margin: 0;">
                <?php if($success_msg): ?>
                    <div class="alert alert-success"><?php echo $success_msg; ?></div>
                <?php endif; ?>
                <?php if($error_msg): ?>
                    <div class="alert alert-danger"><?php echo $error_msg; ?></div>
                <?php endif; ?>
                
                <form action="contact.php" method="POST" id="contactForm">
                    <div class="form-group">
                        <label>Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Email Address</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Subject</label>
                        <input type="text" name="subject" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Message</label>
                        <textarea name="message" class="form-control" required></textarea>
                    </div>
                    <div class="form-group mb-3">
                        <div class="g-recaptcha" data-sitekey="<?php echo RECAPTCHA_SITE_KEY; ?>"></div>
                    </div>
                    <button type="submit" class="btn btn-primary" style="width: 100%;">Send Message</button>
                </form>
            </div>
        </div>

        <div style="flex: 1; min-width: 300px;">
            <div style="background: white; padding: 40px; border-radius: var(--radius-lg); box-shadow: var(--shadow-sm); height: 100%;">
                <h3 style="margin-bottom: 20px;">Get in Touch</h3>
                <p style="color: var(--text-muted); margin-bottom: 30px;">We are here to help you. Reach out to our customer support for any queries relating to profile creation, subscription plans, or horoscope matching.</p>
                
                <div style="margin-bottom: 20px; display: flex; align-items: center;">
                    <i class="fas fa-map-marker-alt" style="color: var(--primary); font-size: 1.5rem; width: 40px;"></i>
                    <div>
                        <strong>Head Office</strong><br>
                        123 Brahmin Street, Mylapore<br>Chennai, Tamil Nadu 600004
                    </div>
                </div>
                
                <div style="margin-bottom: 20px; display: flex; align-items: center;">
                    <i class="fas fa-phone" style="color: var(--primary); font-size: 1.5rem; width: 40px;"></i>
                    <div>
                        <strong>Phone Support</strong><br>
                        +91 98765 43210<br>
                        (10:00 AM - 6:00 PM IST)
                    </div>
                </div>

                <div style="display: flex; align-items: center;">
                    <i class="fas fa-envelope" style="color: var(--primary); font-size: 1.5rem; width: 40px;"></i>
                    <div>
                        <strong>Email Address</strong><br>
                        support@iyermatrimony.com
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<?php require_once 'inc/footer.php'; ?>
