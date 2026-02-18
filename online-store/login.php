<?php
include 'includes/header.php';
include 'config/db.php';
include_once 'includes/functions.php';

$error = '';

if (isset($_SESSION['user_id'])) {
    redirect('index.php');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username_email = $conn->real_escape_string($_POST['username_email']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username = '$username_email' OR email = '$username_email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            if ($user['role'] == 'admin') {
                redirect('admin/index.php');
            }
            elseif ($user['role'] == 'delivery') {
                redirect('delivery/index.php');
            }
            else {
                redirect('index.php');
            }
        }
        else {
            $error = "Invalid password!";
        }
    }
    else {
        $error = "User not found!";
    }
}
?>

<div class="container">
    <div class="card" style="max-width: 400px; margin: 50px auto;">
        <h2 style="text-align: center;">Login</h2>
        <?php if ($error): ?>
            <div style="background-color: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
                <?php echo $error; ?>
            </div>
        <?php
endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label>Username or Email</label>
                <input type="text" name="username_email" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div style="text-align: right; margin-bottom: 15px;">
                <a href="forgot_password.php" style="font-size: 0.9rem; color: #666;">Forgot Password?</a>
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%;">Login</button>
        </form>
        <p style="text-align: center; margin-top: 15px;">
            Don't have an account? <a href="register.php" style="color: var(--primary-color); font-weight: bold;">Register here</a>
        </p>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
