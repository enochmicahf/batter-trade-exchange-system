<?php
session_start();
require_once '../src/auth.php';
require_once '../src/products.php';

if (!is_logged_in()) {
    header('Location: /login');
    exit;
}

$products = get_products();
include 'header.php';
?>

<h1>Products</h1>
<a href="/products/new">Add New Product</a>

<?php if (empty($products)): ?>
    <p>No products listed yet.</p>
<?php else: ?>
    <ul>
        <?php foreach ($products as $product): ?>
            <li>
                <h2><?= htmlspecialchars($product['name']) ?></h2>
                <p><?= htmlspecialchars($product['description']) ?></p>
                <p>Value: <?= htmlspecialchars($product['value']) ?> credits</p>
                <p>Category: <?= htmlspecialchars($product['category_name']) ?></p>
                <p>Listed by: <?= htmlspecialchars($product['user_email']) ?></p>
                <?php if ($product['image_url']): ?>
                    <img src="<?= htmlspecialchars($product['image_url']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" width="200">
                <?php endif; ?>

                <?php if ($product['user_id'] != $_SESSION['user_id']): ?>
                    <a href="/trades/propose?product_id=<?= $product['id'] ?>">Propose Trade</a>
                <?php endif; ?>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<?php include 'footer.php'; ?>