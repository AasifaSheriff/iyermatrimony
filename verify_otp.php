<?php 
require_once __DIR__.'/inc/config.php'; 

if(isLoggedIn()) {
    redirect('myaccount.php');
}

// Must have gone through step 1
if(!isset($_SESSION['otp_email'])) {
    redirect('forgotpwd.php');
}

$email = $_SESSION['otp_email'];
$msg = '';
$msg_type = 'danger';
$verified = false;

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $entered_otp = trim($_POST['otp']);
    $recaptcha_response = $_POST['g-recaptcha-response'] ?? '';
    
    if(empty($entered_otp)) {
        $msg = "Please enter the OTP sent to your email.";
    } elseif(!verifyRecaptcha($recaptcha_response)) {
        $msg = "Please complete the reCAPTCHA verification.";
    } else {
        // Lookup valid OTP
        $stmt = $pdo->prepare("SELECT * FROM password_resets WHERE email=? AND otp=? AND used=0 AND expires_at > NOW() ORDER BY id DESC LIMIT 1");
        $stmt->execute([$email, $entered_otp]);
        $record = $stmt->fetch();
        
        if($record) {
            // Mark OTP used
            $pdo->prepare("UPDATE password_resets SET used=1 WHERE id=?")->execute([$record['id']]);
            
            // Store verified state in session for step 3
            $_SESSION['reset_verified_email'] = $email;
            unset($_SESSION['otp_email']);
            
            redirect('reset_password.php');
        } else {
            $msg = "Invalid or expired OTP. Please <a href='forgotpwd.php'>request a new one</a>.";
            $msg_type = 'danger';
        }
    }
}

require_once 'inc/header.php'; 
?>
<div class="container pb-4" style="margin-top: 80px !important; margin-bottom: 80px !important;">
    <div class="form-card" style="max-width: 480px; margin: 0 auto;">

        <div class="text-center mb-4">
            <div style="width: 70px; height: 70px; background: linear-gradient(135deg, #8B0000, #B22222); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px;">
                <i class="fas fa-shield-alt" style="font-size: 1.8rem; color: #fff;"></i>
            </div>
            <h2>Verify OTP</h2>
            <p class="text-muted">Enter the 6-digit OTP sent to<br><strong><?php echo htmlspecialchars($email); ?></strong></p>
        </div>

        <?php if($msg): ?>
            <div class="alert alert-<?php echo $msg_type; ?>"><?php echo $msg; ?></div>
        <?php endif; ?>

        <form method="POST" action="verify_otp.php" id="verifyOtpForm">
            <div class="form-group">
                <label>Enter OTP</label>
                <input type="text" name="otp" class="form-control text-center" maxlength="6" style="font-size: 2rem; letter-spacing: 10px; font-weight: bold; color: #8B0000;" placeholder="------" required>
                <small class="text-muted">OTP is valid for 15 minutes.</small>
                <div class="form-group mt-3">
                    <div class="g-recaptcha" data-sitekey="<?php echo RECAPTCHA_SITE_KEY; ?>"></div>
                </div>
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 15px;">Verify OTP</button>
        </form>

        <div class="text-center mt-3">
            <a href="forgotpwd.php" style="color: var(--text-muted); font-size: 0.9rem;">&#8592; Resend OTP / Back</a>
        </div>
    </div>
</div>
<?php require_once 'inc/footer.php'; ?>
