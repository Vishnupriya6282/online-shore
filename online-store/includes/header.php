<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LuxeStore - Online Shopping</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <!-- Optional: Add FontAwesome for icons if needed later -->
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <a href="index.php" class="navbar-brand">LuxeStore</a>
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <?php if ($_SESSION['role'] === 'admin'): ?>
                        <li><a href="admin/index.php">Admin Panel</a></li>
                    <?php
    endif; ?>
                    <li><a href="cart.php">Cart</a></li>
                    <li><a href="profile.php">My Account</a></li>
                    <li><a href="logout.php" style="color: var(--accent-color);">Logout (<?php echo $_SESSION['username']; ?>)</a></li>
                <?php
else: ?>
                    <li><a href="login.php">Login</a></li>
                    <li><a href="register.php">Register</a></li>
                <?php
endif; ?>
            </ul>
        </div>
    </nav>
    <div class="main-content" style="padding: 20px 0;">
