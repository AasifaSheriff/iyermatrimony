<?php 
require_once __DIR__.'/inc/config.php'; 
require_once 'inc/header.php'; 

// Fetch approved testimonials
$stmt = $pdo->prepare("SELECT * FROM testimonials WHERE status = 'approved' ORDER BY created_at DESC");
$stmt->execute();
$testimonials = $stmt->fetchAll();
?>

<div class="container pb-5">
    <div class="text-center mb-5">
        <h2 class="section-title">Testimonials</h2>
        <p class="text-muted">What our members say about their experience with Iyer Matrimony.</p>
        <a href="submit_testimonial.php" class="btn btn-gold mt-2">Submit Your Testimonial</a>
    </div>

    <div class="row g-4">
        <?php if (empty($testimonials)): ?>
            <div class="col-12 text-center py-5">
                <div style="background: white; padding: 40px; border-radius: var(--radius-lg); box-shadow: var(--shadow-sm);">
                    <i class="fas fa-comment-alt text-muted mb-3" style="font-size: 3rem;"></i>
                    <h3>No testimonials yet</h3>
                    <p class="text-muted">We value your feedback. Be the first to share your experience!</p>
                </div>
            </div>
        <?php else: ?>
            <?php foreach ($testimonials as $t): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 testimonial-card border-0 shadow-sm" style="border-radius: var(--radius-lg);">
                        <div class="card-body p-4">
                            <div class="mb-3 text-warning">
                                <?php for($i=1; $i<=5; $i++): ?>
                                    <i class="fas fa-star <?php echo ($i <= $t['rating']) ? '' : 'text-muted'; ?>"></i>
                                <?php endfor; ?>
                            </div>
                            <p class="card-text font-italic">"<?php echo htmlspecialchars($t['content']); ?>"</p>
                            <div class="mt-4 border-top pt-3 d-flex align-items-center">
                                <div class="name-initial me-3" style="width: 40px; height: 40px; background: var(--primary); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold;">
                                    <?php echo strtoupper(substr($t['name'], 0, 1)); ?>
                                </div>
                                <h5 class="mb-0" style="font-size: 1rem;"><?php echo htmlspecialchars($t['name']); ?></h5>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<style>
.testimonial-card {
    transition: transform 0.3s ease;
}
.testimonial-card:hover {
    transform: translateY(-5px);
}
.card-text {
    font-style: italic;
    color: var(--text-main);
}
</style>

<?php require_once 'inc/footer.php'; ?>
