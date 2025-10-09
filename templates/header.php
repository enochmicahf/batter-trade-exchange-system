<?php session_start(); ?>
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
            <h1><a href="/">Digital Barter & Trade</a></h1>
            <nav>
                <a href="/">Home</a>
                <a href="/products">Products</a>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="/trades">My Trades</a>
                    <a href="/logout">Logout</a>
                <?php else: ?>
                    <a href="/login">Login</a>
                    <a href="/register">Register</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>
    <div class="container">