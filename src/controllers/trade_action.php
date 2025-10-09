<?php
session_start();
require_once '../src/auth.php';
require_once '../src/trades.php';

if (!is_logged_in()) {
    header('Location: /login');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $trade_id = $_POST['trade_id'];
    $action = $_POST['action']; // 'accepted' or 'rejected'

    // First, verify the current user is the responder of this trade
    $pdo = get_db_connection();
    $stmt = $pdo->prepare("SELECT responder_id FROM trades WHERE id = ?");
    $stmt->execute([$trade_id]);
    $trade = $stmt->fetch();

    if ($trade && $trade['responder_id'] == $user_id) {
        if ($action === 'accepted' || $action === 'rejected') {
            try {
                update_trade_status($trade_id, $action);
            } catch (Exception $e) {
                // Log error
                error_log("Trade action failed: " . $e->getMessage());
            }
        }
    }
    // Redirect back to trades page regardless of outcome to prevent re-submission
    header('Location: /trades');

} else {
    header('Location: /trades');
}