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

require_once 'inc/header.php';
?>

<div class="container">
    <div class="dashboard-layout mt-4">

        <!-- Sidebar -->
        <div class="dashboard-sidebar-wrapper">
            <?php require_once 'inc/sidebar.php'; ?>
        </div>

        <!-- Main Content (My Account) -->
        <div class="dashboard-content">

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px;">

                <!-- Profile Status Card -->
                <div style="background: white; padding: 25px; border-radius: var(--radius-lg); box-shadow: var(--shadow-sm); border-top: 4px solid var(--primary);">
                    <h4 style="color: var(--primary); margin-bottom: 15px;"><i class="fas fa-user-circle"></i> Profile Status</h4>
                    <?php
                    $profile_filled = !empty($profile['education']) && !empty($profile['occupation']);
                    if ($profile_filled):
                    ?>
                        <p class="text-success"><i class="fas fa-check-circle"></i> Complete</p>
                    <?php else: ?>
                        <p class="text-danger"><i class="fas fa-exclamation-circle"></i> Incomplete</p>
                        <a href="editprofile.php" class="btn btn-secondary mt-3" style="padding: 5px 15px; font-size: 0.9rem;">Complete Now</a>
                    <?php endif; ?>
                </div>

                <!-- Horoscope Status Card -->
                <div style="background: white; padding: 25px; border-radius: var(--radius-lg); box-shadow: var(--shadow-sm); border-top: 4px solid var(--secondary);">
                    <h4 style="color: var(--secondary); margin-bottom: 15px;"><i class="fas fa-star-and-crescent"></i> Horoscope</h4>
                    <?php
                    $stmt = $pdo->prepare("SELECT rasi FROM horoscopes WHERE user_id = ?");
                    $stmt->execute([$user_id]);
                    $horo = $stmt->fetch();
                    if (!empty($horo['rasi'])):
                    ?>
                        <p class="text-success"><i class="fas fa-check-circle"></i> Linked</p>
                    <?php else: ?>
                        <p class="text-danger"><i class="fas fa-exclamation-circle"></i> Missing</p>
                        <a href="horoscope.php" class="btn btn-secondary mt-3" style="padding: 5px 15px; font-size: 0.9rem;">Add Jathagam</a>
                    <?php endif; ?>
                </div>

                <!-- Match Stats -->
                <div style="background: white; padding: 25px; border-radius: var(--radius-lg); box-shadow: var(--shadow-sm); border-top: 4px solid #28a745;">
                    <h4 style="color: #28a745; margin-bottom: 15px;"><i class="fas fa-heart"></i> Matches</h4>
                    <?php
                    $stmt = $pdo->prepare("SELECT COUNT(*) FROM connections WHERE receiver_id = ? AND status = 'pending'");
                    $stmt->execute([$user_id]);
                    $pending = $stmt->fetchColumn();
                    ?>
                    <h2 style="margin: 0; color: #333; font-size: 2rem;"><?php echo $pending; ?></h2>
                    <p class="text-muted" style="margin-top: 5px; font-size: 0.9rem;">Pending Interests</p>
                    <a href="connections.php" class="btn btn-primary mt-2" style="padding: 5px 15px; font-size: 0.9rem;">View All</a>
                </div>

            </div>

            <div style="margin-top: 30px; background: white; padding: 25px; border-radius: var(--radius-lg); box-shadow: var(--shadow-sm);">
                <h3 style="margin-bottom: 20px; color: var(--primary);">Quick Actions</h3>
                <div style="display: flex; gap: 15px; flex-wrap: wrap;">
                    <a href="search.php" class="btn btn-gold"><i class="fas fa-search"></i> Find Partner</a>
                    <a href="orders.php" class="btn btn-secondary"><i class="fas fa-crown"></i> Upgrade Plan</a>
                </div>
            </div>

        </div>

    </div>
</div>

<?php require_once 'inc/footer.php'; ?>

<?php require_once 'inc/footer.php'; ?>