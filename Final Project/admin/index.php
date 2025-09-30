<?php require_once __DIR__ . '/../config.php'; ?>
<?php if (!is_admin()) { redirect('admin/login.php'); } ?>
<?php
$conn = get_db_connection();
$totalProducts = $conn->query('SELECT COUNT(*) c FROM products')->fetch_assoc()['c'] ?? 0;
$totalOrders = $conn->query('SELECT COUNT(*) c FROM orders')->fetch_assoc()['c'] ?? 0;
$revenue = $conn->query("SELECT IFNULL(SUM(total),0) s FROM orders WHERE status IN ('paid','shipped')")->fetch_assoc()['s'] ?? 0;
$conn->close();
?>
<?php include __DIR__ . '/../includes/header.php'; ?>
<h1>Admin Dashboard</h1>
<div class="grid">
    <div class="card" style="padding:16px"><div>Total Products</div><div style="font-size:28px;font-weight:bold"><?php echo (int)$totalProducts; ?></div></div>
    <div class="card" style="padding:16px"><div>Total Orders</div><div style="font-size:28px;font-weight:bold"><?php echo (int)$totalOrders; ?></div></div>
    <div class="card" style="padding:16px"><div>Revenue</div><div style="font-size:28px;font-weight:bold">$<?php echo number_format($revenue,2); ?></div></div>
</div>
<div style="margin-top:16px" class="flex">
    <a class="btn" href="<?php echo url('admin/products.php'); ?>">Manage Products</a>
    <a class="btn" href="<?php echo url('admin/orders.php'); ?>">Manage Orders</a>
    <a class="btn" href="<?php echo url('admin/customers.php'); ?>">Customers</a>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>

