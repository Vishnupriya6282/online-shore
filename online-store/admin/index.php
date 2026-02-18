<?php
include 'includes/header.php';
include '../config/db.php';

// Fetch stats
$products_count = $conn->query("SELECT COUNT(*) as count FROM products")->fetch_assoc()['count'];
$orders_count = $conn->query("SELECT COUNT(*) as count FROM orders")->fetch_assoc()['count'];
$users_count = $conn->query("SELECT COUNT(*) as count FROM users WHERE role='customer'")->fetch_assoc()['count'];
$revenue = $conn->query("SELECT SUM(total_amount) as total FROM orders WHERE status='delivered'")->fetch_assoc()['total'];
?>

<div class="container">
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <h1>Admin Dashboard</h1>
        <a href="export_reports.php" class="btn btn-primary" style="background-color: #28a745;">Download Sales Report (CSV)</a>
    </div>
    <p>Welcome back, <?php echo $_SESSION['username']; ?>!</p>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-top: 30px;">
        <div class="card" style="border-left: 5px solid var(--accent-color);">
            <h3>Total Products</h3>
            <p style="font-size: 2rem; font-weight: bold;"><?php echo $products_count; ?></p>
        </div>
        <div class="card" style="border-left: 5px solid var(--success);">
            <h3>Total Orders</h3>
            <p style="font-size: 2rem; font-weight: bold;"><?php echo $orders_count; ?></p>
        </div>
        <div class="card" style="border-left: 5px solid var(--primary-color);">
            <h3>Total Customers</h3>
            <p style="font-size: 2rem; font-weight: bold;"><?php echo $users_count; ?></p>
        </div>
        <div class="card" style="border-left: 5px solid #17a2b8;">
            <h3>Total Revenue</h3>
            <p style="font-size: 2rem; font-weight: bold;">₹<?php echo number_format($revenue ?? 0, 2); ?></p>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
