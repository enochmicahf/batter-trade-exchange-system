<?php

require_once 'database.php';

function register_user($email, $password, $role = 'student', $full_name = '') {
    $pdo = get_db_connection();
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("INSERT INTO users (email, password, role, full_name) VALUES (?, ?, ?, ?)");
    try {
        $stmt->execute([$email, $hashed_password, $role, $full_name]);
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
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['full_name'] = $user['full_name'];
        return true;
    }
    return false;
}

function is_logged_in() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    return isset($_SESSION['user_id']);
}

function get_current_user_role() {
    if (is_logged_in()) {
        return $_SESSION['role'];
    }
    return null;
}

function logout_user() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    session_unset();
    session_destroy();
}