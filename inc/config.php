<?php
// config.php
session_start();

$host = 'localhost';
$db_name = 'iyermatrimony';
$username = 'root'; // Change if needed
$password = '';     // Change if needed

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db_name;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Helper function to check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Redirect helper
function redirect($url) {
    header("Location: $url");
    exit();
}

// reCAPTCHA keys
define('RECAPTCHA_SITE_KEY', '6Lcmx4IsAAAAALsLnbebMNebT_2N44tUpsgbrp4O');
define('RECAPTCHA_SECRET_KEY', '6Lcmx4IsAAAAAENC914UEG2PwhcwEDI6J4XpooIL');

/**
 * Verifies reCAPTCHA v2 response
 * @param string $response The g-recaptcha-response from $_POST
 * @return bool True if valid, false otherwise
 */
function verifyRecaptcha($response) {
    if (empty($response)) return false;
    
    $secret = RECAPTCHA_SECRET_KEY;
    $verifyUrl = "https://www.google.com/recaptcha/api/siteverify?secret=$secret&response=$response";
    
    $verifyResponse = file_get_contents($verifyUrl);
    $responseData = json_decode($verifyResponse);
    
    return $responseData && $responseData->success;
}
?>
