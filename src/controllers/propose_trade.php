<?php
session_start();
require_once '../src/auth.php';
require_once '../src/trades.php';

if (!is_logged_in()) {
    header('Location: /login');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $proposer_id = $_SESSION['user_id'];
    $responder_id = $_POST['responder_id'];
    $responder_product_id = $_POST['responder_product_id'];
    $proposer_product_ids = isset($_POST['proposer_product_ids']) ? $_POST['proposer_product_ids'] : [];

    if (empty($proposer_product_ids)) {
        // Should provide feedback to the user
        header('Location: /trades/propose?product_id=' . $responder_product_id);
        exit;
    }

    try {
        create_trade_proposal($proposer_id, $responder_id, $proposer_product_ids, $responder_product_id);
        header('Location: /trades');
    } catch (Exception $e) {
        // Log the error, show a generic error message
        error_log($e->getMessage());
        header('Location: /products'); // Redirect to a safe page
    }

} else {
    header('Location: /products');
}