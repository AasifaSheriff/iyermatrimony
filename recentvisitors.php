<?php
require_once __DIR__.'/inc/config.php';

if(!isLoggedIn()) {
    redirect('login.php');
}

$user_id = $_SESSION['user_id'];

// Get users who viewed my profile
$stmt = $pdo->prepare("SELECT p.*, ua.viewed_at FROM user_activity ua JOIN profiles p ON ua.viewer_id = p.user_id WHERE ua.profile_id = ? ORDER BY ua.viewed_at DESC LIMIT 20");
$stmt->execute([$user_id]);
$visitors = $stmt->fetchAll();

require_once 'inc/header.php';
?>
<div class="container pb-4">
    <div class="dashboard-layout mt-4">
        <div class="dashboard-sidebar-wrapper">
            <?php require_once 'inc/sidebar.php'; ?>
        </div>
        <div class="dashboard-content">
            <h2 class="mb-4">Recent Visitors</h2>

            <div style="background: white; padding: 30px; border-radius: var(--radius-lg); box-shadow: var(--shadow-sm);">
                <?php if(empty($visitors)): ?>
                    <p class="text-muted">No one has visited your profile recently.</p>
                <?php else: ?>
                    <ul style="list-style: none; padding: 0;">
                        <?php foreach($visitors as $v): ?>
                            <li style="padding: 15px; border-bottom: 1px solid var(--border-color); display: flex; justify-content: space-between; align-items: center;">
                                <div>
                                    <h4 style="margin: 0; color: var(--primary);"><?php echo htmlspecialchars($v['full_name']); ?></h4>
                                    <p style="margin: 5px 0 0; font-size: 0.9rem; color: #666;">Visited on: <?php echo date('d M Y, h:i A', strtotime($v['viewed_at'])); ?></p>
                                </div>
                                <div style="display: flex; gap: 10px;">
                                    <a href="connections.php" class="btn btn-primary" style="padding: 5px 15px; font-size: 0.85rem;"><i class="fas fa-heart"></i> Connect</a>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php require_once 'inc/footer.php'; ?>
