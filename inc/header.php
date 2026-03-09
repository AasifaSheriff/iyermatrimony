<?php if(session_status() !== PHP_SESSION_ACTIVE) session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iyer Matrimony - Find Your Perfect Match</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Bootstrap 5 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <!-- Custom CSS (overrides Bootstrap) -->
    <link rel="stylesheet" href="assets/css/style.css">
    <!-- Google reCAPTCHA -->
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
</head>
<body>

<header class="navbar">
    <div class="container nav-container">
        <a href="index.php" class="logo">
            <span class="logo-text">Iyer Matrimony</span>
            <span class="logo-sub">Tradition meets Tomorrow</span>
        </a>
        
        <nav class="nav-links">
            <?php if(isset($_SESSION['user_id'])): ?>
                <!-- Logged In Nav -->
                <a href="index.php">Home</a>
                <a href="myaccount.php">My Account</a>
                <a href="prosearch.php">My Matches</a>
                <a href="search.php">Partner Search</a>
                <a href="orders.php">My Orders</a>
                <a href="contact.php">Support</a>
                <a href="faq.php">FAQ</a>
                <a href="logout.php" class="btn btn-secondary" style="margin-left:10px;">Logout</a>
            <?php else: ?>
                <!-- Logged Out Nav -->
                <a href="index.php">Home</a>
                <a href="search.php">Search</a>
                <a href="faq.php">FAQ</a>
                <a href="contact.php">Contact Us</a>
                <a href="login.php" class="btn btn-secondary" style="margin-left: 10px;">Login</a>
                <a href="register.php" class="btn btn-primary text-white" style="margin-left: 10px;">Register Free</a>
            <?php endif; ?>
        </nav>

        <div class="mobile-menu-btn">
            <i class="fas fa-bars"></i>
        </div>
    </div>
</header>

<?php include 'inc/breadcrumb.php'; ?>

<?php $current_page = basename($_SERVER['PHP_SELF']); ?>
<main class="<?php echo ($current_page === 'index.php') ? '' : 'main-content'; ?>">
