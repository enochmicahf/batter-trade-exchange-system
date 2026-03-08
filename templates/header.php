<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../src/complaints.php';
$notifications = [];
if (isset($_SESSION['user_id'])) {
    $notifications = get_user_notifications($_SESSION['user_id']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Digital Barter & Trade</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <header>
        <div class="container">
            <h1><a href="/">KIU Student Complaint System</a></h1>
            <nav>
                <a href="/">Home</a>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <?php if ($_SESSION['role'] === 'student'): ?>
                        <a href="/submit-complaint">Submit Complaint</a>
                        <a href="/my-complaints">My Complaints</a>
                    <?php else: ?>
                        <a href="/admin-dashboard">Admin Dashboard</a>
                        <a href="/reports">Reports</a>
                    <?php endif; ?>
                    <a href="/logout">Logout</a>
                <?php else: ?>
                    <a href="/login">Login</a>
                    <a href="/register">Register</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>
    <div class="container">
        <?php foreach ($notifications as $notif): ?>
            <?php if (!$notif['is_read']): ?>
                <div class="notification" style="background: #eef; border: 1px solid #ccf; padding: 10px; margin-bottom: 10px;">
                    <?= htmlspecialchars($notif['message']) ?>
                    <small>(<?= $notif['created_at'] ?>)</small>
                </div>
            <?php endif; ?>
        <?php endforeach; ?>