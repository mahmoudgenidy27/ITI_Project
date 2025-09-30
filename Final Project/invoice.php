<?php require_once __DIR__ . '/config.php'; ?>
<?php require_login(); ?>
<?php
$id = (int)($_GET['id'] ?? 0);
$conn = get_db_connection();

// Ensure ownership unless admin
if (!is_admin()) {
    $stmt = $conn->prepare('SELECT user_id FROM orders WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $owner = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    if (!$owner || (int)$owner['user_id'] !== (int)$_SESSION['user']['id']) { $conn->close(); redirect('invoices.php'); }
}

$stmt = $conn->prepare('SELECT o.id, o.total, o.status, o.created_at, u.name, u.email FROM orders o JOIN users u ON o.user_id=u.id WHERE o.id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();
$stmt->close();

$items = [];
$stmt = $conn->prepare('SELECT oi.product_id, oi.quantity, oi.price, p.name FROM order_items oi JOIN products p ON oi.product_id=p.id WHERE oi.order_id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result();
while ($row = $res->fetch_assoc()) { $items[] = $row; }
$stmt->close();
?>
<?php include __DIR__ . '/includes/header.php'; ?>
<h1>Invoice #<?php echo (int)$order['id']; ?></h1>
<div class="card" style="padding:12px;margin-bottom:12px">
    <div><strong>Customer:</strong> <?php echo h($order['name']); ?> (<?php echo h($order['email']); ?>)</div>
    <div><strong>Date:</strong> <?php echo h($order['created_at']); ?></div>
    <div><strong>Status:</strong> <?php echo h($order['status']); ?></div>
</div>
<table>
    <thead><tr><th>Product</th><th>Qty</th><th>Price</th><th>Total</th></tr></thead>
    <tbody>
        <?php $sum=0.0; foreach ($items as $it): $lt=$it['quantity']*$it['price']; $sum+=$lt; ?>
        <tr>
            <td><?php echo h($it['name']); ?></td>
            <td><?php echo (int)$it['quantity']; ?></td>
            <td>$<?php echo number_format($it['price'],2); ?></td>
            <td>$<?php echo number_format($lt,2); ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<div class="flex" style="margin-top:12px;font-weight:bold">
    <div class="right">Grand Total: $<?php echo number_format($sum,2); ?></div>
</div>
<?php include __DIR__ . '/includes/footer.php'; $conn->close(); ?>

