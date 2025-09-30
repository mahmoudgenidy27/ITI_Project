<?php require_once __DIR__ . '/config.php'; ?>
<?php include __DIR__ . '/includes/header.php'; ?>
<h1>Welcome to our Shop</h1>
<form class="card" method="get" action="<?php echo url('products.php'); ?>" style="padding:12px;margin:12px 0;">
    <div class="row">
        <div style="flex:2 1 280px">
            <input name="q" placeholder="Search products by name or description">
        </div>
        <div style="flex:1 1 160px">
            <select name="sort">
                <option value="">Sort by</option>
                <option value="price_asc">Price: Low to High</option>
                <option value="price_desc">Price: High to Low</option>
                <option value="newest">Newest</option>
            </select>
        </div>
        <div>
            <button class="btn" type="submit">Search</button>
        </div>
    </div>
    <div class="row" style="margin-top:8px">
        <div style="flex:1 1 160px"><input type="number" name="min" step="0.01" placeholder="Min price"></div>
        <div style="flex:1 1 160px"><input type="number" name="max" step="0.01" placeholder="Max price"></div>
    </div>
    <input type="hidden" name="page" value="1">
</form>

<h2>Latest Products</h2>
<div class="grid">
<?php 
    $conn = get_db_connection();
    $result = $conn->query('SELECT id, name, price, image FROM products ORDER BY created_at DESC LIMIT 8');
    while ($p = $result->fetch_assoc()):
?>
    <div class="card">
        <img src="<?php echo h($p['image'] ?: '/assets/placeholder.png'); ?>" alt="<?php echo h($p['name']); ?>">
        <div class="content">
            <div style="font-weight:bold;"><?php echo h($p['name']); ?></div>
            <div style="color:#111;">$<?php echo number_format($p['price'],2); ?></div>
            <a class="btn" href="<?php echo url('product.php?id=' . (int)$p['id']); ?>">View</a>
        </div>
    </div>
<?php endwhile; $conn->close(); ?>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>

