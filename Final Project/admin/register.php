<?php require_once __DIR__ . '/../config.php'; ?>
<?php
$conn = get_db_connection();
$hasAdmin = false;
$res = $conn->query("SELECT 1 FROM users WHERE role='admin' LIMIT 1");
if ($res && $res->fetch_row()) { $hasAdmin = true; }
if ($res) { $res->close(); }

$errors = [];
if ($hasAdmin) {
    $errors[] = 'Admin registration is disabled because an admin already exists.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$hasAdmin) {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm'] ?? '';
    if ($name === '' || $email === '' || $password === '') { $errors[] = 'All fields are required.'; }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) { $errors[] = 'Invalid email address.'; }
    if ($password !== $confirm) { $errors[] = 'Passwords do not match.'; }
    if (!$errors) {
        $stmt = $conn->prepare('SELECT id FROM users WHERE LOWER(email)=LOWER(?) LIMIT 1');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $errors[] = 'Email already registered.';
        }
        $stmt->close();
    }
    if (!$errors) {
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $conn->prepare('INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, "admin")');
        $stmt->bind_param('sss', $name, $email, $hash);
        if ($stmt->execute()) {
            $_SESSION['user'] = ['id'=>$stmt->insert_id,'name'=>$name,'email'=>$email,'role'=>'admin'];
            $stmt->close();
            $conn->close();
            redirect('admin/index.php');
        } else {
            $errors[] = 'Registration failed. Try again.';
            $stmt->close();
        }
    }
}
?>
<?php include __DIR__ . '/../includes/header.php'; ?>
<h1>Admin Registration</h1>
<?php if ($errors): ?>
    <div class="card" style="padding:12px;margin-bottom:12px;background:#fee2e2;border:1px solid #fecaca">
        <?php foreach ($errors as $e): ?><div><?php echo h($e); ?></div><?php endforeach; ?>
    </div>
<?php endif; ?>
<?php if (!$hasAdmin): ?>
<form method="post" class="card" style="padding:16px;max-width:560px">
    <div class="row">
        <div style="flex:1 1 260px">
            <label>Name</label>
            <input name="name" value="<?php echo h($_POST['name'] ?? ''); ?>" required>
        </div>
        <div style="flex:1 1 260px">
            <label>Email</label>
            <input type="email" name="email" value="<?php echo h($_POST['email'] ?? ''); ?>" required>
        </div>
    </div>
    <div class="row">
        <div style="flex:1 1 260px">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>
        <div style="flex:1 1 260px">
            <label>Confirm Password</label>
            <input type="password" name="confirm" required>
        </div>
    </div>
    <div style="margin-top:12px">
        <button class="btn" type="submit">Create Admin</button>
        <a class="btn secondary" href="<?php echo url('admin/login.php'); ?>">Back to Admin Login</a>
    </div>
</form>
<?php else: ?>
    <a class="btn" href="<?php echo url('admin/login.php'); ?>">Go to Admin Login</a>
<?php endif; ?>
<?php include __DIR__ . '/../includes/footer.php'; ?>


