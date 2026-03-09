<?php
require_once __DIR__.'/inc/config.php';

if(!isLoggedIn()) {
    redirect('login.php');
}

$user_id = $_SESSION['user_id'];
$msg = '';

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("UPDATE users SET status = 'active' WHERE id = ?");
    if($stmt->execute([$user_id])) {
        $msg = "Your profile is now visible in public searches.";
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
            <h2 class="mb-4">Show Profile</h2>

            <?php if($msg): ?><div class="alert alert-success"><?php echo $msg; ?></div><?php endif; ?>

            <div style="background: white; padding: 30px; border-radius: var(--radius-lg); box-shadow: var(--shadow-sm);">
                <p>Reactivate your profile to ensure potential matches can find you.</p>
                <form action="show.php" method="POST">
                    <button type="submit" class="btn btn-success">Confirm Show Profile</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php require_once 'inc/footer.php'; ?>
