<?php
require_once __DIR__.'/inc/config.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$user_id = $_SESSION['user_id'];

// Get Profile Info
$stmt = $pdo->prepare("SELECT * FROM profiles WHERE user_id = ?");
$stmt->execute([$user_id]);
$profile = $stmt->fetch();

// Get Pending Connection Requests (received)
$stmt = $pdo->prepare("SELECT c.id, p.full_name, c.created_at FROM connections c JOIN profiles p ON c.sender_id = p.user_id WHERE c.receiver_id = ? AND c.status = 'pending'");
$stmt->execute([$user_id]);
$pending_requests = $stmt->fetchAll();

require_once 'inc/header.php';
?>

<div class="container">

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px;">

        <!-- Profile Completion Card -->
        <div style="background: white; padding: 30px; border-radius: var(--radius-lg); box-shadow: var(--shadow-sm);">
            <h4 style="color: var(--primary); margin-bottom: 20px;"><i class="fas fa-user-circle"></i> Profile Status</h4>
            <?php
            $profile_filled = !empty($profile['education']) && !empty($profile['occupation']);
            if ($profile_filled):
            ?>
                <p class="text-success"><i class="fas fa-check-circle"></i> Profile is complete.</p>
            <?php else: ?>
                <p class="text-danger"><i class="fas fa-exclamation-circle"></i> Your profile is incomplete. This affects your visibility.</p>
                <a href="profile.php" class="btn btn-secondary mt-4">Complete Profile</a>
            <?php endif; ?>
        </div>

        <!-- Horoscope Details Card -->
        <div style="background: white; padding: 30px; border-radius: var(--radius-lg); box-shadow: var(--shadow-sm);">
            <h4 style="color: var(--primary); margin-bottom: 20px;"><i class="fas fa-star-and-crescent"></i> Horoscope (Jathakam)</h4>
            <?php
            $stmt = $pdo->prepare("SELECT rasi FROM horoscopes WHERE user_id = ?");
            $stmt->execute([$user_id]);
            $horo = $stmt->fetch();
            if (!empty($horo['rasi'])):
            ?>
                <p class="text-success"><i class="fas fa-check-circle"></i> Horoscope details linked.</p>
                <a href="horoscope.php" class="btn btn-secondary mt-4">View/Edit Detail</a>
            <?php else: ?>
                <p class="text-danger"><i class="fas fa-exclamation-circle"></i> Please enter your astrological details for proper matchmaking.</p>
                <a href="horoscope.php" class="btn btn-secondary mt-4">Add Horosope Details</a>
            <?php endif; ?>
        </div>

        <!-- Connection Requests -->
        <div style="background: white; padding: 30px; border-radius: var(--radius-lg); box-shadow: var(--shadow-sm);">
            <h4 style="color: var(--primary); margin-bottom: 20px;"><i class="fas fa-heart"></i> Connection Requests</h4>
            <?php if (count($pending_requests) > 0): ?>
                <p>You have <strong><?php echo count($pending_requests); ?></strong> new pending request(s).</p>
                <a href="connections.php" class="btn btn-primary mt-4">Review Requests</a>
            <?php else: ?>
                <p class="text-muted">No new connection requests at the moment.</p>
                <a href="search.php" class="btn btn-secondary mt-4">Find Matches</a>
            <?php endif; ?>
        </div>

    </div>
</div>

<?php require_once 'inc/footer.php'; ?>