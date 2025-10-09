<?php
require_once '../src/auth.php';
require_once '../src/products.php';

session_start();

if (!is_logged_in()) {
    header('Location: /login');
    exit;
}

$categories = get_categories();

include 'header.php';
?>

<h1>Add New Product</h1>
<form action="/products/new" method="post" enctype="multipart/form-data">
    <label for="name">Product Name:</label>
    <input type="text" id="name" name="name" required>

    <label for="description">Description:</label>
    <textarea id="description" name="description" required></textarea>

    <label for="value">Value (in credits):</label>
    <input type="number" id="value" name="value" step="0.01" required>

    <label for="category">Category:</label>
    <select id="category" name="category_id" required>
        <?php foreach ($categories as $category): ?>
            <option value="<?= htmlspecialchars($category['id']) ?>">
                <?= htmlspecialchars($category['name']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label for="image">Image:</label>
    <input type="file" id="image" name="image">

    <button type="submit">Add Product</button>
</form>

<?php include 'footer.php'; ?>