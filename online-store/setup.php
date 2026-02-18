<?php
$servername = "localhost";
$username = "root";
$password = ""; // Default XAMPP password is empty

// Create connection
$conn = new mysqli($servername, $username, $password);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create database
$sql = "CREATE DATABASE IF NOT EXISTS online_store";
if ($conn->query($sql) === TRUE) {
    echo "Database created successfully<br>";
}
else {
    die("Error creating database: " . $conn->error);
}

// Select database
$conn->select_db("online_store");

// Create Users Table
$sql = "CREATE TABLE IF NOT EXISTS users (
    id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    address TEXT,
    phone VARCHAR(20),
    role ENUM('customer', 'admin', 'delivery') DEFAULT 'customer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($sql) === TRUE) {
    echo "Table 'users' created successfully<br>";
}
else {
    echo "Error creating table 'users': " . $conn->error . "<br>";
}

// Create Categories Table
$sql = "CREATE TABLE IF NOT EXISTS categories (
    id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($sql) === TRUE) {
    echo "Table 'categories' created successfully<br>";
}
else {
    echo "Error creating table 'categories': " . $conn->error . "<br>";
}

// Create Products Table
$sql = "CREATE TABLE IF NOT EXISTS products (
    id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    category_id INT(11) UNSIGNED,
    name VARCHAR(200) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    stock INT(11) NOT NULL DEFAULT 0,
    image VARCHAR(255),
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
)";

if ($conn->query($sql) === TRUE) {
    echo "Table 'products' created successfully<br>";
}
else {
    echo "Error creating table 'products': " . $conn->error . "<br>";
}

// Create Orders Table
$sql = "CREATE TABLE IF NOT EXISTS orders (
    id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT(11) UNSIGNED,
    total_amount DECIMAL(10, 2) NOT NULL,
    status ENUM('pending', 'confirmed', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending',
    payment_method VARCHAR(50) DEFAULT 'cod',
    shipping_address TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
)";

if ($conn->query($sql) === TRUE) {
    echo "Table 'orders' created successfully<br>";
}
else {
    echo "Error creating table 'orders': " . $conn->error . "<br>";
}

// Create Order Items Table
$sql = "CREATE TABLE IF NOT EXISTS order_items (
    id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_id INT(11) UNSIGNED,
    product_id INT(11) UNSIGNED,
    quantity INT(11) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
)";

if ($conn->query($sql) === TRUE) {
    echo "Table 'order_items' created successfully<br>";
}
else {
    echo "Error creating table 'order_items': " . $conn->error . "<br>";
}

// Create specific Admin User if not exists (password: admin123)
$admin_pass = password_hash("admin123", PASSWORD_DEFAULT);
$check_admin = "SELECT * FROM users WHERE role='admin' LIMIT 1";
$result = $conn->query($check_admin);

if ($result->num_rows == 0) {
    $sql = "INSERT INTO users (username, email, password, full_name, role) 
            VALUES ('admin', 'admin@store.com', '$admin_pass', 'Super Admin', 'admin')";
    if ($conn->query($sql) === TRUE) {
        echo "Default Admin user created (User: admin, Pass: admin123)<br>";
    }
    else {
        echo "Error creating admin user: " . $conn->error . "<br>";
    }
}

$conn->close();
?>
