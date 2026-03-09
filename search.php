<?php
require_once __DIR__.'/inc/config.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$user_id = $_SESSION['user_id'];

// Get current user's gender to only show opposite gender
$stmt = $pdo->prepare("SELECT gender FROM profiles WHERE user_id = ?");
$stmt->execute([$user_id]);
$my_gender = $stmt->fetchColumn();
$search_gender = ($my_gender === 'male') ? 'female' : 'male';

$results = [];

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['search'])) {

    $age_min = !empty($_GET['age_min']) ? (int)$_GET['age_min'] : 18;
    $age_max = !empty($_GET['age_max']) ? (int)$_GET['age_max'] : 60;
    $rasi = !empty($_GET['rasi']) ? trim($_GET['rasi']) : '';

    $query = "SELECT p.*, h.rasi, h.nakshatra, h.gothram, h.dosham 
              FROM profiles p 
              LEFT JOIN horoscopes h ON p.user_id = h.user_id 
              WHERE p.user_id != ? AND p.gender = ? 
              AND p.user_id NOT IN (SELECT blocked_id FROM blocks WHERE user_id = ?) 
              AND p.user_id NOT IN (SELECT user_id FROM blocks WHERE blocked_id = ?)";
    $params = [$user_id, $search_gender, $user_id, $user_id];

    if ($rasi) {
        $query .= " AND h.rasi LIKE ?";
        $params[] = "%$rasi%";
    }

    // Simple age calculation filter in SQL
    $query .= " AND TIMESTAMPDIFF(YEAR, p.dob, CURDATE()) BETWEEN ? AND ?";
    $params[] = $age_min;
    $params[] = $age_max;

    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $results = $stmt->fetchAll();
} else {
    // Default show all opposite gender
    $stmt = $pdo->prepare("SELECT p.*, h.rasi, h.nakshatra, h.gothram, h.dosham 
                           FROM profiles p 
                           LEFT JOIN horoscopes h ON p.user_id = h.user_id 
                           WHERE p.user_id != ? AND p.gender = ? 
                           AND p.user_id NOT IN (SELECT blocked_id FROM blocks WHERE user_id = ?) 
                           AND p.user_id NOT IN (SELECT user_id FROM blocks WHERE blocked_id = ?) 
                           ORDER BY p.id DESC LIMIT 20");
    $stmt->execute([$user_id, $search_gender, $user_id, $user_id]);
    $results = $stmt->fetchAll();
}

// Handle Connect Request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['connect_id'])) {
    $receiver_id = $_POST['connect_id'];
    try {
        $stmt = $pdo->prepare("INSERT INTO connections (sender_id, receiver_id) VALUES (?, ?)");
        $stmt->execute([$user_id, $receiver_id]);
        $success_msg = "Connection request sent successfully!";
    } catch (PDOException $e) {
        $error_msg = "You have already sent a request to this user or an error occurred.";
    }
}

// Pre-load already-favourited user IDs for this session
$fav_stmt = $pdo->prepare("SELECT favorite_id FROM favorites WHERE user_id = ?");
$fav_stmt->execute([$user_id]);
$my_favs = array_column($fav_stmt->fetchAll(PDO::FETCH_ASSOC), 'favorite_id');
$my_favs = array_map('intval', $my_favs);

require_once 'inc/header.php';
?>

