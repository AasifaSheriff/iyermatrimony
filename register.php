<?php
require_once __DIR__.'/inc/config.php';

if(isLoggedIn()) {
    redirect('dashboard.php');
}

$error = '';
$success = '';

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $full_name = trim($_POST['full_name']);
    $gender = $_POST['gender'];
    $dob = $_POST['dob'];
    $phone = trim($_POST['phone']);
    $recaptcha_response = $_POST['g-recaptcha-response'] ?? '';

    if(empty($email) || empty($password) || empty($full_name) || empty($phone)) {
        $error = empty($full_name) ? "Please enter the name." : "Please fill in all required fields.";
    } elseif($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } elseif(!verifyRecaptcha($recaptcha_response)) {
        $error = "Please complete the reCAPTCHA verification.";
    } else {
        // Check if email exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if($stmt->fetch()) {
            $error = "Email address is already registered.";
        } else {
            try {
                $pdo->beginTransaction();
                
                // Insert User
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("INSERT INTO users (email, password_hash) VALUES (?, ?)");
                $stmt->execute([$email, $hashed_password]);
                $user_id = $pdo->lastInsertId();

                // Insert Profile
                $stmt = $pdo->prepare("INSERT INTO profiles (user_id, full_name, gender, dob, phone) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$user_id, $full_name, $gender, $dob, $phone]);

                // Insert empty Horoscope record to be filled later
                $stmt = $pdo->prepare("INSERT INTO horoscopes (user_id, rasi, nakshatra, gothram) VALUES (?, '', '', '')");
                $stmt->execute([$user_id]);

                $pdo->commit();
                
                // Set session
                $_SESSION['user_id'] = $user_id;
                redirect('dashboard.php');
                
            } catch(Exception $e) {
                $pdo->rollBack();
                $error = "Registration failed. Please try again. " . $e->getMessage();
            }
        }
    }
}

require_once 'inc/header.php';
?>

<div class="container">
    <div class="form-card" style="max-width: 600px; margin-top: 30px;">

        <?php if($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <form action="register.php" method="POST" id="registerForm" novalidate>
            <h4 style="margin-bottom: 20px; color: var(--primary);">Account Details</h4>
            <div class="form-group">
                <label>Email Address *</label>
                <input type="email" name="email" class="form-control" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
            </div>
            
            <div style="display: flex; gap: 20px;">
                <div class="form-group" style="flex: 1;">
                    <label>Password *</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="form-group" style="flex: 1;">
                    <label>Confirm Password *</label>
                    <input type="password" name="confirm_password" class="form-control" required>
                </div>
            </div>

            <hr style="margin: 30px 0; border: 0; border-top: 1px solid var(--border-color);">
            <h4 style="margin-bottom: 20px; color: var(--primary);">Personal Details</h4>

            <div class="form-group">
                <label>Full Name *</label>
                <input type="text" name="full_name" class="form-control" required value="<?php echo isset($_POST['full_name']) ? htmlspecialchars($_POST['full_name']) : ''; ?>">
            </div>

            <div style="display: flex; gap: 20px;">
                <div class="form-group" style="flex: 1;">
                    <label>Gender *</label>
                    <select name="gender" class="form-control" required>
                        <option value="">Select Gender</option>
                        <option value="male" <?php echo (isset($_POST['gender']) && $_POST['gender']=='male') ? 'selected' : ''; ?>>Male</option>
                        <option value="female" <?php echo (isset($_POST['gender']) && $_POST['gender']=='female') ? 'selected' : ''; ?>>Female</option>
                    </select>
                </div>
                <div class="form-group" style="flex: 1;">
                    <label>Date of Birth *</label>
                    <input type="date" name="dob" class="form-control" required value="<?php echo isset($_POST['dob']) ? htmlspecialchars($_POST['dob']) : ''; ?>">
                </div>
            </div>

            <div class="form-group">
                <label>Phone Number *</label>
                <input type="text" name="phone" class="form-control" required value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>">
            </div>

            <div class="form-group mt-4">
                <label style="font-weight: normal;">
                    <input type="checkbox" name="terms" required style="margin-right: 10px;">
                    I agree to the <a href="terms.php">Terms & Conditions</a> and <a href="privacy.php">Privacy Policy</a>
                </label>
            </div>

            <div class="form-group mt-3">
                <div class="g-recaptcha" data-sitekey="<?php echo RECAPTCHA_SITE_KEY; ?>"></div>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 20px;">Create Profile</button>
        </form>

        <div class="text-center mt-4 pt-4" style="border-top: 1px solid var(--border-color);">
            Already have an account? <a href="login.php">Login Here</a>
        </div>
    </div>
</div>

<?php require_once 'inc/footer.php'; ?>
