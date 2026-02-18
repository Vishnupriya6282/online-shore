<?php
include 'includes/header.php';
include 'config/db.php';
include_once 'includes/functions.php';

// Ensure user is logged in
checkLogin();

// Ensure cart is not empty
if (empty($_SESSION['cart'])) {
    header("Location: index.php");
    exit();
}

// Fetch User Info
$user_id = $_SESSION['user_id'];
$user_info = $conn->query("SELECT * FROM users WHERE id=$user_id")->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $address = $conn->real_escape_string($_POST['address']);
    $payment_method = $_POST['payment_method'];

    // Calculate Total
    $total_amount = 0;
    foreach ($_SESSION['cart'] as $pid => $qty) {
        $res = $conn->query("SELECT price FROM products WHERE id=$pid");
        if ($res->num_rows > 0) {
            $total_amount += $res->fetch_assoc()['price'] * $qty;
        }
    }

    // Insert Order
    $sql = "INSERT INTO orders (user_id, total_amount, shipping_address, payment_method) VALUES ('$user_id', '$total_amount', '$address', '$payment_method')";

    if ($conn->query($sql)) {
        $order_id = $conn->insert_id;

        // Insert Order Items
        foreach ($_SESSION['cart'] as $pid => $qty) {
            $res = $conn->query("SELECT price FROM products WHERE id=$pid");
            if ($res->num_rows > 0) {
                $price = $res->fetch_assoc()['price'];
                $conn->query("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES ('$order_id', '$pid', '$qty', '$price')");
            }
        }

        // Clear Cart
        unset($_SESSION['cart']);

        echo "<div class='container'><div class='card' style='text-align: center; padding: 50px;'>
                <h1 style='color: var(--success);'>Order Placed Successfully!</h1>
                <p>Your Order ID is #$order_id</p>
                <a href='index.php' class='btn btn-primary'>Continue Shopping</a>
              </div></div>";
        include 'includes/footer.php';
        exit();
    }
    else {
        $error = "Error placing order: " . $conn->error;
    }
}
?>

<div class="container">
    <h1>Checkout</h1>
    
    <div class="card" style="max-width: 600px; margin: 0 auto;">
        <form method="POST" action="">
            <div class="form-group">
                <label>Shipping Address</label>
                <textarea name="address" class="form-control" rows="3" required><?php echo $user_info['address']; ?></textarea>
            </div>
            
            <div class="form-group">
                <label>Payment Method</label>
                <select name="payment_method" class="form-control">
                    <option value="cod">Cash on Delivery</option>
                    <option value="card">Credit/Debit Card</option>
                    <option value="upi">UPI</option>
                </select>
            </div>

            <div style="background: #f8f9fa; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
                <h3>Order Summary</h3>
                <ul style="list-style: none; padding: 0;">
                    <?php
$total = 0;
foreach ($_SESSION['cart'] as $pid => $qty):
    $p = $conn->query("SELECT name, price FROM products WHERE id=$pid")->fetch_assoc();
    $sub = $p['price'] * $qty;
    $total += $sub;
?>
                        <li style="display: flex; justify-content: space-between; margin-bottom: 5px;">
                            <span><?php echo $p['name']; ?> x <?php echo $qty; ?></span>
                            <span>₹<?php echo number_format($sub, 2); ?></span>
                        </li>
                    <?php
endforeach; ?>
                    <li style="display: flex; justify-content: space-between; margin-top: 10px; font-weight: bold; border-top: 1px solid #ddd; padding-top: 10px;">
                        <span>Total Amount</span>
                        <span>₹<?php echo number_format($total, 2); ?></span>
                    </li>
                </ul>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%;">Place Order</button>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
