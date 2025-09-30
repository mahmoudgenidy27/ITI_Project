<?php require_once __DIR__ . '/config.php'; ?>
<?php
$id = (int)($_GET['id'] ?? 0);
$conn = get_db_connection();
$stmt = $conn->prepare('SELECT * FROM products WHERE id = ? LIMIT 1');
$stmt->bind_param('i', $id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$product) { include __DIR__ . '/includes/header.php'; echo '<h1>Product not found</h1>'; include __DIR__ . '/includes/footer.php'; exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $qty = max(1, (int)($_POST['quantity'] ?? 1));
    if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
    if (!isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id] = $qty;
    } else {
        $_SESSION['cart'][$id] += $qty;
    }
    redirect('cart.php');
}
?>
<?php include __DIR__ . '/includes/header.php'; ?>
<div class="card" style="padding:16px;">
    <div class="row">
        <div style="flex:1 1 300px"><img style="width:100%;max-width:400px" src="<?php echo h($product['image'] ?: asset('assets/placeholder.png')); ?>" alt="<?php echo h($product['name']); ?>"></div>
        <div style="flex:2 1 300px">
            <h1><?php echo h($product['name']); ?></h1>
            <div style="font-size:22px;margin:8px 0;">$<?php echo number_format($product['price'], 2); ?></div>
            <div style="margin:8px 0;">Stock: <?php echo (int)$product['stock']; ?></div>
            <p><?php echo nl2br(h($product['description'])); ?></p>
            <form method="post" class="flex">
                <input type="number" name="quantity" min="1" value="1" style="max-width:100px">
                <button class="btn" type="submit">Add to Cart</button>
            </form>
        </div>
    </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; $conn->close(); ?>

