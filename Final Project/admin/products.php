<?php require_once __DIR__ . '/../config.php'; ?>
<?php require_admin(); ?>
<?php
$conn = get_db_connection();

// Handle create/update/delete
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'create') {
        $stmt = $conn->prepare('INSERT INTO products (name, description, price, stock, image) VALUES (?, ?, ?, ?, ?)');
        $name = trim($_POST['name'] ?? '');
        $desc = trim($_POST['description'] ?? '');
        $price = (float)($_POST['price'] ?? 0);
        $stock = (int)($_POST['stock'] ?? 0);
        $image = trim($_POST['image'] ?? '');
        $stmt->bind_param('ssdis', $name, $desc, $price, $stock, $image);
        $stmt->execute();
        redirect('admin/products.php');
    }
    if ($action === 'update') {
        $stmt = $conn->prepare('UPDATE products SET name=?, description=?, price=?, stock=?, image=? WHERE id=?');
        $name = trim($_POST['name'] ?? '');
        $desc = trim($_POST['description'] ?? '');
        $price = (float)($_POST['price'] ?? 0);
        $stock = (int)($_POST['stock'] ?? 0);
        $image = trim($_POST['image'] ?? '');
        $id = (int)($_POST['id'] ?? 0);
        $stmt->bind_param('ssdisi', $name, $desc, $price, $stock, $image, $id);
        $stmt->execute();
        redirect('admin/products.php');
    }
    if ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        $stmt = $conn->prepare('DELETE FROM products WHERE id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        redirect('admin/products.php');
    }
}

$result = $conn->query('SELECT * FROM products ORDER BY created_at DESC');
?>
<?php include __DIR__ . '/../includes/header.php'; ?>
<h1>Products</h1>

<div class="card" style="padding:12px;margin-bottom:12px">
    <h3>Add Product</h3>
    <form method="post" class="row">
        <input type="hidden" name="action" value="create">
        <div style="flex:1 1 200px"><input name="name" placeholder="Name" required></div>
        <div style="flex:2 1 300px"><input name="description" placeholder="Description"></div>
        <div style="flex:0 1 120px"><input type="number" step="0.01" name="price" placeholder="Price" required></div>
        <div style="flex:0 1 100px"><input type="number" name="stock" placeholder="Stock" required></div>
        <div style="flex:1 1 240px"><input name="image" placeholder="Image URL"></div>
        <div><button class="btn" type="submit">Create</button></div>
    </form>
    <div style="font-size:12px;color:#666;margin-top:6px">Tip: place images in /assets and reference like /assets/phone.jpg</div>
    </div>

<div style="overflow:auto">
<table>
    <thead><tr><th>ID</th><th>Name</th><th>Price</th><th>Stock</th><th>Image</th><th>Actions</th></tr></thead>
    <tbody>
    <?php while ($p = $result->fetch_assoc()): ?>
        <tr>
            <td><?php echo (int)$p['id']; ?></td>
            <td><?php echo h($p['name']); ?></td>
            <td>$<?php echo number_format($p['price'],2); ?></td>
            <td><?php echo (int)$p['stock']; ?></td>
            <td><?php echo h($p['image']); ?></td>
            <td>
                <details>
                    <summary>Edit</summary>
                    <form method="post" class="row" style="margin-top:8px">
                        <input type="hidden" name="action" value="update">
                        <input type="hidden" name="id" value="<?php echo (int)$p['id']; ?>">
                        <div style="flex:1 1 200px"><input name="name" value="<?php echo h($p['name']); ?>" required></div>
                        <div style="flex:2 1 300px"><input name="description" value="<?php echo h($p['description']); ?>"></div>
                        <div style="flex:0 1 120px"><input type="number" step="0.01" name="price" value="<?php echo h($p['price']); ?>" required></div>
                        <div style="flex:0 1 100px"><input type="number" name="stock" value="<?php echo (int)$p['stock']; ?>" required></div>
                        <div style="flex:1 1 240px"><input name="image" value="<?php echo h($p['image']); ?>"></div>
                        <div><button class="btn" type="submit">Save</button></div>
                    </form>
                </details>
                <form method="post" style="margin-top:6px">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="<?php echo (int)$p['id']; ?>">
                    <button class="btn secondary" data-confirm="Delete this product?" type="submit">Delete</button>
                </form>
            </td>
        </tr>
    <?php endwhile; $conn->close(); ?>
    </tbody>
</table>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>

