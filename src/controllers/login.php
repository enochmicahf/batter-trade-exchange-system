<?php

require_once '../src/auth.php';

if (isset($_POST['email']) && isset($_POST['password'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    if (login_user($email, $password)) {
        header('Location: /');
    } else {
        // Ideally, show an error message
        header('Location: /login');
    }
} else {
    header('Location: /login');
}