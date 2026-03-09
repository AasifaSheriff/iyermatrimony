<?php
// sidebar.php - Assumes $pdo and session logic exist in the parent file
$user_id = $_SESSION['user_id'] ?? null;
$sidebar_name = '';
$last_login = date('d.m.Y'); // Fallback

if ($user_id) {
    // Get Name
    $stmt = $pdo->prepare("SELECT full_name FROM profiles WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $prof_info = $stmt->fetch();
    if ($prof_info) {
        $sidebar_name = explode(' ', trim($prof_info['full_name']))[0];
    }
}
?>

<div class="dashboard-sidebar">
    <div class="sidebar-header" style="text-align: center;">
        <img src="assets/img/boyimg1.png" alt="User" style="width: 80px; height: 80px; border-radius: 50%; object-fit: cover; margin-bottom: 10px; display: inline-block;">
        <h4>Hi <?php echo htmlspecialchars($sidebar_name); ?>!</h4>
        <p>Last Login: <?php echo $last_login; ?></p>
    </div>

    <ul class="sidebar-nav">
        <li><a href="viewprofile.php"><i class="fas fa-user"></i> View Profile</a></li>
        <li><a href="editprofile.php"><i class="fas fa-edit"></i> Edit Profile</a></li>
        <li><a href="jathagam.php"><i class="fas fa-scroll"></i> Jathagam</a></li>
        <li><a href="prosearch.php"><i class="fas fa-search-plus"></i> Professional Search</a></li>
        <li><a href="setpreferences.php"><i class="fas fa-sliders-h"></i> Set Preference</a></li>
        <li><a href="search.php"><i class="fas fa-search"></i> Search by preference</a></li>
        <li><a href="horoscopes.php"><i class="fas fa-star"></i> Horoscope match</a></li>
        <li><a href="changepwrd.php"><i class="fas fa-key"></i> Change password</a></li>
        <li><a href="hide.php"><i class="fas fa-eye-slash"></i> Hide profile</a></li>
    </ul>

    <div class="sidebar-header" style="margin-top: 20px; border-top: 1px solid var(--border-color); padding-top: 20px; text-align: left; padding-left: 20px; background: transparent;">
        <h4 style="color: var(--primary); margin: 0; padding-bottom: 10px;">Explore</h4>
    </div>
    <ul class="sidebar-nav">
        <li><a href="recentvisitors.php"><i class="fas fa-walking"></i> Recent Visitor</a></li>
        <li><a href="viewedprofile.php"><i class="fas fa-eye"></i> Viewed Profile</a></li>
        <li><a href="favouriteprofile.php"><i class="fas fa-heart"></i> Favourite Member</a></li>
        <li><a href="blockedprofile.php"><i class="fas fa-ban"></i> Blocked Member</a></li>
    </ul>
</div>