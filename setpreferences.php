<?php
require_once __DIR__.'/inc/config.php';

if(!isLoggedIn()) {
    redirect('login.php');
}

$user_id = $_SESSION['user_id'];
$success = ''; $error = '';

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $min_age = (int)$_POST['min_age'];
    $max_age = (int)$_POST['max_age'];
    $preferred_rasi = trim($_POST['preferred_rasi']);
    $preferred_education = trim($_POST['preferred_education']);
    $marital_status = trim($_POST['marital_status']);

    // Check if preference exists
    $stmt = $pdo->prepare("SELECT id FROM preferences WHERE user_id = ?");
    $stmt->execute([$user_id]);
    
    if($stmt->fetch()) {
        $stmt = $pdo->prepare("UPDATE preferences SET min_age=?, max_age=?, preferred_rasi=?, preferred_education=?, marital_status=? WHERE user_id=?");
        $res = $stmt->execute([$min_age, $max_age, $preferred_rasi, $preferred_education, $marital_status, $user_id]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO preferences (user_id, min_age, max_age, preferred_rasi, preferred_education, marital_status) VALUES (?, ?, ?, ?, ?, ?)");
        $res = $stmt->execute([$user_id, $min_age, $max_age, $preferred_rasi, $preferred_education, $marital_status]);
    }
    
    if($res) $success = "Partner preferences updated successfully.";
    else $error = "Failed to update preferences.";
}

// Fetch pref
$stmt = $pdo->prepare("SELECT * FROM preferences WHERE user_id = ?");
$stmt->execute([$user_id]);
$pref = $stmt->fetch();

require_once 'inc/header.php';
?>
<div class="container pb-4">
    <div class="dashboard-layout mt-4">
        <div class="dashboard-sidebar-wrapper">
            <?php require_once 'inc/sidebar.php'; ?>
        </div>
        <div class="dashboard-content">

            <?php if($success): ?><div class="alert alert-success"><?php echo $success; ?></div><?php endif; ?>
            <?php if($error): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>

            <div style="background: white; padding: 30px; border-radius: var(--radius-lg); box-shadow: var(--shadow-sm);">
                <form method="POST">
                    
                    <div style="display: flex; gap: 20px;">
                        <div class="form-group" style="flex: 1;">
                            <label>Min Age</label>
                            <input type="number" name="min_age" class="form-control" value="<?php echo htmlspecialchars($pref['min_age'] ?? '18'); ?>" required>
                        </div>
                        <div class="form-group" style="flex: 1;">
                            <label>Max Age</label>
                            <input type="number" name="max_age" class="form-control" value="<?php echo htmlspecialchars($pref['max_age'] ?? '50'); ?>" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Preferred Marital Status</label>
                        <select name="marital_status" class="form-control">
                            <option value="">Any</option>
                            <option value="unmarried" <?php echo ($pref['marital_status']??'')=='unmarried'?'selected':''; ?>>Unmarried Only</option>
                            <option value="divorced" <?php echo ($pref['marital_status']??'')=='divorced'?'selected':''; ?>>Divorced Allowed</option>
                        </select>
                    </div>

                    <div style="display: flex; gap: 20px;">
                        <div class="form-group" style="flex: 1;">
                            <label>Preferred Rasi</label>
                            <input type="text" name="preferred_rasi" class="form-control" placeholder="E.g., Mesham" value="<?php echo htmlspecialchars($pref['preferred_rasi'] ?? ''); ?>">
                        </div>
                        <div class="form-group" style="flex: 1;">
                            <label>Preferred Education</label>
                            <input type="text" name="preferred_education" class="form-control" value="<?php echo htmlspecialchars($pref['preferred_education'] ?? ''); ?>">
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">Save Preferences</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php require_once 'inc/footer.php'; ?>
