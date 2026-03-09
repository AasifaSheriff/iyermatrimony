<?php
require_once __DIR__.'/inc/config.php';

if(!isLoggedIn()) {
    redirect('login.php');
}

$user_id = $_SESSION['user_id'];

// Simulation of Payment Processing
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['plan']) && isset($_POST['amount'])) {
    
    $plan = trim($_POST['plan']);
    $amount = (float)$_POST['amount'];

    // In a real scenario, this is where we would redirect to Razorpay, Stripe, or BillDesk APIs.
    // For this simulation, we will assume the payment was instantly successful.
    
    $transaction_id = "TXN_" . strtoupper(uniqid());

    try {
        $stmt = $pdo->prepare("INSERT INTO payments (user_id, amount, plan_name, status, gateway_transaction_id) VALUES (?, ?, ?, 'completed', ?)");
        $stmt->execute([$user_id, $amount, $plan, $transaction_id]);
        
        $msg = "Payment Successful! You are now subscribed to the $plan.";
        $msg_type = "success";
    } catch(PDOException $e) {
        $msg = "Payment Simulation Failed. Database error: " . $e->getMessage();
        $msg_type = "danger";
    }

} else {
    redirect('payment.php');
}

require_once 'inc/header.php';
?>

<div class="container pb-4" style="min-height: 60vh; display: flex; align-items: center; justify-content: center;">
    <div class="text-center" style="background: white; padding: 50px; border-radius: var(--radius-lg); box-shadow: var(--shadow-md); max-width: 600px; width: 100%;">
        
        <?php if(isset($msg_type) && $msg_type === 'success'): ?>
            <i class="fas fa-check-circle" style="font-size: 5rem; color: #28a745; margin-bottom: 20px;"></i>
            <h2 style="color: #28a745; margin-bottom: 15px;">Transaction Successful</h2>
            <p style="font-size: 1.2rem; margin-bottom: 10px;"><?php echo $msg; ?></p>
            <p class="text-muted" style="margin-bottom: 30px;">Transaction ID: <strong><?php echo $transaction_id; ?></strong></p>
            <a href="dashboard.php" class="btn btn-primary">Return to Dashboard</a>
        <?php else: ?>
            <i class="fas fa-times-circle" style="font-size: 5rem; color: #dc3545; margin-bottom: 20px;"></i>
            <h2 style="color: #dc3545; margin-bottom: 15px;">Transaction Failed</h2>
            <p style="font-size: 1.2rem; margin-bottom: 30px;"><?php echo isset($msg) ? $msg : 'Unknown Error'; ?></p>
            <a href="payment.php" class="btn btn-secondary">Try Again</a>
        <?php endif; ?>
        
    </div>
</div>

<?php require_once 'inc/footer.php'; ?>
