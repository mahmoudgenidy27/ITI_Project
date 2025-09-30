<?php require_once __DIR__ . '/config.php'; ?>
<?php require_login(); ?>
<?php
if (!isset($_SESSION['cart']) || !$_SESSION['cart']) {
    redirect('cart.php');
}

$ids = array_keys($_SESSION['cart']);
$products = [];
$total = 0.0;
if ($ids) {
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $types = str_repeat('i', count($ids));
    $conn = get_db_connection();
    $stmt = $conn->prepare("SELECT id, name, price, stock FROM products WHERE id IN ($placeholders)");
    $stmt->bind_param($types, ...$ids);
    $stmt->execute();
    $res = $stmt->get_result();
    while ($row = $res->fetch_assoc()) {
        $row['quantity'] = (int)($_SESSION['cart'][$row['id']] ?? 0);
        if ($row['quantity'] > $row['stock']) { $row['quantity'] = $row['stock']; $_SESSION['cart'][$row['id']] = $row['stock']; }
        $row['line_total'] = $row['quantity'] * (float)$row['price'];
        $total += $row['line_total'];
        $products[] = $row;
    }
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$products) { $errors[] = 'Cart is empty.'; }
    if (!$errors) {
        $conn->begin_transaction();
        try {
            // create order
            $stmt = $conn->prepare('INSERT INTO orders (user_id, total, status) VALUES (?, ?, "pending")');
            $uid = (int)$_SESSION['user']['id'];
            $stmt->bind_param('id', $uid, $total);
            $stmt->execute();
            $orderId = $stmt->insert_id;
            $stmt->close();

            // insert items and reduce stock
            $stmtItem = $conn->prepare('INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)');
            $stmtStock = $conn->prepare('UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?');
            foreach ($products as $p) {
                $pid = (int)$p['id'];
                $qty = (int)$p['quantity'];
                $price = (float)$p['price'];
                if ($qty <= 0) continue;
                $stmtItem->bind_param('iiid', $orderId, $pid, $qty, $price);
                $stmtItem->execute();
                $stmtStock->bind_param('iii', $qty, $pid, $qty);
                $stmtStock->execute();
                if ($stmtStock->affected_rows === 0) { throw new Exception('Insufficient stock for product ID '.$pid); }
            }
            $stmtItem->close();
            $stmtStock->close();

            $conn->commit();
            $_SESSION['cart'] = [];
            redirect('invoice.php?id=' . $orderId);
        } catch (Throwable $e) {
            $conn->rollback();
            $errors[] = 'Checkout failed: ' . $e->getMessage();
        }
    }
}
?>
<?php include __DIR__ . '/includes/header.php'; ?>
<h1>Checkout</h1>
<?php if ($errors): ?>
    <div class="card" style="padding:12px;margin-bottom:12px;background:#fee2e2;border:1px solid #fecaca">
        <?php foreach ($errors as $e): ?><div><?php echo h($e); ?></div><?php endforeach; ?>
    </div>
<?php endif; ?>
<div class="row">
    <div style="flex:2 1 320px">
        <div class="card" style="padding:12px">
            <h3>Order Items</h3>
            <table>
                <thead><tr><th>Product</th><th>Qty</th><th>Price</th><th>Total</th></tr></thead>
                <tbody>
                <?php foreach ($products as $p): ?>
                    <tr>
                        <td><?php echo h($p['name']); ?></td>
                        <td><?php echo (int)$p['quantity']; ?></td>
                        <td>$<?php echo number_format($p['price'],2); ?></td>
                        <td>$<?php echo number_format($p['line_total'],2); ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <div style="flex:1 1 260px">
        <div class="card" style="padding:12px">
            <div class="flex"><div>Subtotal</div><div class="right">$<?php echo number_format($total,2); ?></div></div>
            <div class="flex"><div>Shipping</div><div class="right">$0.00</div></div>
            <div class="flex" style="font-weight:bold"><div>Total</div><div class="right">$<?php echo number_format($total,2); ?></div></div>
            <form method="post" style="margin-top:12px">
                <button class="btn" type="submit">Place Order</button>
            </form>
        </div>
    </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; if(isset($conn)){$conn->close();} ?>

