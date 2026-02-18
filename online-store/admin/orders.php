<?php
include '../config/db.php';
session_start();

// Helper Function for Admin Check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}


include 'includes/header.php';

$message = '';

// Update Order Status
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['order_id'])) {
    $order_id = intval($_POST['order_id']);
    $status = $conn->real_escape_string($_POST['status']);
    
    $sql = "UPDATE orders SET status='$status' WHERE id=$order_id";
    if ($conn->query($sql)) {
        $message = "Order #$order_id status updated to $status";
    }
}

// Fetch Orders
$sql = "SELECT o.*, u.full_name, u.email 
        FROM orders o 
        LEFT JOIN users u ON o.user_id = u.id 
        ORDER BY o.created_at DESC";
$orders = $conn->query($sql);
?>

<div class="container">
    <h1>Manage Orders</h1>
    
    <?php if ($message): ?>
        <div style="background-color: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin-bottom: 20px;">
            <?php echo $message; ?>
        </div>
    <?php endif; ?>

    <div class="card">
        <h3>Order List</h3>
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background-color: #f8f9fa; border-bottom: 2px solid #dee2e6;">
                    <th style="padding: 10px; text-align: left;">Order ID</th>
                    <th style="padding: 10px; text-align: left;">Customer</th>
                    <th style="padding: 10px; text-align: left;">Total</th>
                    <th style="padding: 10px; text-align: left;">Date</th>
                    <th style="padding: 10px; text-align: left;">Status</th>
                    <th style="padding: 10px; text-align: left;">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($order = $orders->fetch_assoc()): ?>
                    <tr style="border-bottom: 1px solid #dee2e6;">
                        <td style="padding: 10px;">#<?php echo $order['id']; ?></td>
                        <td style="padding: 10px;">
                            <?php echo htmlspecialchars($order['full_name'] ?? 'Guest/Deleted'); ?><br>
                            <small><?php echo htmlspecialchars($order['email'] ?? 'N/A'); ?></small>
                        </td>
                        <td style="padding: 10px;">₹<?php echo number_format($order['total_amount'], 2); ?></td>
                        <td style="padding: 10px;"><?php echo date('M d, Y', strtotime($order['created_at'])); ?></td>
                        <td style="padding: 10px;">
                            <span style="
                                padding: 5px 10px; 
                                border-radius: 15px; 
                                font-size: 0.85rem; 
                                color: white;
                                background-color: 
                                    <?php 
                                    echo match($order['status']) {
                                        'pending' => '#ffc107',
                                        'confirmed' => '#17a2b8',
                                        'shipped' => '#007bff',
                                        'delivered' => '#28a745',
                                        'cancelled' => '#dc3545',
                                        default => '#6c757d'
                                    }; 
                                    ?>">
                                <?php echo ucfirst($order['status']); ?>
                            </span>
                        </td>
                        <td style="padding: 10px;">
                            <form method="POST" action="" style="display: flex; gap: 5px;">
                                <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                <select name="status" style="padding: 5px; border-radius: 4px;">
                                    <option value="pending" <?php echo $order['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                    <option value="confirmed" <?php echo $order['status'] == 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                                    <option value="shipped" <?php echo $order['status'] == 'shipped' ? 'selected' : ''; ?>>Shipped</option>
                                    <option value="delivered" <?php echo $order['status'] == 'delivered' ? 'selected' : ''; ?>>Delivered</option>
                                    <option value="cancelled" <?php echo $order['status'] == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                </select>
                                <button type="submit" class="btn btn-primary" style="padding: 5px 10px; font-size: 0.8rem;">Update</button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
