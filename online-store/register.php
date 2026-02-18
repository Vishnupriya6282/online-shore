<?php
include 'includes/header.php';
include 'config/db.php';
include_once 'includes/functions.php';

$error = '';
$success = '';

if (isset($_SESSION['user_id'])) {
    redirect('index.php');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = $conn->real_escape_string($_POST['full_name']);
    $username = $conn->real_escape_string($_POST['username']);
    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $address = $conn->real_escape_string($_POST['address']);
    $phone = $conn->real_escape_string($_POST['phone']);

    if ($password !== $confirm_password) {
        $error = "Passwords do not match!";
    }
    else {
        // Check if user exists
        $check = "SELECT * FROM users WHERE username = '$username' OR email = '$email'";
        $result = $conn->query($check);

        if ($result->num_rows > 0) {
            $error = "Username or Email already exists!";
        }
        else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $sql = "INSERT INTO users (full_name, username, email, password, address, phone, role) 
                    VALUES ('$full_name', '$username', '$email', '$hashed_password', '$address', '$phone', 'customer')";

            if ($conn->query($sql) === TRUE) {
                $success = "Registration successful! You can now <a href='login.php'>Login</a>";
            }
            else {
                $error = "Error: " . $conn->error;
            }
        }
    }
}
?>

<div class="container">
    <div class="card" style="max-width: 500px; margin: 50px auto;">
        <h2 style="text-align: center;">Register</h2>
        <?php if ($error): ?>
            <div style="background-color: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
                <?php echo $error; ?>
            </div>
        <?php
endif; ?>
        <?php if ($success): ?>
            <div style="background-color: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
                <?php echo $success; ?>
            </div>
        <?php
endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="full_name" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Phone</label>
                <input type="text" name="phone" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Address</label>
                <textarea name="address" class="form-control" rows="2" required></textarea>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Confirm Password</label>
                <input type="password" name="confirm_password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%;">Register</button>
        </form>
        <p style="text-align: center; margin-top: 15px;">
            Already have an account? <a href="login.php" style="color: var(--primary-color); font-weight: bold;">Login here</a>
        </p>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