<div class="container">

    <?php if (isset($success_msg)): ?><div class="alert alert-success"><?php echo $success_msg; ?></div><?php endif; ?>
    <?php if (isset($error_msg)): ?><div class="alert alert-danger"><?php echo $error_msg; ?></div><?php endif; ?>

    <!-- Search Form -->
    <div style="background: white; padding: 20px; border-radius: var(--radius); box-shadow: var(--shadow-sm); margin-bottom: 30px;">
        <form action="search.php" method="GET" style="display: flex; gap: 15px; flex-wrap: wrap; align-items: flex-end;">
            <div class="form-group" style="margin: 0; flex: 1; min-width: 150px;">
                <label>Min Age</label>
                <input type="number" name="age_min" class="form-control" value="<?php echo htmlspecialchars($_GET['age_min'] ?? '18'); ?>">
            </div>
            <div class="form-group" style="margin: 0; flex: 1; min-width: 150px;">
                <label>Max Age</label>
                <input type="number" name="age_max" class="form-control" value="<?php echo htmlspecialchars($_GET['age_max'] ?? '60'); ?>">
            </div>
            <div class="form-group" style="margin: 0; flex: 2; min-width: 200px;">
                <label>Rasi (Optional)</label>
                <input type="text" name="rasi" class="form-control" placeholder="E.g., Mesham" value="<?php echo htmlspecialchars($_GET['rasi'] ?? ''); ?>">
            </div>
            <div class="form-group" style="margin: 0;">
                <button type="submit" name="search" value="1" class="btn btn-primary" style="height: 46px;"><i class="fas fa-search"></i> Search</button>
            </div>
        </form>
    </div>

    <!-- Results Grid -->
    <div class="grid-cards">
        <?php if (empty($results)): ?>
            <p style="grid-column: 1 / -1; text-align: center; color: var(--text-muted); padding: 40px;">No matches found matching your criteria.</p>
        <?php else: ?>
            <?php foreach ($results as $row):
                $age = date_diff(date_create($row['dob']), date_create('today'))->y;
                $is_fav = in_array((int)$row['user_id'], $my_favs);
                $photo_src = !empty($row['photo1']) ? htmlspecialchars($row['photo1']) : '';
            ?>
                <div class="card" style="position: relative;">
                    <!-- Favourite Heart Button -->
                    <button class="fav-btn"
                        data-id="<?php echo $row['user_id']; ?>"
                        data-fav="<?php echo $is_fav ? '1' : '0'; ?>"
                        title="<?php echo $is_fav ? 'Remove from Favourites' : 'Add to Favourites'; ?>"
                        style="position:absolute; top:10px; right:10px; z-index:10; background:white; border:none; border-radius:50%; width:36px; height:36px; display:flex; align-items:center; justify-content:center; box-shadow:0 2px 8px rgba(0,0,0,0.15); cursor:pointer; transition:all .2s; font-size:1.1rem; color:<?php echo $is_fav ? '#dc3545' : '#aaa'; ?>;">
                        <i class="fa<?php echo $is_fav ? 's' : 'r'; ?> fa-heart"></i>
                    </button>

                    <!-- Profile Photo -->
                    <div style="height: 200px; background: linear-gradient(135deg, #8B0000, #B22222); display: flex; align-items: center; justify-content: center; overflow:hidden;">
                        <?php if ($photo_src): ?>
                            <img src="<?php echo $photo_src; ?>" alt="<?php echo htmlspecialchars($row['full_name']); ?>" style="width:100%; height:100%; object-fit:cover;">
                        <?php else: ?>
                            <i class="fas fa-user-circle" style="font-size: 5rem; color:rgba(255,255,255,0.4);"></i>
                        <?php endif; ?>
                    </div>
                    <div class="card-body">
                        <h3 class="card-title"><?php echo htmlspecialchars($row['full_name']); ?></h3>
                        <p class="card-text mb-1"><strong>Age / Height:</strong> <?php echo $age; ?> Yrs / <?php echo htmlspecialchars($row['height'] ?? 'N/A'); ?></p>
                        <p class="card-text mb-1"><strong>Education:</strong> <?php echo htmlspecialchars($row['education'] ?? 'N/A'); ?></p>
                        <p class="card-text mb-1"><strong>Occupation:</strong> <?php echo htmlspecialchars($row['occupation'] ?? 'N/A'); ?></p>
                        <hr style="margin: 10px 0; border: 0; border-top: 1px solid #eee;">
                        <p class="card-text mb-1" style="font-size: 0.85rem;"><strong>Rasi:</strong> <?php echo htmlspecialchars($row['rasi'] ?? 'Not Specified'); ?></p>
                        <p class="card-text mb-3" style="font-size: 0.85rem;"><strong>Nakshatra:</strong> <?php echo htmlspecialchars($row['nakshatra'] ?? 'Not Specified'); ?></p>

                        <div class="d-flex gap-2">
                            <form action="search.php" method="POST" style="flex: 1;">
                                <input type="hidden" name="connect_id" value="<?php echo $row['user_id']; ?>">
                                <button type="submit" class="btn btn-primary" style="width: 100%; border-radius: 20px;"><i class="fas fa-paper-plane"></i> Connect</button>
                            </form>
                            <a href="horoscope.php?id=<?php echo $row['user_id']; ?>" class="btn btn-secondary" style="flex: 1; border-radius: 20px;">
                                <i class="fas fa-om"></i> Horoscope
                            </a>
                        </div>
                        <div class="mt-2">
                             <button class="btn btn-outline-danger btn-sm block-btn w-100" 
                                     data-id="<?php echo $row['user_id']; ?>" 
                                     style="border-radius: 20px; font-size: 0.8rem;">
                                 <i class="fas fa-ban"></i> Block Profile
                             </button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<!-- Favourite Toast Notification -->
