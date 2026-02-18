<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Check if user is logged in and is delivery staff
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'delivery') {
    header("Location: ../login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delivery Panel - LuxeStore</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .delivery-nav {
            background-color: var(--secondary-color);
            padding: 10px 0;
        }
    </style>
</head>
<body>
    <nav class="navbar" style="background-color: #28a745;">
        <div class="container">
            <a href="#" class="navbar-brand">LuxeDelivery</a>
            <ul class="nav-links">
                <li><a href="index.php">Dashboard</a></li>
                <li><a href="../logout.php" style="color: white;">Logout</a></li>
            </ul>
        </div>
    </nav>
    <div class="main-content" style="padding: 20px 0;">
