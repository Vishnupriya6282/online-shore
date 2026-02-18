<?php
include 'includes/header.php';
include '../config/db.php';

$message = '';

// Mark as Delivered
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['order_id'])) {
    $order_id = intval($_POST['order_id']);
    // Only allow changing to delivered
    $sql = "UPDATE orders SET status='delivered' WHERE id=$order_id";
    if ($conn->query($sql)) {
        $message = "Order #$order_id marked as Delivered!";
    }
}

// Fetch Orders (Shipped or Confirmed)
$sql = "SELECT o.*, u.full_name, u.phone, u.address 
        FROM orders o 
        JOIN users u ON o.user_id = u.id 
        WHERE o.status IN ('shipped', 'confirmed') 
        ORDER BY o.created_at ASC";
$orders = $conn->query($sql);
?>

<div class="container">
    <h1>Pending Deliveries</h1>
    
    <?php if ($message): ?>
        <div style="background-color: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin-bottom: 20px;">
            <?php echo $message; ?>
        </div>
    <?php
endif; ?>

    <?php if ($orders->num_rows > 0): ?>
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px;">
            <?php while ($order = $orders->fetch_assoc()): ?>
                <div class="card" style="border-top: 5px solid #28a745;">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                        <h3 style="margin: 0;">Order #<?php echo $order['id']; ?></h3>
                        <span style="background: #e2e6ea; padding: 2px 8px; border-radius: 10px; font-size: 0.8rem;"><?php echo ucfirst($order['status']); ?></span>
                    </div>
                    
                    <p><strong>Customer:</strong> <?php echo $order['full_name']; ?></p>
                    <p><strong>Phone:</strong> <?php echo $order['phone']; ?></p>
                    <p><strong>Address:</strong><br><?php echo nl2br($order['address']); ?></p>
                    <p><strong>Total to Collect:</strong> ₹<?php echo $order['total_amount']; ?> (<?php echo strtoupper($order['payment_method']); ?>)</p>
                    
                    <form method="POST" action="" onsubmit="return confirm('Confirm delivery?');">
                        <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                        <button type="submit" class="btn btn-primary" style="width: 100%; background-color: #28a745;">Mark as Delivered</button>
                    </form>
                </div>
            <?php
    endwhile; ?>
        </div>
    <?php
else: ?>
        <div class="card" style="text-align: center; padding: 40px;">
            <h3>No pending deliveries!</h3>
            <p>Great job clearing the queue.</p>
        </div>
    <?php
endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
