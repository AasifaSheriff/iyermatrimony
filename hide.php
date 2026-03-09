<?php
require_once __DIR__.'/inc/config.php';

if(!isLoggedIn()) {
    redirect('login.php');
}

$user_id = $_SESSION['user_id'];
$msg = '';

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    // A simple query to mark status as 'inactive' or purely hidden. 
    $stmt = $pdo->prepare("UPDATE users SET status = 'inactive' WHERE id = ?");
    if($stmt->execute([$user_id])) {
        $msg = "Your profile is now hidden from public searches.";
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
            <h2 class="mb-4">Hide Profile</h2>

            <?php if($msg): ?><div class="alert alert-success"><?php echo $msg; ?></div><?php endif; ?>

            <div style="background: white; padding: 30px; border-radius: var(--radius-lg); box-shadow: var(--shadow-sm);">
                <p>Hiding your profile will prevent it from appearing in search results, but you can still access your account.</p>
                <form action="hide.php" method="POST">
                    <button type="submit" class="btn btn-danger">Confirm Hide Profile</button>
                </form>
                <br>
                <p>Want to make your profile visible again? <a href="show.php">Click here to show profile.</a></p>
            </div>
        </div>
    </div>
</div>
<?php require_once 'inc/footer.php'; ?>
