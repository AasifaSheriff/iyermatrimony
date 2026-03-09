<?php 
require_once __DIR__.'/inc/config.php';
require_once 'inc/mailer.php';

if(isLoggedIn()) {
    redirect('myaccount.php');
}

$msg = '';
$msg_type = 'success';
$otp_sent = false;

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $recaptcha_response = $_POST['g-recaptcha-response'] ?? '';
    
    if(empty($email)) {
        $msg = "Please enter your email address.";
        $msg_type = 'danger';
    } elseif(!verifyRecaptcha($recaptcha_response)) {
        $msg = "Please complete the reCAPTCHA verification.";
        $msg_type = 'danger';
    } else {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if($user) {
            // Generate 6-digit OTP
            $otp = str_pad(random_int(100000, 999999), 6, '0', STR_PAD_LEFT);
            $expires_at = date('Y-m-d H:i:s', strtotime('+15 minutes'));
            
            // Invalidate old OTPs
            $pdo->prepare("UPDATE password_resets SET used=1 WHERE email=?")->execute([$email]);
            
            // Insert new OTP
            $stmt = $pdo->prepare("INSERT INTO password_resets (email, otp, expires_at) VALUES (?, ?, ?)");
            $stmt->execute([$email, $otp, $expires_at]);
            
            // Store in session for step 2
            $_SESSION['otp_email'] = $email;
            
            // Compose email body
            $mail_body = "
            <div style='font-family: Arial, sans-serif; max-width: 480px; margin: auto; border: 1px solid #eee; border-radius: 10px; overflow: hidden;'>
                <div style='background: #8B0000; padding: 25px; text-align: center;'>
                    <h2 style='color: #fff; margin: 0;'>Iyer Matrimony</h2>
                    <p style='color: #f5c0c0; margin: 5px 0 0;'>Password Reset OTP</p>
                </div>
                <div style='padding: 30px; text-align: center;'>
                    <p style='font-size: 1rem; color: #333;'>We received a request to reset your password.</p>
                    <p style='font-size: 1rem; color: #333;'>Your One-Time Password (OTP) is:</p>
                    <div style='font-size: 2.5rem; font-weight: bold; letter-spacing: 12px; color: #8B0000; margin: 20px auto; background: #fff5f5; padding: 15px; border-radius: 8px; border: 2px dashed #8B0000; display: inline-block;'>
                        $otp
                    </div>
                    <p style='font-size: 0.9rem; color: #777; margin-top: 20px;'>This OTP is valid for <strong>15 minutes</strong>. Do not share it with anyone.</p>
                    <p style='font-size: 0.9rem; color: #aaa;'>If you did not request this, please ignore this email.</p>
                </div>
                <div style='background: #f9f9f9; padding: 15px; text-align: center; font-size: 0.8rem; color: #aaa;'>
                    &copy; " . date('Y') . " Iyer Matrimony. All rights reserved.
                </div>
            </div>";
            
            $result = sendMail($email, 'Iyer Matrimony - Password Reset OTP', $mail_body);
            
            if($result === true) {
                $otp_sent = true;
                $msg = "A 6-digit OTP has been sent to <strong>$email</strong>. Please check your inbox (and spam folder). It expires in 15 minutes.";
                $msg_type = 'success';
            } else {
                // Fallback: show OTP on screen if email fails (useful during development)
                $otp_sent = true;
                $msg = "<strong>Email sending failed.</strong> (SMTP not configured?)<br>
                        For testing, your OTP is: <strong style='font-size:1.3rem; letter-spacing:4px; color:#8B0000;'>$otp</strong><br>
                        <small style='color:#999;'>Error: " . htmlspecialchars($result) . "</small>";
                $msg_type = 'warning';
            }
        } else {
            // Obfuscate
            $otp_sent = true;
            $msg = "If this email is registered, an OTP has been sent.";
            $msg_type = 'info';
        }
    }
}

require_once 'inc/header.php'; 
?>
<div class="container pb-4" style="margin-top: 80px !important; margin-bottom: 80px !important;">
    <div class="form-card" style="max-width: 480px; margin: 0 auto;">
        
        <div class="text-center mb-4">
            <div style="width: 70px; height: 70px; background: linear-gradient(135deg, #8B0000, #B22222); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px;">
                <i class="fas fa-key" style="font-size: 1.8rem; color: #fff;"></i>
            </div>
            <h2>Forgot Password</h2>
            <p class="text-muted">Enter your registered email. We'll send you a 6-digit OTP.</p>
        </div>
        
        <?php if($msg): ?>
            <div class="alert alert-<?php echo $msg_type; ?>"><?php echo $msg; ?></div>
        <?php endif; ?>

        <?php if(!$otp_sent): ?>
        <form method="POST" action="forgotpwd.php" id="forgotPwdForm">
            <div class="form-group">
                <label>Email Address</label>
                <div style="position: relative;">
                    <i class="fas fa-envelope" style="position: absolute; left: 15px; top: 15px; color: #999;"></i>
                    <input type="email" name="email" class="form-control" style="padding-left: 45px;" required placeholder="Enter registered email">
                </div>
            </div>
            <div class="form-group mb-3">
                <div class="g-recaptcha" data-sitekey="<?php echo RECAPTCHA_SITE_KEY; ?>"></div>
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 10px;">
                <i class="fas fa-paper-plane" style="margin-right: 8px;"></i>Send OTP
            </button>
        </form>
        <?php else: ?>
        <div class="text-center mt-3">
            <a href="verify_otp.php" class="btn btn-primary" style="width: 100%;">
                <i class="fas fa-keyboard" style="margin-right: 8px;"></i>Enter OTP &rarr;
            </a>
            <br><br>
            <a href="forgotpwd.php" style="color: var(--text-muted); font-size: 0.9rem;">&#8592; Resend OTP</a>
        </div>
        <?php endif; ?>
        
        <div class="text-center mt-4 pt-3" style="border-top: 1px solid #eee;">
            Remembered your password? <a href="login.php">Login here</a>
        </div>
    </div>
</div>
<?php require_once 'inc/footer.php'; ?>
