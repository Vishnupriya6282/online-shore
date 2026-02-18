<?php
include 'config/db.php';

$username = "delivery1";
$password = password_hash("delivery123", PASSWORD_DEFAULT);
$email = "delivery@store.com";
$fullname = "John Delivery";
$role = "delivery";

$check = "SELECT * FROM users WHERE role='delivery'";
if ($conn->query($check)->num_rows == 0) {
    $sql = "INSERT INTO users (username, email, password, full_name, role) VALUES ('$username', '$email', '$password', '$fullname', '$role')";
    if ($conn->query($sql)) {
        echo "Delivery user created successfully!<br>";
        echo "Username: delivery1<br>";
        echo "Password: delivery123";
    }
    else {
        echo "Error: " . $conn->error;
    }
}
else {
    echo "Delivery user already exists (or another delivery user exists).";
}
?>
