<?php
require_once __DIR__.'/inc/config.php';

if(!isLoggedIn()) {
    redirect('login.php');
}

$user_id = $_SESSION['user_id'];
$results = [];

if($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['search'])) {
    
    // Get searcher gender
    $stmt = $pdo->prepare("SELECT gender FROM profiles WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $search_gender = ($stmt->fetchColumn() === 'male') ? 'female' : 'male';

    $occupation = !empty($_GET['occupation']) ? trim($_GET['occupation']) : '';
    $education = !empty($_GET['education']) ? trim($_GET['education']) : '';

    $query = "SELECT p.*, h.rasi, h.nakshatra 
              FROM profiles p 
              LEFT JOIN horoscopes h ON p.user_id = h.user_id 
              WHERE p.user_id != ? AND p.gender = ? 
              AND p.user_id NOT IN (SELECT blocked_id FROM blocks WHERE user_id = ?) 
              AND p.user_id NOT IN (SELECT user_id FROM blocks WHERE blocked_id = ?)";
    $params = [$user_id, $search_gender, $user_id, $user_id];

    if($occupation) {
        $query .= " AND p.occupation LIKE ?";
        $params[] = "%$occupation%";
    }
    if($education) {
        $query .= " AND p.education LIKE ?";
        $params[] = "%$education%";
    }

    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $results = $stmt->fetchAll();
}

require_once 'inc/header.php';
?>
<div class="container pb-4">
    <div class="dashboard-layout mt-4">
        <div class="dashboard-sidebar-wrapper">
            <?php require_once 'inc/sidebar.php'; ?>
        </div>
        <div class="dashboard-content">

            <div style="background: white; padding: 20px; border-radius: var(--radius); box-shadow: var(--shadow-sm); margin-bottom: 30px;">
                <form action="prosearch.php" method="GET" style="display: flex; gap: 15px; flex-wrap: wrap; align-items: flex-end;">
                    <div class="form-group" style="margin: 0; flex: 1;">
                        <label>Education</label>
                        <input type="text" name="education" class="form-control" placeholder="E.g., B.Tech, Master's" value="<?php echo htmlspecialchars($_GET['education'] ?? ''); ?>">
                    </div>
                    <div class="form-group" style="margin: 0; flex: 1;">
                        <label>Occupation</label>
                        <input type="text" name="occupation" class="form-control" placeholder="E.g., Software Engineer, Doctor" value="<?php echo htmlspecialchars($_GET['occupation'] ?? ''); ?>">
                    </div>
                    <div class="form-group" style="margin: 0;">
                        <button type="submit" name="search" value="1" class="btn btn-primary" style="height: 46px;"><i class="fas fa-search-plus"></i> Search</button>
                    </div>
                </form>
            </div>

            <!-- Results -->
            <div class="grid-cards">
                <?php if(isset($_GET['search']) && empty($results)): ?>
                    <p style="grid-column: 1 / -1; text-align: center; color: var(--text-muted); padding: 40px;">No matches found acting in these professions.</p>
                <?php else: ?>
                    <?php foreach($results as $row): 
                        $age = date_diff(date_create($row['dob']), date_create('today'))->y;
                    ?>
                        <div class="card" style="border: 2px solid var(--primary-light);">
                            <div class="card-body">
                                <h3 class="card-title"><?php echo htmlspecialchars($row['full_name']); ?></h3>
                                <p class="card-text mb-2"><strong>Edu:</strong> <?php echo htmlspecialchars($row['education'] ?? 'N/A'); ?></p>
                                <p class="card-text mb-2"><strong>Occ:</strong> <?php echo htmlspecialchars($row['occupation'] ?? 'N/A'); ?></p>
                                <hr style="margin: 10px 0; border: 0; border-top: 1px solid #eee;">
                                <div class="d-flex gap-2">
                                    <form action="connections.php" method="POST" style="flex: 1;">
                                        <input type="hidden" name="connect_id" value="<?php echo $row['user_id']; ?>">
                                        <button type="submit" class="btn btn-secondary" style="width: 100%;"><i class="fas fa-heart"></i> Connect</button>
                                    </form>
                                    <button class="btn btn-outline-danger block-btn" 
                                            data-id="<?php echo $row['user_id']; ?>" 
                                            title="Block Profile"
                                            style="width: 46px; display: flex; align-items: center; justify-content: center;">
                                        <i class="fas fa-ban"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<div id="fav-toast" style="position:fixed; bottom:30px; left:50%; transform:translateX(-50%) translateY(80px); background:rgba(0,0,0,0.8); color:white; padding:12px 24px; border-radius:30px; font-size:.9rem; z-index:9999; opacity:0; transition:all .4s ease; pointer-events:none;">
    <i class="fas fa-ban" style="color:#dc3545; margin-right:8px;"></i>
    <span id="fav-toast-msg">Profile Blocked</span>
</div>

<script>
    document.querySelectorAll('.block-btn').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            if(!confirm('Are you sure you want to block this profile?')) return;
            
            const profileId = this.dataset.id;
            const btn = this;

            fetch('toggle_block.php?action=block&profile_id=' + profileId, {
                    method: 'GET',
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                })
                .then(r => r.json())
                .then(function(data) {
                    if (data.success) {
                        const toast = document.getElementById('fav-toast');
                        document.getElementById('fav-toast-msg').textContent = data.msg;
                        toast.style.opacity = '1';
                        toast.style.transform = 'translateX(-50%) translateY(0)';
                        
                        btn.closest('.card').style.opacity = '0.3';
                        btn.closest('.card').style.pointerEvents = 'none';
                        btn.innerHTML = '<i class="fas fa-check"></i>';

                        setTimeout(function() {
                            toast.style.opacity = '0';
                            toast.style.transform = 'translateX(-50%) translateY(80px)';
                        }, 2500);
                    }
                });
        });
    });
</script>

<?php require_once 'inc/footer.php'; ?>
