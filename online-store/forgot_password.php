<?php
include 'includes/header.php';
include 'config/db.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $conn->real_escape_string($_POST['email']);
    $sql = "SELECT * FROM users WHERE email = '$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        // In a real application, we would send an email here.
        // For this local simulation, we will provide the link directly.
        $token = bin2hex(random_bytes(50)); // Simulated token
        $link = "reset_password.php?email=" . urlencode($email) . "&token=" . $token;
        $message = "<div class='alert alert-success'>
                        <strong>Simulation:</strong> Password reset link sent to $email.<br>
                        <a href='$link'>[Click here to Reset Password]</a>
                    </div>";
    }
    else {
        $message = "<div style='color: red;'>Email not found!</div>";
    }
}
?>

<div class="container">
    <div class="card" style="max-width: 400px; margin: 50px auto;">
        <h2 style="text-align: center;">Forgot Password</h2>
        <p style="text-align: center; color: #666;">Enter your email to reset your password.</p>
        
        <?php echo $message; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%;">Send Reset Link</button>
        </form>
        <p style="text-align: center; margin-top: 15px;">
            <a href="login.php" style="color: var(--primary-color);">Back to Login</a>
        </p>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
