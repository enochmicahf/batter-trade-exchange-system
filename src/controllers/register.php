<?php

require_once '../src/auth.php';

if (isset($_POST['email']) && isset($_POST['password'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $role = $_POST['role'] ?? 'student';
    $full_name = $_POST['full_name'] ?? '';

    if (register_user($email, $password, $role, $full_name)) {
        header('Location: /login');
    } else {
        // Ideally, show an error message
        header('Location: /register');
    }
} else {
    header('Location: /register');
}