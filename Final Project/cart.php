<?php require_once __DIR__ . '/config.php'; ?>
<?php
if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $pid = (int)($_POST['product_id'] ?? 0);
    if ($action === 'update') {
        $qty = max(0, (int)($_POST['quantity'] ?? 0));
        if ($qty === 0) { unset($_SESSION['cart'][$pid]); } else { $_SESSION['cart'][$pid] = $qty; }
    } elseif ($action === 'remove') {
        unset($_SESSION['cart'][$pid]);
    } elseif ($action === 'clear') {
        $_SESSION['cart'] = [];
    }
    redirect('cart.php');
}

$ids = array_keys($_SESSION['cart']);
$products = [];
$subtotal = 0.0;
if ($ids) {
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $types = str_repeat('i', count($ids));
    $conn = get_db_connection();
    $stmt = $conn->prepare("SELECT id, name, price, image, stock FROM products WHERE id IN ($placeholders)");
    $stmt->bind_param($types, ...$ids);
    $stmt->execute();
    $res = $stmt->get_result();
    while ($row = $res->fetch_assoc()) {
        $row['quantity'] = (int)($_SESSION['cart'][$row['id']] ?? 0);
        $row['line_total'] = $row['quantity'] * (float)$row['price'];
        $subtotal += $row['line_total'];
        $products[] = $row;
    }
    $stmt->close();
    $conn->close();
}
?>
<?php include __DIR__ . '/includes/header.php'; ?>
<h1>Your Cart</h1>
<?php if (!$products): ?>
    <p>Your cart is empty.</p>
<?php else: ?>
<form method="post">
    <input type="hidden" name="action" value="clear">
    <button class="btn secondary" data-confirm="Clear all items?" type="submit">Clear Cart</button>
</form>
<div style="overflow:auto">
<table>
    <thead>
        <tr><th>Product</th><th>Price</th><th>Qty</th><th>Total</th><th></th></tr>
    </thead>
    <tbody>
        <?php foreach ($products as $p): ?>
        <tr>
            <td class="flex"><img src="<?php echo h($p['image'] ?: asset('assets/placeholder.png')); ?>" alt="" style="width:48px;height:48px;object-fit:cover;border-radius:4px;"> <?php echo h($p['name']); ?></td>
            <td>$<?php echo number_format($p['price'],2); ?></td>
            <td>
                <form method="post" class="flex">
                    <input type="hidden" name="action" value="update">
                    <input type="hidden" name="product_id" value="<?php echo (int)$p['id']; ?>">
                    <input type="number" name="quantity" min="0" max="<?php echo (int)$p['stock']; ?>" value="<?php echo (int)$p['quantity']; ?>" style="width:80px">
                    <button class="btn" type="submit">Update</button>
                </form>
            </td>
            <td>$<?php echo number_format($p['line_total'],2); ?></td>
            <td>
                <form method="post">
                    <input type="hidden" name="action" value="remove">
                    <input type="hidden" name="product_id" value="<?php echo (int)$p['id']; ?>">
                    <button class="btn secondary" data-confirm="Remove item?" type="submit">Remove</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
</div>

<div class="card" style="padding:12px;margin-top:12px;max-width:360px">
    <div class="flex"><div>Subtotal</div><div class="right">$<?php echo number_format($subtotal,2); ?></div></div>
    <div class="flex"><div>Shipping</div><div class="right">$0.00</div></div>
    <div class="flex" style="font-weight:bold"><div>Total</div><div class="right">$<?php echo number_format($subtotal,2); ?></div></div>
    <a class="btn" href="<?php echo url('checkout.php'); ?>" style="margin-top:8px;display:block;text-align:center">Proceed to Checkout</a>
</div>
<?php endif; ?>
<?php include __DIR__ . '/includes/footer.php'; ?>

