<?php
session_start();
require_once '../includes/db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'driver') {
    header("Location: ../login.php");
    exit;
}

if (isset($_GET['order_id'])) {
    $order_id = $_GET['order_id'];
    $driver_id = $_SESSION['user_id'];

    // Update status pesanan di database
    $sql = "UPDATE orders SET driver_id = ?, status = 'accepted' WHERE id = ? AND status = 'pending'";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$driver_id, $order_id]);

    // Redirect ke halaman detail pesanan
    header("Location: accepted_order.php?order_id=" . $order_id);
    exit;
} else {
    header("Location: driver_dashboard.php");
    exit;
}
?>