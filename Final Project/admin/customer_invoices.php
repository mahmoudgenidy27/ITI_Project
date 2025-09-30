<?php require_once __DIR__ . '/../config.php'; ?>
<?php require_admin(); ?>
<?php
$uid = (int)($_GET['id'] ?? 0);
$conn = get_db_connection();
$u = $conn->query('SELECT name, email FROM users WHERE id='.(int)$uid)->fetch_assoc();
$stmt = $conn->prepare('SELECT id, total, status, created_at FROM orders WHERE user_id = ? ORDER BY created_at DESC');
$stmt->bind_param('i', $uid);
$stmt->execute();
$res = $stmt->get_result();
?>
<?php include __DIR__ . '/../includes/header.php'; ?>
<h1>Invoices for <?php echo h($u['name'] ?? 'User #'.$uid); ?></h1>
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
<?php include __DIR__ . '/../includes/footer.php'; ?>

