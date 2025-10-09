<?php

require_once '../src/auth.php';
require_once '../src/products.php';

session_start();

if (!is_logged_in()) {
    header('Location: /login');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $category_id = $_POST['category_id'];
    $name = $_POST['name'];
    $description = $_POST['description'];
    $value = $_POST['value'];

    // Handle file upload
    $image_url = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $target_file = $target_dir . basename($_FILES["image"]["name"]);
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            $image_url = '/' . $target_file;
        }
    }

    if (create_product($user_id, $category_id, $name, $description, $value, $image_url)) {
        header('Location: /products');
    } else {
        // Ideally, show an error message
        header('Location: /products/new');
    }
} else {
    header('Location: /products/new');
}