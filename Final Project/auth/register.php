<?php
require_once __DIR__ . '/../config.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm'] ?? '';

    if ($name === '' || $email === '' || $password === '') {
        $errors[] = 'All fields are required.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Invalid email address.';
    }
    if ($password !== $confirm) {
        $errors[] = 'Passwords do not match.';
    }

    if (!$errors) {
        $conn = get_db_connection();
        $stmt = $conn->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $errors[] = 'Email already registered.';
        } else {
            $hash = password_hash($password, PASSWORD_BCRYPT);
            $stmt = $conn->prepare('INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, "customer")');
            $stmt->bind_param('sss', $name, $email, $hash);
            if ($stmt->execute()) {
                $_SESSION['user'] = [
                    'id' => $stmt->insert_id,
                    'name' => $name,
                    'email' => $email,
                    'role' => 'customer',
                ];
                redirect('/index.php');
            } else {
                $errors[] = 'Registration failed. Try again.';
            }
        }
        $stmt->close();
        $conn->close();
    }
}
?>
<?php include __DIR__ . '/../includes/header.php'; ?>
<h1>Create Account</h1>
<?php if ($errors): ?>
    <div class="card" style="padding:12px;margin-bottom:12px;background:#fee2e2;border:1px solid #fecaca">
        <?php foreach ($errors as $e): ?><div><?php echo h($e); ?></div><?php endforeach; ?>
    </div>
<?php endif; ?>
<form method="post" class="card" style="padding:16px;">
    <div class="row">
        <div style="flex:1 1 280px">
            <label>Name</label>
            <input name="name" value="<?php echo h($_POST['name'] ?? ''); ?>" required>
        </div>
        <div style="flex:1 1 280px">
            <label>Email</label>
            <input type="email" name="email" value="<?php echo h($_POST['email'] ?? ''); ?>" required>
        </div>
    </div>
    <div class="row">
        <div style="flex:1 1 280px">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>
        <div style="flex:1 1 280px">
            <label>Confirm Password</label>
            <input type="password" name="confirm" required>
        </div>
    </div>
    <div style="margin-top:12px">
        <button class="btn" type="submit">Register</button>
        <a class="btn secondary" href="/auth/login.php">Already have an account?</a>
    </div>
</form>
<?php include __DIR__ . '/../includes/footer.php'; ?>

