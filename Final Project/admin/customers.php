<?php require_once __DIR__ . '/../config.php'; ?>
<?php require_admin(); ?>
<?php
$conn = get_db_connection();
$customers = $conn->query("SELECT id, name, email, created_at FROM users WHERE role='customer' ORDER BY created_at DESC");
?>
<?php include __DIR__ . '/../includes/header.php'; ?>
<h1>Customers</h1>
<div style="overflow:auto">
<table>
    <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Joined</th><th>Invoices</th></tr></thead>
    <tbody>
    <?php while ($c = $customers->fetch_assoc()): ?>
        <tr>
            <td><?php echo (int)$c['id']; ?></td>
            <td><?php echo h($c['name']); ?></td>
            <td><?php echo h($c['email']); ?></td>
            <td><?php echo h($c['created_at']); ?></td>
            <td><a class="btn" href="<?php echo url('admin/customer_invoices.php?id=' . (int)$c['id']); ?>">View</a></td>
        </tr>
    <?php endwhile; $conn->close(); ?>
    </tbody>
</table>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>

