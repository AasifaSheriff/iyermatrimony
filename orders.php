<?php
// orders.php - Redirection to the existing payment interface structure.
require_once __DIR__.'/inc/config.php';

if(!isLoggedIn()) {
    redirect('login.php');
}

// Check if trying to view generic orders log vs making a new order 
// For now, redirect to payment page where users select a plan.
redirect('payment.php');
?>
