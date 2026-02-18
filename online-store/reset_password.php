<?php
include 'includes/header.php';
include 'config/db.php';

$message = '';
$email = isset($_GET['email']) ? htmlspecialchars($_GET['email']) : '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password === $confirm_password) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $sql = "UPDATE users SET password='$hashed_password' WHERE email='$email'";

        if ($conn->query($sql)) {
            $message = "<div style='color: green; text-align: center; margin-bottom: 15px;'>Password updated successfully! <a href='login.php'>Login now</a></div>";
        }
        else {
            $message = "<div style='color: red;'>Error updating password.</div>";
        }
    }
    else {
        $message = "<div style='color: red;'>Passwords do not match!</div>";
    }
}
?>

<div class="container">
    <div class="card" style="max-width: 400px; margin: 50px auto;">
        <h2 style="text-align: center;">Reset Password</h2>
        
        <?php echo $message; ?>
        
        <form method="POST" action="">
            <input type="hidden" name="email" value="<?php echo $email; ?>">
            <div class="form-group">
                <label>New Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Confirm Password</label>
                <input type="password" name="confirm_password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%;">Update Password</button>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
