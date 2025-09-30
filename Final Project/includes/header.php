<?php require_once __DIR__ . '/../config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-commerce</title>
    <link rel="stylesheet" href="<?php echo asset('assets/style.css'); ?>">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <div class="bar">
                <a class="brand" href="<?php echo url('index.php'); ?>">Shop</a>
                <button class="toggle" type="button" aria-label="Toggle navigation" aria-expanded="false">☰</button>
            </div>
            <ul class="nav-links" id="site-nav">
                <li><a href="<?php echo url('products.php'); ?>">Products</a></li>
                <li><a href="<?php echo url('cart.php'); ?>">Cart</a></li>
                <li><a href="<?php echo url('checkout.php'); ?>">Checkout</a></li>
                <?php if (is_logged_in()): ?>
                    <li><a href="<?php echo url('invoices.php'); ?>">Invoices</a></li>
                    <li><a href="<?php echo url('auth/logout.php'); ?>">Logout (<?php echo h($_SESSION['user']['name']); ?>)</a></li>
                <?php else: ?>
                    <li><a href="<?php echo url('auth/login.php'); ?>">Login</a></li>
                    <li><a href="<?php echo url('auth/register.php'); ?>">Register</a></li>
                <?php endif; ?>
                <li><a href="<?php echo url('admin/'); ?>">Admin</a></li>
            </ul>
        </div>
    </nav>
    <main class="container">

