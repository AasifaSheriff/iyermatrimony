<?php
require_once __DIR__.'/inc/config.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$user_id = $_SESSION['user_id'];

// Check current subscription status
$stmt = $pdo->prepare("SELECT plan_name, status FROM payments WHERE user_id = ? AND status = 'completed' ORDER BY id DESC LIMIT 1");
$stmt->execute([$user_id]);
$current_plan = $stmt->fetch();

require_once 'inc/header.php';
?>

<div class="container pb-4">

    <?php if ($current_plan): ?>
        <div class="alert alert-success text-center mb-4" style="max-width: 600px; margin: 0 auto 30px;">
            <i class="fas fa-crown text-warning"></i> You are currently subscribed to the <strong><?php echo htmlspecialchars($current_plan['plan_name']); ?></strong> plan.
        </div>
    <?php endif; ?>

    <div style="display: flex; flex-wrap: wrap; gap: 30px; justify-content: center;">

        <!-- Basic Plan -->
        <div class="card" style="flex: 1; min-width: 280px; max-width: 350px; border-top: 5px solid #ccc;">
            <div class="card-body text-center" style="padding: 40px 20px;">
                <h3 style="color: #666;">Gold Plan</h3>
                <h2 style="font-size: 2.5rem; color: #333; margin: 20px 0;">₹1,999<span style="font-size: 1rem; color: #999;">/3 Months</span></h2>
                <ul style="list-style: none; padding: 0; margin-bottom: 30px; text-align: left; color: #555;">
                    <li style="margin-bottom: 10px;"><i class="fas fa-check text-success"></i> View unlimited profiles</li>
                    <li style="margin-bottom: 10px;"><i class="fas fa-check text-success"></i> Send up to 50 interests</li>
                    <li style="margin-bottom: 10px;"><i class="fas fa-times text-danger"></i> View contact numbers</li>
                    <li style="margin-bottom: 10px;"><i class="fas fa-times text-danger"></i> Priority placement</li>
                </ul>
                <form action="payment_process.php" method="POST">
                    <input type="hidden" name="plan" value="Gold Plan">
                    <input type="hidden" name="amount" value="1999">
                    <button type="submit" class="btn btn-secondary" style="width: 100%;">Choose Gold</button>
                </form>
            </div>
        </div>

        <!-- Premium Plan -->
        <div class="card" style="flex: 1; min-width: 280px; max-width: 350px; border-top: 5px solid var(--secondary); transform: scale(1.05); z-index: 1;">
            <div style="background: var(--secondary); color: white; text-align: center; padding: 5px; font-weight: bold; font-size: 0.9rem;">MOST POPULAR</div>
            <div class="card-body text-center" style="padding: 40px 20px;">
                <h3 style="color: var(--secondary);">Platinum Plan</h3>
                <h2 style="font-size: 2.5rem; color: #333; margin: 20px 0;">₹3,999<span style="font-size: 1rem; color: #999;">/6 Months</span></h2>
                <ul style="list-style: none; padding: 0; margin-bottom: 30px; text-align: left; color: #555;">
                    <li style="margin-bottom: 10px;"><i class="fas fa-check text-success"></i> View unlimited profiles</li>
                    <li style="margin-bottom: 10px;"><i class="fas fa-check text-success"></i> Send unlimited interests</li>
                    <li style="margin-bottom: 10px;"><i class="fas fa-check text-success"></i> View contact numbers</li>
                    <li style="margin-bottom: 10px;"><i class="fas fa-check text-success"></i> Priority placement in search</li>
                </ul>
                <form action="payment_process.php" method="POST">
                    <input type="hidden" name="plan" value="Platinum Plan">
                    <input type="hidden" name="amount" value="3999">
                    <button type="submit" class="btn btn-gold" style="width: 100%; border-radius: 30px;">Choose Platinum</button>
                </form>
            </div>
        </div>

    </div>
</div>

<?php require_once 'inc/footer.php'; ?>

<?php require_once 'inc/footer.php'; ?>