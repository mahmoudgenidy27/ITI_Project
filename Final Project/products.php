<?php require_once __DIR__ . '/config.php'; ?>
<?php include __DIR__ . '/includes/header.php'; ?>
<h1>Products</h1>
<?php
$q = trim($_GET['q'] ?? '');
$min = (isset($_GET['min']) && $_GET['min'] !== '') ? (float)$_GET['min'] : null;
$max = (isset($_GET['max']) && $_GET['max'] !== '') ? (float)$_GET['max'] : null;
$sort = $_GET['sort'] ?? '';

$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 12;
$offset = ($page - 1) * $perPage;

$conn = get_db_connection();
$where = [];
$params = [];
$types = '';
if ($q !== '') { $where[] = '(name LIKE ? OR description LIKE ?)'; $params[] = "%$q%"; $params[] = "%$q%"; $types .= 'ss'; }
if ($min !== null) { $where[] = 'price >= ?'; $params[] = $min; $types .= 'd'; }
if ($max !== null) { $where[] = 'price <= ?'; $params[] = $max; $types .= 'd'; }
$whereSql = $where ? ('WHERE ' . implode(' AND ', $where)) : '';

$orderBy = 'ORDER BY created_at DESC';
if ($sort === 'price_asc') $orderBy = 'ORDER BY price ASC';
if ($sort === 'price_desc') $orderBy = 'ORDER BY price DESC';

// total count
$sqlCount = "SELECT COUNT(*) as c FROM products $whereSql";
$stmt = $conn->prepare($sqlCount);
if ($types) { $stmt->bind_param($types, ...$params); }
$stmt->execute();
$countRes = $stmt->get_result()->fetch_assoc();
$total = (int)$countRes['c'];
$pages = max(1, (int)ceil($total / $perPage));
$stmt->close();

// fetch page
$sql = "SELECT id, name, price, image FROM products $whereSql $orderBy LIMIT $perPage OFFSET $offset";
$stmt = $conn->prepare($sql);
if ($types) { $stmt->bind_param($types, ...$params); }
$stmt->execute();
$result = $stmt->get_result();
?>

<form class="card" method="get" style="padding:12px;margin:12px 0;">
    <div class="row">
        <div style="flex:2 1 280px">
            <input name="q" placeholder="Search..." value="<?php echo h($q); ?>">
        </div>
        <div style="flex:1 1 160px">
            <select name="sort">
                <option value="" <?php echo $sort===''?'selected':''; ?>>Sort by</option>
                <option value="price_asc" <?php echo $sort==='price_asc'?'selected':''; ?>>Price: Low to High</option>
                <option value="price_desc" <?php echo $sort==='price_desc'?'selected':''; ?>>Price: High to Low</option>
                <option value="newest" <?php echo $sort==='newest'?'selected':''; ?>>Newest</option>
            </select>
        </div>
        <div>
            <button class="btn" type="submit">Filter</button>
        </div>
    </div>
    <div class="row" style="margin-top:8px">
        <div style="flex:1 1 160px"><input type="number" name="min" step="0.01" placeholder="Min price" value="<?php echo h($_GET['min'] ?? ''); ?>"></div>
        <div style="flex:1 1 160px"><input type="number" name="max" step="0.01" placeholder="Max price" value="<?php echo h($_GET['max'] ?? ''); ?>"></div>
    </div>
    <input type="hidden" name="page" value="1">
    <div style="margin-top:8px;color:#555">Found <?php echo $total; ?> products</div>
</form>

<div class="grid">
<?php while ($p = $result->fetch_assoc()): ?>
    <div class="card">
        <img src="<?php echo h($p['image'] ?: asset('assets/placeholder.png')); ?>" alt="<?php echo h($p['name']); ?>">
        <div class="content">
            <div style="font-weight:bold;"><?php echo h($p['name']); ?></div>
            <div>$<?php echo number_format($p['price'],2); ?></div>
            <a class="btn" href="<?php echo url('product.php?id=' . (int)$p['id']); ?>">View</a>
        </div>
    </div>
<?php endwhile; $stmt->close(); $conn->close(); ?>
</div>

<div class="flex" style="margin:16px 0;">
    <?php if ($page > 1): ?>
        <a class="btn" href="?<?php echo http_build_query(array_merge($_GET, ['page'=>$page-1])); ?>">Prev</a>
    <?php endif; ?>
    <div class="right">Page <?php echo $page; ?> of <?php echo $pages; ?></div>
    <?php if ($page < $pages): ?>
        <a class="btn" href="?<?php echo http_build_query(array_merge($_GET, ['page'=>$page+1])); ?>">Next</a>
    <?php endif; ?>
    </div>

<?php include __DIR__ . '/includes/footer.php'; ?>

