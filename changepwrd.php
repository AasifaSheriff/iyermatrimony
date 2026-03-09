<?php 
require_once __DIR__.'/inc/config.php'; 

if(!isLoggedIn()) {
    redirect('login.php');
}

$msg = '';
$msg_type = '';

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $current_pwd = $_POST['current_password'];
    $new_pwd = $_POST['new_password'];
    $confirm_pwd = $_POST['confirm_password'];
    $recaptcha_response = $_POST['g-recaptcha-response'] ?? '';
    
    $stmt = $pdo->prepare("SELECT password_hash FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();
    
    if(!verifyRecaptcha($recaptcha_response)) {
        $msg = "Please complete the reCAPTCHA verification.";
        $msg_type = "danger";
    } elseif(password_verify($current_pwd, $user['password_hash'])) {
        if($new_pwd === $confirm_pwd) {
            $new_hash = password_hash($new_pwd, PASSWORD_DEFAULT);
            $update = $pdo->prepare("UPDATE users SET password_hash = ? WHERE id = ?");
            if($update->execute([$new_hash, $_SESSION['user_id']])) {
                $msg = "Password updated successfully.";
                $msg_type = "success";
            }
        } else {
            $msg = "New passwords do not match.";
            $msg_type = "danger";
        }
    } else {
        $msg = "Incorrect current password.";
        $msg_type = "danger";
    }
}

require_once 'inc/header.php'; 
?>
<div class="container pb-4">
    <div class="dashboard-layout mt-4">
        <div class="dashboard-sidebar-wrapper">
            <?php require_once 'inc/sidebar.php'; ?>
        </div>
        <div class="dashboard-content">
            <h2 class="mb-4">Change Password</h2>
            
            <?php if($msg): ?>
                <div class="alert alert-<?php echo $msg_type; ?>"><?php echo $msg; ?></div>
            <?php endif; ?>

            <div style="background: white; padding: 30px; border-radius: var(--radius-lg); box-shadow: var(--shadow-sm); max-width: 500px;">
                <form method="POST" id="changePwdForm">
                    <div class="form-group">
                        <label>Current Password</label>
                        <input type="password" name="current_password" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>New Password</label>
                        <input type="password" name="new_password" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Confirm New Password</label>
                        <input type="password" name="confirm_password" class="form-control" required>
                    </div>
                    <div class="form-group mb-3">
                        <div class="g-recaptcha" data-sitekey="<?php echo RECAPTCHA_SITE_KEY; ?>"></div>
                    </div>
                    <button type="submit" class="btn btn-primary" style="width: 100%;">Update Password</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php require_once 'inc/footer.php'; ?>
