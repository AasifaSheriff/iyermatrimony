<?php 
require_once __DIR__.'/inc/config.php'; 

if(isLoggedIn()) {
    redirect('myaccount.php');
}

// Must have been through OTP verification
if(!isset($_SESSION['reset_verified_email'])) {
    redirect('forgotpwd.php');
}

$email = $_SESSION['reset_verified_email'];
$msg = '';
$msg_type = 'danger';

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    $recaptcha_response = $_POST['g-recaptcha-response'] ?? '';
    
    if(empty($new_password) || empty($confirm_password)) {
        $msg = "Please fill in both password fields.";
    } elseif(!verifyRecaptcha($recaptcha_response)) {
        $msg = "Please complete the reCAPTCHA verification.";
    } elseif(strlen($new_password) < 6) {
        $msg = "Password must be at least 6 characters long.";
    } elseif($new_password !== $confirm_password) {
        $msg = "Passwords do not match.";
    } else {
        $hashed = password_hash($new_password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE users SET password_hash=? WHERE email=?");
        if($stmt->execute([$hashed, $email])) {
            // Clean up session
            unset($_SESSION['reset_verified_email']);
            
            // Redirect to login with success message
            redirect('login.php?reset=1');
        } else {
            $msg = "Failed to update password. Please try again.";
        }
    }
}

require_once 'inc/header.php'; 
?>
<div class="container pb-4" style="margin-top: 80px !important; margin-bottom: 80px !important;">
    <div class="form-card" style="max-width: 480px; margin: 0 auto;">

        <div class="text-center mb-4">
            <div style="width: 70px; height: 70px; background: linear-gradient(135deg, #28a745, #1d7d32); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px;">
                <i class="fas fa-lock-open" style="font-size: 1.8rem; color: #fff;"></i>
            </div>
            <h2>Set New Password</h2>
            <p class="text-muted">OTP verified! Create a new password for<br><strong><?php echo htmlspecialchars($email); ?></strong></p>
        </div>

        <?php if($msg): ?>
            <div class="alert alert-<?php echo $msg_type; ?>"><?php echo $msg; ?></div>
        <?php endif; ?>

        <form method="POST" action="reset_password.php" id="resetPwdForm">
            <div class="form-group">
                <label>New Password</label>
                <div style="position: relative;">
                    <i class="fas fa-lock" style="position: absolute; left: 15px; top: 15px; color: #999;"></i>
                    <input type="password" name="new_password" class="form-control" style="padding-left: 45px;" required minlength="6" placeholder="Minimum 6 characters">
                </div>
            </div>
            <div class="form-group">
                <label>Confirm New Password</label>
                <div style="position: relative;">
                    <i class="fas fa-lock" style="position: absolute; left: 15px; top: 15px; color: #999;"></i>
                    <input type="password" name="confirm_password" class="form-control" style="padding-left: 45px;" required placeholder="Repeat your new password">
                </div>
            </div>
            <div class="form-group">
                <div class="g-recaptcha" data-sitekey="<?php echo RECAPTCHA_SITE_KEY; ?>"></div>
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 10px;">
                <i class="fas fa-check-circle" style="margin-right: 8px;"></i> Reset Password
            </button>
        </form>

    </div>
</div>
<?php require_once 'inc/footer.php'; ?>
