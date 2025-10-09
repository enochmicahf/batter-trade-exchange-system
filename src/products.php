<?php

require_once 'database.php';

function create_product($user_id, $category_id, $name, $description, $value, $image_url) {
    $pdo = get_db_connection();
    $stmt = $pdo->prepare(
        "INSERT INTO products (user_id, category_id, name, description, value, image_url)
         VALUES (?, ?, ?, ?, ?, ?)"
    );
    return $stmt->execute([$user_id, $category_id, $name, $description, $value, $image_url]);
}

function get_products() {
    $pdo = get_db_connection();
    $stmt = $pdo->query("SELECT p.*, c.name as category_name, u.email as user_email
                        FROM products p
                        JOIN categories c ON p.category_id = c.id
                        JOIN users u ON p.user_id = u.id
                        ORDER BY p.created_at DESC");
    return $stmt->fetchAll();
}

function get_product($id) {
    $pdo = get_db_connection();
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function get_categories() {
    $pdo = get_db_connection();
    $stmt = $pdo->query("SELECT * FROM categories ORDER BY name");
    return $stmt->fetchAll();
}