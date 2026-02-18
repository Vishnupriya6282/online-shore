<?php
include '../config/db.php';
session_start();

// Check Admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    die("Access Denied");
}

// Set Headers for Download
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=sales_report_' . date('Y-m-d') . '.csv');

// Create File Pointer
$output = fopen('php://output', 'w');

// Set Column Headers
fputcsv($output, array('Order ID', 'Customer Name', 'Email', 'Date', 'Status', 'Total Amount (INR)'));

// Fetch Data
$sql = "SELECT o.id, u.full_name, u.email, o.created_at, o.status, o.total_amount 
        FROM orders o 
        JOIN users u ON o.user_id = u.id 
        ORDER BY o.created_at DESC";
$result = $conn->query($sql);

$total_revenue = 0;

// Loop and Write Data
while ($row = $result->fetch_assoc()) {
    fputcsv($output, array(
        '#' . $row['id'],
        $row['full_name'],
        $row['email'],
        date('Y-m-d H:i', strtotime($row['created_at'])),
        ucfirst($row['status']),
        $row['total_amount']
    ));

    if ($row['status'] == 'delivered') {
        $total_revenue += $row['total_amount'];
    }
}

// Add Total Row
fputcsv($output, array('', '', '', '', 'TOTAL REVENUE (Delivered)', $total_revenue));

fclose($output);
exit();
?>
