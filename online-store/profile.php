<?php
include 'config/db.php';
session_start();

// Check Login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include 'includes/header.php';

$user_id = $_SESSION['user_id'];
$message = '';

// Update Profile
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = $conn->real_escape_string($_POST['full_name']);
    $address = $conn->real_escape_string($_POST['address']);
    $phone = $conn->real_escape_string($_POST['phone']);

    $sql = "UPDATE users SET full_name='$full_name', address='$address', phone='$phone' WHERE id=$user_id";
    if ($conn->query($sql)) {
        $message = "Profile updated successfully!";
    }
}

// Fetch User Data
$user = $conn->query("SELECT * FROM users WHERE id=$user_id")->fetch_assoc();

// Fetch Order History
$orders = $conn->query("SELECT * FROM orders WHERE user_id=$user_id ORDER BY created_at DESC");
?>

<div class="container">
    <h1>My Account</h1>

    <?php if ($message): ?>
        <div style="background-color: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin-bottom: 20px;">
            <?php echo $message; ?>
        </div>
    <?php endif; ?>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px;">
        <!-- Profile Form -->
        <div class="card">
            <h3>Profile Details</h3>
            <form method="POST" action="">
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="full_name" class="form-control" value="<?php echo htmlspecialchars($user['full_name']); ?>" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="text" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>" disabled style="background: #e9ecef;">
                </div>
                <div class="form-group">
                    <label>Phone</label>
                    <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($user['phone']); ?>" required>
                </div>
                <div class="form-group">
                    <label>Address</label>
                    <textarea name="address" class="form-control" rows="3" required><?php echo htmlspecialchars($user['address']); ?></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Update Profile</button>
            </form>
        </div>

        <!-- Order History -->
        <div class="card">
            <h3>Order History</h3>
            <?php if ($orders->num_rows > 0): ?>
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="border-bottom: 2px solid #dee2e6;">
                            <th style="padding: 10px; text-align: left;">Order #</th>
                            <th style="padding: 10px; text-align: left;">Date</th>
                            <th style="padding: 10px; text-align: left;">Total</th>
                            <th style="padding: 10px; text-align: left;">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($order = $orders->fetch_assoc()): ?>
                            <tr style="border-bottom: 1px solid #dee2e6;">
                                <td style="padding: 10px;">#<?php echo $order['id']; ?></td>
                                <td style="padding: 10px;"><?php echo date('M d, Y', strtotime($order['created_at'])); ?></td>
                                <td style="padding: 10px;">₹<?php echo number_format($order['total_amount'], 2); ?></td>
                                <td style="padding: 10px;">
                                    <span style="
                                        padding: 3px 8px; 
                                        border-radius: 12px; 
                                        font-size: 0.8rem; 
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
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>No orders found.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
