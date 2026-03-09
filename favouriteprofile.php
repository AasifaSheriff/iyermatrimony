<?php
require_once __DIR__.'/inc/config.php';

if(!isLoggedIn()) {
    redirect('login.php');
}

$user_id = $_SESSION['user_id'];

// Remove Favorite
if(isset($_GET['remove'])) {
    $rem_id = (int)$_GET['remove'];
    $stmt = $pdo->prepare("DELETE FROM favorites WHERE user_id = ? AND favorite_id = ?");
    $stmt->execute([$user_id, $rem_id]);
    redirect('favouriteprofile.php');
}

// Fetch Favorites
$stmt = $pdo->prepare("SELECT p.*, f.created_at as fav_date, f.favorite_id FROM favorites f JOIN profiles p ON f.favorite_id = p.user_id WHERE f.user_id = ? ORDER BY f.created_at DESC");
$stmt->execute([$user_id]);
$favorites = $stmt->fetchAll();

require_once 'inc/header.php';
?>
<div class="container pb-4">
    <div class="dashboard-layout mt-4">
        <div class="dashboard-sidebar-wrapper">
            <?php require_once 'inc/sidebar.php'; ?>
        </div>
        <div class="dashboard-content">
            <h2 class="mb-4">Favourite Members</h2>

            <div class="grid-cards">
                <?php if(empty($favorites)): ?>
                    <div style="grid-column: 1/-1; background: white; padding: 30px; border-radius: var(--radius-lg); box-shadow: var(--shadow-sm);">
                        <p class="text-muted">You have no favourite profiles yet.</p>
                    </div>
                <?php else: ?>
                    <?php foreach($favorites as $fav): ?>
                        <div class="card" style="border: 1px solid #ddd;">
                            <div class="card-body">
                                <h4 class="card-title"><?php echo htmlspecialchars($fav['full_name']); ?></h4>
                                <p class="card-text mb-2 text-muted" style="font-size: 0.85rem;">Added: <?php echo date('d M Y', strtotime($fav['fav_date'])); ?></p>
                                <p class="card-text mb-3"><?php echo htmlspecialchars($fav['education'] ?? ''); ?> • <?php echo htmlspecialchars($fav['occupation'] ?? ''); ?></p>
                                <div style="display: flex; gap: 10px;">
                                    <a href="favouriteprofile.php?remove=<?php echo $fav['favorite_id']; ?>" class="btn btn-secondary" style="padding: 5px 10px; font-size: 0.8rem; border-color: #dc3545; color: #dc3545;"><i class="fas fa-trash"></i> Remove</a>
                                    <a href="connections.php" class="btn btn-primary" style="padding: 5px 10px; font-size: 0.8rem;"><i class="fas fa-paper-plane"></i> Interest</a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php require_once 'inc/footer.php'; ?>
