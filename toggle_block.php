<?php
/**
 * toggle_block.php
 * Handles Block / Unblock action via AJAX.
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
$blocked_id = (int)($_REQUEST['profile_id'] ?? 0);
$action     = trim($_REQUEST['action'] ?? '');
$is_ajax    = !empty($_SERVER['HTTP_X_REQUESTED_WITH']);

if(!$blocked_id || $blocked_id === $user_id) {
    if($is_ajax) { echo json_encode(['success'=>false,'msg'=>'Invalid profile']); exit; }
    redirect('search.php');
}

if($action === 'block') {
    // Avoid duplicates
    $check = $pdo->prepare("SELECT id FROM blocks WHERE user_id=? AND blocked_id=?");
    $check->execute([$user_id, $blocked_id]);
    if(!$check->fetch()) {
        $pdo->prepare("INSERT INTO blocks (user_id, blocked_id) VALUES (?,?)")->execute([$user_id, $blocked_id]);
        $msg = 'Profile blocked successfully.';
        $status = 'blocked';
    } else {
        $msg = 'Profile already blocked.';
        $status = 'exists';
    }
} elseif($action === 'unblock') {
    $pdo->prepare("DELETE FROM blocks WHERE user_id=? AND blocked_id=?")->execute([$user_id, $blocked_id]);
    $msg = 'Profile unblocked.';
    $status = 'unblocked';
} else {
    // Toggle
    $check = $pdo->prepare("SELECT id FROM blocks WHERE user_id=? AND blocked_id=?");
    $check->execute([$user_id, $blocked_id]);
    if($check->fetch()) {
        $pdo->prepare("DELETE FROM blocks WHERE user_id=? AND blocked_id=?")->execute([$user_id, $blocked_id]);
        $msg = 'Profile unblocked.';
        $status = 'unblocked';
    } else {
        $pdo->prepare("INSERT INTO blocks (user_id, blocked_id) VALUES (?,?)")->execute([$user_id, $blocked_id]);
        $msg = 'Profile blocked successfully.';
        $status = 'blocked';
    }
}

if($is_ajax) {
    echo json_encode(['success' => true, 'msg' => $msg, 'status' => $status]);
    exit;
}

// Non-AJAX fallback
redirect('blockedprofile.php');
