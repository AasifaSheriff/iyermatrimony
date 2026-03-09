<?php
require_once __DIR__ . '/inc/config.php';
require_once 'inc/header.php';

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $couple_name = trim($_POST['couple_name'] ?? '');
    $wedding_date = $_POST['wedding_date'] ?? '';
    $story = trim($_POST['story'] ?? '');
    $user_id = $_SESSION['user_id'] ?? null;

    if (empty($couple_name) || empty($story)) {
        $error = "Please fill in all required fields.";
    } else {
        $photo_url = '';
        if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = 'assets/images/success/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            $file_ext = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
            $file_name = uniqid('success_') . '.' . $file_ext;
            $target_file = $upload_dir . $file_name;
            
            if (move_uploaded_file($_FILES['photo']['tmp_name'], $target_file)) {
                $photo_url = $target_file;
            }
        }

        try {
            $stmt = $pdo->prepare("INSERT INTO success_stories (user_id, couple_name, wedding_date, story, photo_url, status) VALUES (?, ?, ?, ?, ?, 'pending')");
            $stmt->execute([$user_id, $couple_name, $wedding_date, $story, $photo_url]);
            $message = "Your success story has been submitted and is awaiting approval. Thank you for sharing!";
        } catch (PDOException $e) {
            $error = "An error occurred while saving your story. Please try again later.";
        }
    }
}
?>

<div class="container pb-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="form-card" style="max-width: 100%;">
                <div class="text-center mb-4">
                    <h2 class="section-title">Share Your Success Story</h2>
                    <p class="text-muted">Tell us how you found your soulmate on Iyer Matrimony.</p>
                </div>

                <?php if ($message): ?>
                    <div class="alert alert-success"><?php echo $message; ?></div>
                <?php endif; ?>

                <?php if ($error): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>

                <form action="submit_success.php" method="POST" enctype="multipart/form-data">
                    <div class="form-group mb-3">
                        <label for="couple_name">Couple Name <span class="text-danger">*</span></label>
                        <input type="text" name="couple_name" id="couple_name" class="form-control" placeholder="e.g. Ramesh & Sreeja" required>
                    </div>

                    <div class="form-group mb-3">
                        <label for="wedding_date">Wedding Date</label>
                        <input type="date" name="wedding_date" id="wedding_date" class="form-control">
                    </div>

                    <div class="form-group mb-3">
                        <label for="photo">Couple Photo (Optional)</label>
                        <input type="file" name="photo" id="photo" class="form-control" accept="image/*">
                        <small class="text-muted">Share a beautiful moment from your wedding.</small>
                    </div>

                    <div class="form-group mb-4">
                        <label for="story">Your Story <span class="text-danger">*</span></label>
                        <textarea name="story" id="story" class="form-control" rows="6" placeholder="Tell us about your journey..." required></textarea>
                    </div>

                    <div class="text-center">
                        <button type="submit" class="btn btn-gold px-5">Submit Story</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once 'inc/footer.php'; ?>
