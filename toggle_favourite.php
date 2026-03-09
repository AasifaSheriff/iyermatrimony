<?php
/**
 * toggle_favourite.php
 * Handles Add / Remove favourite via both GET (link) and POST (AJAX).
 * Usage:  toggle_favourite.php?action=add&profile_id=5
 *         toggle_favourite.php?action=remove&profile_id=5
 */
require_once __DIR__.'/inc/config.php';

if(!isLoggedIn()) {
    if(isset($_SERVER['HTTP_X_REQUESTED_WITH'])) {
        echo json_encode(['success' => false, 'msg' => 'Not logged in']);
    } else {
        redirect('login.php');
    }
    exit;
}

$user_id    = (int)$_SESSION['user_id'];
$profile_id = (int)($_REQUEST['profile_id'] ?? 0);
$action     = trim($_REQUEST['action'] ?? '');
$redirect   = $_REQUEST['redirect'] ?? 'favouriteprofile.php';
$is_ajax    = !empty($_SERVER['HTTP_X_REQUESTED_WITH']);

if(!$profile_id || $profile_id === $user_id) {
    if($is_ajax) { echo json_encode(['success'=>false,'msg'=>'Invalid profile']); exit; }
    redirect($redirect);
}

if($action === 'add') {
    // Avoid duplicates
    $check = $pdo->prepare("SELECT id FROM favorites WHERE user_id=? AND favorite_id=?");
    $check->execute([$user_id, $profile_id]);
    if(!$check->fetch()) {
        $pdo->prepare("INSERT INTO favorites (user_id, favorite_id) VALUES (?,?)")->execute([$user_id, $profile_id]);
        $msg = 'Added to favourites!';
        $status = 'added';
    } else {
        $msg = 'Already in favourites.';
        $status = 'exists';
    }
} elseif($action === 'remove') {
    $pdo->prepare("DELETE FROM favorites WHERE user_id=? AND favorite_id=?")->execute([$user_id, $profile_id]);
    $msg = 'Removed from favourites.';
    $status = 'removed';
} else {
    // Toggle
    $check = $pdo->prepare("SELECT id FROM favorites WHERE user_id=? AND favorite_id=?");
    $check->execute([$user_id, $profile_id]);
    if($check->fetch()) {
        $pdo->prepare("DELETE FROM favorites WHERE user_id=? AND favorite_id=?")->execute([$user_id, $profile_id]);
        $msg = 'Removed from favourites.';
        $status = 'removed';
    } else {
        $pdo->prepare("INSERT INTO favorites (user_id, favorite_id) VALUES (?,?)")->execute([$user_id, $profile_id]);
        $msg = 'Added to favourites!';
        $status = 'added';
    }
}

if($is_ajax) {
    echo json_encode(['success' => true, 'msg' => $msg, 'status' => $status]);
    exit;
}

// Non-AJAX fallback: redirect back
$sep = strpos($redirect, '?') !== false ? '&' : '?';
redirect($redirect . $sep . 'fav_msg=' . urlencode($msg));
