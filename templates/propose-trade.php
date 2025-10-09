<?php
session_start();
require_once '../src/auth.php';
require_once '../src/products.php';

if (!is_logged_in()) {
    header('Location: /login');
    exit;
}

$user_id = $_SESSION['user_id'];
$responder_product_id = $_GET['product_id'];

// Get the product the user wants to trade for
$responder_product = get_product($responder_product_id);
if (!$responder_product || $responder_product['user_id'] == $user_id) {
    // Can't trade for your own product or a non-existent product
    header('Location: /products');
    exit;
}
$responder_id = $responder_product['user_id'];


// Get the current user's products to offer
$pdo = get_db_connection();
$stmt = $pdo->prepare("SELECT * FROM products WHERE user_id = ?");
$stmt->execute([$user_id]);
$user_products = $stmt->fetchAll();

include 'header.php';
?>

<h1>Propose a Trade</h1>

<h2>You are proposing a trade for:</h2>
<h3><?= htmlspecialchars($responder_product['name']) ?></h3>
<p>Value: <?= htmlspecialchars($responder_product['value']) ?> credits</p>

<h2>Select your items to offer:</h2>
<form action="/trades/propose" method="post">
    <input type="hidden" name="responder_id" value="<?= $responder_id ?>">
    <input type="hidden" name="responder_product_id" value="<?= $responder_product_id ?>">

    <?php if (empty($user_products)): ?>
        <p>You have no products to offer.</p>
    <?php else: ?>
        <ul>
            <?php foreach ($user_products as $product): ?>
                <li>
                    <input type="checkbox" name="proposer_product_ids[]" value="<?= $product['id'] ?>" id="product_<?= $product['id'] ?>">
                    <label for="product_<?= $product['id'] ?>">
                        <?= htmlspecialchars($product['name']) ?> (Value: <?= htmlspecialchars($product['value']) ?>)
                    </label>
                </li>
            <?php endforeach; ?>
        </ul>
        <button type="submit">Propose Trade</button>
    <?php endif; ?>
</form>

<?php include 'footer.php'; ?>