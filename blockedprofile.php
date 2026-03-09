<?php
require_once __DIR__.'/inc/config.php';

if(!isLoggedIn()) {
    redirect('login.php');
}

$user_id = $_SESSION['user_id'];

// Unblock
if(isset($_GET['unblock'])) {
    $unb_id = (int)$_GET['unblock'];
    $stmt = $pdo->prepare("DELETE FROM blocks WHERE user_id = ? AND blocked_id = ?");
    $stmt->execute([$user_id, $unb_id]);
    redirect('blockedprofile.php');
}

// Fetch Blocks
$stmt = $pdo->prepare("SELECT p.full_name, b.blocked_id, b.created_at, b.reason FROM blocks b JOIN profiles p ON b.blocked_id = p.user_id WHERE b.user_id = ? ORDER BY b.created_at DESC");
$stmt->execute([$user_id]);
$blocked = $stmt->fetchAll();

require_once 'inc/header.php';
?>
<div class="container pb-4">
    <div class="dashboard-layout mt-4">
        <div class="dashboard-sidebar-wrapper">
            <?php require_once 'inc/sidebar.php'; ?>
        </div>
        <div class="dashboard-content">
            <h2 class="mb-4">Blocked Members</h2>

            <div style="background: white; padding: 30px; border-radius: var(--radius-lg); box-shadow: var(--shadow-sm);">
                <?php if(empty($blocked)): ?>
                    <p class="text-muted">You have not blocked any members.</p>
                <?php else: ?>
                    <ul style="list-style: none; padding: 0;">
                        <?php foreach($blocked as $b): ?>
                            <li style="padding: 15px; border-bottom: 1px solid var(--border-color); display: flex; justify-content: space-between; align-items: center;">
                                <div>
                                    <h4 style="margin: 0; color: #dc3545;"><?php echo htmlspecialchars($b['full_name']); ?></h4>
                                    <p style="margin: 5px 0 0; font-size: 0.9rem; color: #666;">Blocked on: <?php echo date('d M Y', strtotime($b['created_at'])); ?></p>
                                    <?php if($b['reason']): ?><p style="margin: 5px 0 0; font-size: 0.85rem;">Reason: <?php echo htmlspecialchars($b['reason']); ?></p><?php endif; ?>
                                </div>
                                <a href="blockedprofile.php?unblock=<?php echo $b['blocked_id']; ?>" class="btn btn-secondary" style="padding: 5px 15px; font-size: 0.85rem;">Unblock</a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php require_once 'inc/footer.php'; ?>
