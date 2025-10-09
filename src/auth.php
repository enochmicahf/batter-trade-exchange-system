<?php

require_once 'database.php';

function register_user($email, $password) {
    $pdo = get_db_connection();
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("INSERT INTO users (email, password) VALUES (?, ?)");
    try {
        $stmt->execute([$email, $hashed_password]);
        return true;
    } catch (PDOException $e) {
        // Handle duplicate email error
        if ($e->getCode() == 23000) {
            return false;
        }
        throw $e;
    }
}

function login_user($email, $password) {
    $pdo = get_db_connection();
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        session_start();
        $_SESSION['user_id'] = $user['id'];
        return true;
    }
    return false;
}

function is_logged_in() {
    session_start();
    return isset($_SESSION['user_id']);
}

function logout_user() {
    session_start();
    session_unset();
    session_destroy();
}