<div id="fav-toast" style="position:fixed; bottom:30px; left:50%; transform:translateX(-50%) translateY(80px); background:rgba(0,0,0,0.8); color:white; padding:12px 24px; border-radius:30px; font-size:.9rem; z-index:9999; opacity:0; transition:all .4s ease; pointer-events:none;">
    <i class="fas fa-heart" style="color:#dc3545; margin-right:8px;"></i>
    <span id="fav-toast-msg">Added to Favourites!</span>
</div>

<script>
    // AJAX Favourite Toggle
    document.querySelectorAll('.fav-btn').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            const profileId = this.dataset.id;
            const isFav = this.dataset.fav === '1';
            const action = isFav ? 'remove' : 'add';
            const btn = this;

            fetch('toggle_favourite.php?action=' + action + '&profile_id=' + profileId, {
                    method: 'GET',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(r => r.json())
                .then(function(data) {
                    if (data.success) {
                        const newFav = (action === 'add');
                        btn.dataset.fav = newFav ? '1' : '0';
                        btn.style.color = newFav ? '#dc3545' : '#aaa';
                        btn.innerHTML = '<i class="fa' + (newFav ? 's' : 'r') + ' fa-heart"></i>';
                        btn.title = newFav ? 'Remove from Favourites' : 'Add to Favourites';

                        // Pulse animation
                        btn.style.transform = 'scale(1.4)';
                        setTimeout(() => btn.style.transform = 'scale(1)', 250);

                        // Show toast
                        const toast = document.getElementById('fav-toast');
                        document.getElementById('fav-toast-msg').textContent = data.msg;
                        toast.querySelector('i').className = newFav ? 'fas fa-heart' : 'fas fa-heart-broken';
                        toast.style.opacity = '1';
                        toast.style.transform = 'translateX(-50%) translateY(0)';
                        clearTimeout(window._favTimeout);
                        window._favTimeout = setTimeout(function() {
                            toast.style.opacity = '0';
                            toast.style.transform = 'translateX(-50%) translateY(80px)';
                        }, 2500);
                    }
                })
                .catch(err => console.error('Fav error:', err));
        });
    });
    // AJAX Block Toggle
    document.querySelectorAll('.block-btn').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            if(!confirm('Are you sure you want to block this profile? They will no longer see you, and you will no longer see them in searches.')) return;
            
            const profileId = this.dataset.id;
            const btn = this;

            fetch('toggle_block.php?action=block&profile_id=' + profileId, {
                    method: 'GET',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(r => r.json())
                .then(function(data) {
                    if (data.success) {
                        // Show toast
                        const toast = document.getElementById('fav-toast');
                        document.getElementById('fav-toast-msg').textContent = data.msg;
                        toast.querySelector('i').className = 'fas fa-ban';
                        toast.style.opacity = '1';
                        toast.style.transform = 'translateX(-50%) translateY(0)';
                        
                        // Hide the card
                        btn.closest('.card').style.opacity = '0.3';
                        btn.closest('.card').style.pointerEvents = 'none';
                        btn.innerHTML = '<i class="fas fa-check"></i> Blocked';

                        setTimeout(function() {
                            toast.style.opacity = '0';
                            toast.style.transform = 'translateX(-50%) translateY(80px)';
                        }, 2500);
                    }
                })
                .catch(err => console.error('Block error:', err));
        });
    });
</script>

<?php require_once 'inc/footer.php'; ?>