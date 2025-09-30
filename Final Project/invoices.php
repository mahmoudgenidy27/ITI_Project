<?php require_once __DIR__ . '/config.php'; ?>
<?php require_login(); ?>
<?php include __DIR__ . '/includes/header.php'; ?>
<h1>My Invoices</h1>
<?php
$conn = get_db_connection();
$uid = (int)$_SESSION['user']['id'];
$stmt = $conn->prepare('SELECT id, total, status, created_at FROM orders WHERE user_id = ? ORDER BY created_at DESC');
$stmt->bind_param('i', $uid);
$stmt->execute();
$res = $stmt->get_result();
?>
<table>
    <thead><tr><th>#</th><th>Date</th><th>Status</th><th>Total</th><th></th></tr></thead>
    <tbody>
    <?php while ($o = $res->fetch_assoc()): ?>
        <tr>
            <td>#<?php echo (int)$o['id']; ?></td>
            <td><?php echo h($o['created_at']); ?></td>
            <td><?php echo h($o['status']); ?></td>
            <td>$<?php echo number_format($o['total'],2); ?></td>
            <td><a class="btn" href="<?php echo url('invoice.php?id=' . (int)$o['id']); ?>">View</a></td>
        </tr>
    <?php endwhile; $stmt->close(); $conn->close(); ?>
    </tbody>
</table>
<?php include __DIR__ . '/includes/footer.php'; ?>

