<?php
require_once __DIR__ . '/inc/config.php';
require_once 'inc/header.php';

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $rating = (int)($_POST['rating'] ?? 5);
    $content = trim($_POST['content'] ?? '');
    $user_id = $_SESSION['user_id'] ?? null;

    if (empty($name) || empty($content)) {
        $error = "Please fill in all required fields.";
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO testimonials (user_id, name, content, rating, status) VALUES (?, ?, ?, ?, 'pending')");
            $stmt->execute([$user_id, $name, $content, $rating]);
            $message = "Your testimonial has been submitted and is awaiting approval. Thank you for your feedback!";
        } catch (PDOException $e) {
            $error = "An error occurred while saving your testimonial. Please try again later.";
        }
    }
}
?>

<div class="container pb-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="form-card" style="max-width: 100%;">
                <div class="text-center mb-4">
                    <h2 class="section-title">Submit a Testimonial</h2>
                    <p class="text-muted">We value your feedback and experience with our platform.</p>
                </div>

                <?php if ($message): ?>
                    <div class="alert alert-success"><?php echo $message; ?></div>
                <?php endif; ?>

                <?php if ($error): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>

                <form action="submit_testimonial.php" method="POST">
                    <div class="form-group mb-3">
                        <label for="name">Your Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="name" class="form-control" placeholder="Your Name" required>
                    </div>

                    <div class="form-group mb-3">
                        <label for="rating">Rating</label>
                        <select name="rating" id="rating" class="form-control">
                            <option value="5">5 Stars - Excellent</option>
                            <option value="4">4 Stars - Very Good</option>
                            <option value="3">3 Stars - Good</option>
                            <option value="2">2 Stars - Fair</option>
                            <option value="1">1 Star - Poor</option>
                        </select>
                    </div>

                    <div class="form-group mb-4">
                        <label for="content">Your Feedback <span class="text-danger">*</span></label>
                        <textarea name="content" id="content" class="form-control" rows="6" placeholder="Tell us what you like about Iyer Matrimony..." required></textarea>
                    </div>

                    <div class="text-center">
                        <button type="submit" class="btn btn-gold px-5">Submit Testimonial</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once 'inc/footer.php'; ?>
