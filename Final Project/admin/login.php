<?php require_once __DIR__ . '/../config.php'; ?>
<?php
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $conn = get_db_connection();
    $stmt = $conn->prepare("SELECT id, name, email, password, role FROM users WHERE LOWER(email) = LOWER(?) AND role = 'admin' LIMIT 1");
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user'] = ['id'=>$user['id'],'name'=>$user['name'],'email'=>$user['email'],'role'=>$user['role']];
        redirect('admin/index.php');
    } else {
        $errors[] = 'Invalid admin credentials.';
    }
    $stmt->close();
    $conn->close();
}
?>
<?php include __DIR__ . '/../includes/header.php'; ?>
<h1>Admin Login</h1>
<?php if ($errors): ?>
    <div class="card" style="padding:12px;margin-bottom:12px;background:#fee2e2;border:1px solid #fecaca">
        <?php foreach ($errors as $e): ?><div><?php echo h($e); ?></div><?php endforeach; ?>
    </div>
<?php endif; ?>
<form method="post" class="card" style="padding:16px;max-width:480px">
    <div>
        <label>Email</label>
        <input type="email" name="email" required>
    </div>
    <div>
        <label>Password</label>
        <input type="password" name="password" required>
    </div>
    <div style="margin-top:12px">
        <button class="btn" type="submit">Login</button>
        <?php
            $connTmp = get_db_connection();
            $rsTmp = $connTmp->query("SELECT 1 FROM users WHERE role='admin' LIMIT 1");
            $hasAdminTmp = $rsTmp && $rsTmp->fetch_row();
            if ($rsTmp) { $rsTmp->close(); }
            $connTmp->close();
            if (!$hasAdminTmp):
        ?>
            <a class="btn secondary" href="<?php echo url('admin/register.php'); ?>">Register first admin</a>
        <?php endif; ?>
    </div>
</form>
<?php include __DIR__ . '/../includes/footer.php'; ?>

