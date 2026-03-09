<?php
require_once __DIR__.'/inc/config.php';

if(isLoggedIn()) {
    redirect('dashboard.php');
}

$error = '';

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $recaptcha_response = $_POST['g-recaptcha-response'] ?? '';

    if(empty($email) || empty($password)) {
        $error = "Please enter both email and password.";
    } elseif(!verifyRecaptcha($recaptcha_response)) {
        $error = "Please complete the reCAPTCHA verification.";
    } else {
        $stmt = $pdo->prepare("SELECT id, password_hash, status FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if($user && password_verify($password, $user['password_hash'])) {
            if($user['status'] === 'active') {
                $_SESSION['user_id'] = $user['id'];
                redirect('dashboard.php');
            } else {
                $error = "Your account is currently inactive. Please contact support.";
            }
        } else {
            $error = "Invalid email or password.";
        }
    }
}

require_once 'inc/header.php';
?>

<div class="container">
    <div class="form-card" style="margin: 40px auto; max-width: 450px;">
        <h2 class="text-center mb-4">Member Login</h2>
        <p class="text-center text-muted mb-4">Welcome back! Please login to your account.</p>

        <?php if($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <?php if(isset($_GET['registered'])): ?>
            <div class="alert alert-success">Registration successful! Please login.</div>
        <?php endif; ?>

        <?php if(isset($_GET['reset'])): ?>
            <div class="alert alert-success"><i class="fas fa-check-circle"></i> Password reset successfully! Please login with your new password.</div>
        <?php endif; ?>

        <form action="login.php" method="POST" id="loginForm">
            <div class="form-group">
                <label>Email Address</label>
                <div style="position: relative;">
                    <i class="fas fa-envelope" style="position: absolute; left: 15px; top: 15px; color: #999;"></i>
                    <input type="email" name="email" class="form-control" style="padding-left: 45px;" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                </div>
            </div>
            
            <div class="form-group">
                <div style="display:flex; justify-content:space-between; align-items:center;">
                    <label>Password</label>
                    <a href="forgotpwd.php" style="font-size: 0.85rem; color: var(--primary);">Forgot Password?</a>
                </div>
                <div style="position: relative;">
                    <i class="fas fa-lock" style="position: absolute; left: 15px; top: 15px; color: #999;"></i>
                    <input type="password" name="password" class="form-control" style="padding-left: 45px;" required>
                </div>
            </div>
            <div class="form-group">
                <div class="g-recaptcha" data-sitekey="<?php echo RECAPTCHA_SITE_KEY; ?>"></div>
            </div>
            <div style="margin-bottom: 20px;"></div>

            <button type="submit" class="btn btn-primary" style="width: 100%; font-size: 1.1rem; padding: 12px;">Login</button>
        </form>

        <div class="text-center mt-4 pt-4" style="border-top: 1px solid var(--border-color);">
            Don't have an account? <a href="register.php">Register Free</a>
        </div>
    </div>
</div>

<?php require_once 'inc/footer.php'; ?>
