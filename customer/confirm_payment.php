<?php
session_start();
require_once '../includes/db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer' || !isset($_GET['order_id'])) {
    header("Location: customer_dashboard.php");
    exit;
}

$order_id = $_GET['order_id'];
$user_id = $_SESSION['user_id'];

// Perbarui status pesanan menjadi 'pending'
$sql = "UPDATE orders SET status = 'pending' WHERE id = ? AND user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->execute([$order_id, $user_id]);

// Redirect ke dashboard dengan pesan sukses
header("Location: customer_dashboard.php?payment_success=true");
exit;
?>