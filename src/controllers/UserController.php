<?php

require_once '../src/auth.php';
require_once '../src/models/User.php';

class UserController
{
    public function register()
    {
        if (isset($_POST['email']) && isset($_POST['password'])) {
            $email = $_POST['email'];
            $password = $_POST['password'];

            $user = new User($email, $password);

            if (register_user($user->email, $user->password)) {
                header('Location: /login');
            } else {
                // Ideally, show an error message
                header('Location: /register');
            }
        } else {
            require '../templates/register.php';
        }
    }

    public function login()
    {
        if (isset($_POST['email']) && isset($_POST['password'])) {
            $email = $_POST['email'];
            $password = $_POST['password'];

            $user = new User($email, $password);

            if (login_user($user->email, $user->password)) {
                header('Location: /');
            } else {
                header('Location: /login');
            }
        } else {
            require '../templates/login.php';
        }
    }
}