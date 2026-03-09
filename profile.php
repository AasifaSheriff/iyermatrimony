<?php
require_once __DIR__.'/inc/config.php';

if(!isLoggedIn()) {
    redirect('login.php');
}

$user_id = $_SESSION['user_id'];
$success = '';
$error = '';

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name']);
    $marital_status = trim($_POST['marital_status']);
    $height = trim($_POST['height']);
    $education = trim($_POST['education']);
    $occupation = trim($_POST['occupation']);
    $annual_income = trim($_POST['annual_income']);
    $bio = trim($_POST['bio']);

    $stmt = $pdo->prepare("UPDATE profiles SET full_name=?, marital_status=?, height=?, education=?, occupation=?, annual_income=?, bio=? WHERE user_id=?");
    if($stmt->execute([$full_name, $marital_status, $height, $education, $occupation, $annual_income, $bio, $user_id])) {
        $success = "Profile updated successfully!";
    } else {
        $error = "Failed to update profile.";
    }
}

// Fetch Profile
$stmt = $pdo->prepare("SELECT * FROM profiles WHERE user_id = ?");
$stmt->execute([$user_id]);
$profile = $stmt->fetch();

require_once 'inc/header.php';
?>

<div class="container">
    <div class="form-card" style="max-width: 800px; margin: 0 auto; margin-top: 30px;">

        <?php if($success): ?><div class="alert alert-success"><?php echo $success; ?></div><?php endif; ?>
        <?php if($error): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>

        <form action="profile.php" method="POST">
            
            <div style="display: flex; gap: 20px;">
                <div class="form-group" style="flex: 1;">
                    <label>Full Name</label>
                    <input type="text" name="full_name" class="form-control" value="<?php echo htmlspecialchars($profile['full_name']); ?>" required>
                </div>
                <div class="form-group" style="flex: 1;">
                    <label>Marital Status</label>
                    <select name="marital_status" class="form-control" required>
                        <option value="unmarried" <?php echo $profile['marital_status']=='unmarried'?'selected':''; ?>>Unmarried</option>
                        <option value="divorced" <?php echo $profile['marital_status']=='divorced'?'selected':''; ?>>Divorced</option>
                        <option value="widowed" <?php echo $profile['marital_status']=='widowed'?'selected':''; ?>>Widowed</option>
                    </select>
                </div>
            </div>

            <div style="display: flex; gap: 20px;">
                <div class="form-group" style="flex: 1;">
                    <label>Height (e.g., 5ft 8in)</label>
                    <input type="text" name="height" class="form-control" value="<?php echo htmlspecialchars($profile['height'] ?? ''); ?>">
                </div>
                <div class="form-group" style="flex: 1;">
                    <label>Education (Highest Degree)</label>
                    <input type="text" name="education" class="form-control" value="<?php echo htmlspecialchars($profile['education'] ?? ''); ?>">
                </div>
            </div>

            <div style="display: flex; gap: 20px;">
                <div class="form-group" style="flex: 1;">
                    <label>Occupation</label>
                    <input type="text" name="occupation" class="form-control" value="<?php echo htmlspecialchars($profile['occupation'] ?? ''); ?>">
                </div>
                <div class="form-group" style="flex: 1;">
                    <label>Annual Income (Optional)</label>
                    <input type="text" name="annual_income" class="form-control" value="<?php echo htmlspecialchars($profile['annual_income'] ?? ''); ?>">
                </div>
            </div>

            <div class="form-group">
                <label>About Me (Bio)</label>
                <textarea name="bio" class="form-control"><?php echo htmlspecialchars($profile['bio'] ?? ''); ?></textarea>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 20px;">Save Changes</button>
        </form>
    </div>
</div>

<?php require_once 'inc/footer.php'; ?>
