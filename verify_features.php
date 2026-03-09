<?php
require_once __DIR__ . '/inc/config.php';

try {
    // Clear existing for clean test (optional, but good for repeatable verification)
    $pdo->exec("DELETE FROM success_stories WHERE couple_name = 'Test Couple'");
    $pdo->exec("DELETE FROM testimonials WHERE name = 'Test User'");

    // 1. Insert Sample Success Story
    $stmt1 = $pdo->prepare("INSERT INTO success_stories (couple_name, wedding_date, story, status) VALUES (?, ?, ?, 'approved')");
    $stmt1->execute(['Test Couple', '2025-01-01', 'This is a test success story to verify database integration.']);
    
    // 2. Insert Sample Testimonial
    $stmt2 = $pdo->prepare("INSERT INTO testimonials (name, content, rating, status) VALUES (?, ?, ?, 'approved')");
    $stmt2->execute(['Test User', 'Excellent platform! This is a test testimonial.', 5]);

    echo "Verification data inserted successfully.\n";

    // 3. Verify Retrieval
    $check1 = $pdo->query("SELECT COUNT(*) FROM success_stories WHERE status = 'approved'")->fetchColumn();
    $check2 = $pdo->query("SELECT COUNT(*) FROM testimonials WHERE status = 'approved'")->fetchColumn();

    echo "Approved Success Stories: $check1\n";
    echo "Approved Testimonials: $check2\n";

    if ($check1 > 0 && $check2 > 0) {
        echo "VERIFICATION SUCCESSFUL";
    } else {
        echo "VERIFICATION FAILED: Data not found.";
    }

} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage();
}
?>
