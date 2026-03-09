<?php
require_once __DIR__.'/inc/config.php';

if(!isLoggedIn()) {
    redirect('login.php');
}

$user_id = $_SESSION['user_id'];
$msg = '';

// Handle actions (Accept/Reject)
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && isset($_POST['conn_id'])) {
    $action = $_POST['action'];
    $conn_id = (int)$_POST['conn_id'];
    
    if(in_array($action, ['accepted', 'rejected'])) {
        $stmt = $pdo->prepare("UPDATE connections SET status = ? WHERE id = ? AND receiver_id = ?");
        if($stmt->execute([$action, $conn_id, $user_id])) {
            $msg = "Connection request " . $action . "!";
        }
    }
}

// Fetch Received Requests
$stmt = $pdo->prepare("SELECT c.*, p.full_name, p.phone, p.education, h.rasi 
                       FROM connections c 
                       JOIN profiles p ON c.sender_id = p.user_id 
                       LEFT JOIN horoscopes h ON c.sender_id = h.user_id
                       WHERE c.receiver_id = ? ORDER BY c.created_at DESC");
$stmt->execute([$user_id]);
$received = $stmt->fetchAll();

// Fetch Sent Requests
$stmt = $pdo->prepare("SELECT c.*, p.full_name, h.rasi 
                       FROM connections c 
                       JOIN profiles p ON c.receiver_id = p.user_id 
                       LEFT JOIN horoscopes h ON c.receiver_id = h.user_id
                       WHERE c.sender_id = ? ORDER BY c.created_at DESC");
$stmt->execute([$user_id]);
$sent = $stmt->fetchAll();

require_once 'inc/header.php';
?>

<div class="container pb-4">

    <?php if($msg): ?><div class="alert alert-info"><?php echo $msg; ?></div><?php endif; ?>

    <div style="display: flex; flex-wrap: wrap; gap: 40px;">
        
        <!-- Received Requests -->
        <div style="flex: 1; min-width: 300px;">
            <h3 style="color: var(--primary); margin-bottom: 20px;"><i class="fas fa-inbox"></i> Received Interests</h3>
            <?php if(empty($received)): ?>
                <p class="text-muted">No one has sent you an interest yet.</p>
            <?php else: ?>
                <?php foreach($received as $req): ?>
                    <div style="background: white; padding: 20px; border-radius: var(--radius); box-shadow: var(--shadow-sm); margin-bottom: 15px; border-left: 4px solid var(--secondary);">
                        <h4 style="margin-bottom: 5px;"><?php echo htmlspecialchars($req['full_name']); ?></h4>
                        <p style="font-size: 0.9rem; color: #666;">Edu: <?php echo htmlspecialchars($req['education'] ?? 'N/A'); ?> | Rasi: <?php echo htmlspecialchars($req['rasi'] ?? 'N/A'); ?></p>
                        
                        <div style="margin-top: 15px;">
                            <?php if($req['status'] === 'pending'): ?>
                                <form action="connections.php" method="POST" style="display: inline-block; margin-right: 10px;">
                                    <input type="hidden" name="conn_id" value="<?php echo $req['id']; ?>">
                                    <input type="hidden" name="action" value="accepted">
                                    <button type="submit" class="btn btn-primary" style="padding: 5px 15px; font-size: 0.9rem;">Accept</button>
                                </form>
                                <form action="connections.php" method="POST" style="display: inline-block;">
                                    <input type="hidden" name="conn_id" value="<?php echo $req['id']; ?>">
                                    <input type="hidden" name="action" value="rejected">
                                    <button type="submit" class="btn btn-secondary" style="padding: 5px 15px; font-size: 0.9rem;">Reject</button>
                                </form>
                            <?php elseif($req['status'] === 'accepted'): ?>
                                <span style="color: green; font-weight: bold;"><i class="fas fa-check"></i> Accepted</span>
                                <div style="margin-top: 10px; background: #f9f9f9; padding: 10px; border-radius: 5px;">
                                    <i class="fas fa-phone"></i> Contact: <?php echo htmlspecialchars($req['phone']); ?>
                                </div>
                            <?php else: ?>
                                <span style="color: red;"><i class="fas fa-times"></i> Rejected</span>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- Sent Requests -->
        <div style="flex: 1; min-width: 300px;">
            <h3 style="color: var(--primary); margin-bottom: 20px;"><i class="fas fa-paper-plane"></i> Sent Interests</h3>
            <?php if(empty($sent)): ?>
                <p class="text-muted">You haven't sent any connection requests.</p>
            <?php else: ?>
                <?php foreach($sent as $req): ?>
                    <div style="background: white; padding: 20px; border-radius: var(--radius); box-shadow: var(--shadow-sm); margin-bottom: 15px;">
                        <h4 style="margin-bottom: 5px;"><?php echo htmlspecialchars($req['full_name']); ?></h4>
                        <p style="font-size: 0.9rem; color: #666;">Rasi: <?php echo htmlspecialchars($req['rasi'] ?? 'N/A'); ?></p>
                        
                        <div style="margin-top: 10px; font-size: 0.9rem;">
                            Status: 
                            <?php if($req['status'] === 'pending'): ?>
                                <span style="color: orange; font-weight: bold;">Pending Reply</span>
                            <?php elseif($req['status'] === 'accepted'): ?>
                                <span style="color: green; font-weight: bold;">Accepted!</span>
                            <?php else: ?>
                                <span style="color: red; font-weight: bold;">Declined</span>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

    </div>
</div>

<?php require_once 'inc/footer.php'; ?>
