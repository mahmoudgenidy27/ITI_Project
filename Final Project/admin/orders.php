<?php require_once __DIR__ . '/../config.php'; ?>
<?php require_admin(); ?>
<?php
$conn = get_db_connection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $status = $_POST['status'] ?? 'pending';
    $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $stmt->bind_param('si', $status, $id);
    $stmt->execute();
    redirect('admin/orders.php');
}

$orders = $conn->query('SELECT o.id, o.total, o.status, o.created_at, u.name FROM orders o JOIN users u ON o.user_id=u.id ORDER BY o.created_at DESC');
?>
<?php include __DIR__ . '/../includes/header.php'; ?>
<h1>Orders</h1>
<div style="overflow:auto">
<table>
    <thead><tr><th>#</th><th>Customer</th><th>Date</th><th>Status</th><th>Total</th><th>Actions</th></tr></thead>
    <tbody>
    <?php while ($o = $orders->fetch_assoc()): ?>
        <tr>
            <td>#<?php echo (int)$o['id']; ?></td>
            <td><?php echo h($o['name']); ?></td>
            <td><?php echo h($o['created_at']); ?></td>
            <td><?php echo h($o['status']); ?></td>
            <td>$<?php echo number_format($o['total'],2); ?></td>
            <td class="flex">
                <a class="btn" href="<?php echo url('invoice.php?id=' . (int)$o['id']); ?>">View</a>
                <form method="post" class="flex">
                    <input type="hidden" name="id" value="<?php echo (int)$o['id']; ?>">
                    <select name="status">
                        <?php foreach (['pending','paid','shipped','cancelled'] as $s): ?>
                        <option value="<?php echo $s; ?>" <?php echo $o['status']===$s?'selected':''; ?>><?php echo ucfirst($s); ?></option>
                        <?php endforeach; ?>
                    </select>
                    <button class="btn" type="submit">Update</button>
                </form>
            </td>
        </tr>
    <?php endwhile; $conn->close(); ?>
    </tbody>
</table>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>

