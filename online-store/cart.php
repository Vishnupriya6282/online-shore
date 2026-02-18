<?php
include 'includes/header.php';
include 'config/db.php';

// Initialize cart if not exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Handle Actions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action'])) {
        $product_id = intval($_POST['product_id']);

        if ($_POST['action'] == 'add') {
            // Check if product exists in cart
            if (isset($_SESSION['cart'][$product_id])) {
                $_SESSION['cart'][$product_id]++;
            }
            else {
                $_SESSION['cart'][$product_id] = 1;
            }
        }
        elseif ($_POST['action'] == 'remove') {
            unset($_SESSION['cart'][$product_id]);
        }
        elseif ($_POST['action'] == 'update') {
            $qty = intval($_POST['qty']);
            if ($qty > 0) {
                $_SESSION['cart'][$product_id] = $qty;
            }
            else {
                unset($_SESSION['cart'][$product_id]);
            }
        }
    }
    // Redirect to avoid form resubmission
    header("Location: cart.php");
    exit();
}
?>

<div class="container">
    <h1>Your Shopping Cart</h1>

    <?php if (empty($_SESSION['cart'])): ?>
        <div class="card" style="text-align: center; padding: 50px;">
            <p>Your cart is empty.</p>
            <a href="index.php" class="btn btn-primary">Start Shopping</a>
        </div>
    <?php
else: ?>
        <div class="card">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="border-bottom: 2px solid #dee2e6;">
                        <th style="text-align: left; padding: 10px;">Product</th>
                        <th style="text-align: left; padding: 10px;">Price</th>
                        <th style="text-align: left; padding: 10px;">Quantity</th>
                        <th style="text-align: left; padding: 10px;">Total</th>
                        <th style="text-align: left; padding: 10px;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
    $total_price = 0;
    foreach ($_SESSION['cart'] as $pid => $qty):
        $result = $conn->query("SELECT * FROM products WHERE id=$pid");
        if ($result->num_rows > 0):
            $product = $result->fetch_assoc();
            $subtotal = $product['price'] * $qty;
            $total_price += $subtotal;
?>
                    <tr style="border-bottom: 1px solid #dee2e6;">
                        <td style="padding: 10px;"><?php echo $product['name']; ?></td>
                        <td style="padding: 10px;">₹<?php echo number_format($product['price'], 2); ?></td>
                        <td style="padding: 10px;">
                            <form action="cart.php" method="POST" style="display: inline;">
                                <input type="hidden" name="action" value="update">
                                <input type="hidden" name="product_id" value="<?php echo $pid; ?>">
                                <input type="number" name="qty" value="<?php echo $qty; ?>" min="1" style="width: 60px; padding: 5px;" onchange="this.form.submit()">
                            </form>
                        </td>
                        <td style="padding: 10px;">₹<?php echo number_format($subtotal, 2); ?></td>
                        <td style="padding: 10px;">
                            <form action="cart.php" method="POST">
                                <input type="hidden" name="action" value="remove">
                                <input type="hidden" name="product_id" value="<?php echo $pid; ?>">
                                <button type="submit" class="btn btn-danger" style="padding: 5px 10px; font-size: 0.8rem;">Remove</button>
                            </form>
                        </td>
                    </tr>
                    <?php
        endif;
    endforeach; ?>
                </tbody>
            </table>

            <div style="margin-top: 20px; text-align: right;">
                <h3>Total: ₹<?php echo number_format($total_price, 2); ?></h3>
                <a href="index.php" class="btn" style="border: 1px solid #ccc; margin-right: 10px;">Continue Shopping</a>
                <a href="checkout.php" class="btn btn-primary">Proceed to Checkout</a>
            </div>
        </div>
    <?php
endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
