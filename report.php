<?php
require_once __DIR__.'/inc/config.php';

if(!isLoggedIn()) {
    redirect('login.php');
}

$user_id = $_SESSION['user_id'];
$msg = '';

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $report_id = (int)$_POST['report_id'];
    $reason = trim($_POST['reason']);
    
    // In a real app, this would log to a `reports` table for admins. 
    // We'll simulate a success message here for the flow.
    $msg = "Profile reported successfully. Our team will review the account shortly.";
}

require_once 'inc/header.php';
?>
<div class="container pb-4">
    <div class="dashboard-layout mt-4">
        <div class="dashboard-sidebar-wrapper">
            <?php require_once 'inc/sidebar.php'; ?>
        </div>
        <div class="dashboard-content">
            <h2 class="mb-4">Report Profile</h2>

            <?php if($msg): ?>
                <div class="alert alert-success"><?php echo $msg; ?></div>
                <a href="search.php" class="btn btn-secondary">Back to Search</a>
            <?php else: ?>
                <div style="background: white; padding: 30px; border-radius: var(--radius-lg); box-shadow: var(--shadow-sm); max-width: 500px;">
                    <p class="text-danger"><i class="fas fa-exclamation-triangle"></i> Are you sure you want to report this profile?</p>
                    <form action="report.php" method="POST">
                        <input type="hidden" name="report_id" value="<?php echo htmlspecialchars($_GET['id'] ?? '0'); ?>">
                        <div class="form-group">
                            <label>Reason for reporting:</label>
                            <select name="reason" class="form-control" required>
                                <option value="fake">Fake Profile / Scammer</option>
                                <option value="abusive">Abusive Language</option>
                                <option value="inappropriate">Inappropriate Content</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-danger" style="width: 100%;">Submit Report</button>
                    </form>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php require_once 'inc/footer.php'; ?>
