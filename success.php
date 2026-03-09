<?php 
require_once __DIR__.'/inc/config.php'; 
require_once 'inc/header.php'; 

// Fetch approved success stories
$stmt = $pdo->prepare("SELECT * FROM success_stories WHERE status = 'approved' ORDER BY created_at DESC");
$stmt->execute();
$stories = $stmt->fetchAll();
?>

<div class="container pb-5">
    <div class="text-center mb-5">
        <h2 class="section-title">Success Stories</h2>
        <p class="text-muted">Real stories from our happy couples who found their match here.</p>
        <a href="submit_success.php" class="btn btn-gold mt-2">Share Your Story</a>
    </div>

    <div class="row g-4">
        <?php if (empty($stories)): ?>
            <div class="col-12 text-center py-5">
                <div style="background: white; padding: 40px; border-radius: var(--radius-lg); box-shadow: var(--shadow-sm);">
                    <i class="fas fa-heart text-muted mb-3" style="font-size: 3rem;"></i>
                    <h3>No stories yet</h3>
                    <p class="text-muted">Be the first to share your beautiful journey with us.</p>
                </div>
            </div>
        <?php else: ?>
            <?php foreach ($stories as $story): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100">
                        <?php if ($story['photo_url']): ?>
                            <img src="<?php echo htmlspecialchars($story['photo_url']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($story['couple_name']); ?>" style="height: 200px; object-fit: cover;">
                        <?php else: ?>
                            <div class="card-img" style="height: 200px; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%); color: white;">
                                <i class="fas fa-rings-wedding" style="font-size: 3rem;"></i>
                            </div>
                        <?php endif; ?>
                        <div class="card-body">
                            <h4 class="card-title"><?php echo htmlspecialchars($story['couple_name']); ?></h4>
                            <?php if ($story['wedding_date']): ?>
                                <p class="text-muted small mb-2"><i class="fas fa-calendar-alt me-1"></i> Married: <?php echo date('M d, Y', strtotime($story['wedding_date'])); ?></p>
                            <?php endif; ?>
                            <p class="card-text"><?php echo nl2br(htmlspecialchars($story['story'])); ?></p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<?php require_once 'inc/footer.php'; ?>
