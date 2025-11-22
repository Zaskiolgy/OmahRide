<?php
session_start();
require_once '../includes/db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'driver' || !isset($_GET['order_id']) || !isset($_GET['status'])) {
    header("Location: driver_dashboard.php");
    exit;
}

$order_id = $_GET['order_id'];
$new_status = $_GET['status'];
$driver_id = $_SESSION['user_id'];

// Perbarui status pesanan
$sql = "UPDATE orders SET status = ? WHERE id = ? AND driver_id = ?";
$stmt = $conn->prepare($sql);
$stmt->execute([$new_status, $order_id, $driver_id]);

// Jika pesanan selesai, tambahkan biaya ke saldo driver
if ($new_status === 'completed') {
    // Ambil biaya pesanan
    $sql_price = "SELECT price FROM orders WHERE id = ?";
    $stmt_price = $conn->prepare($sql_price);
    $stmt_price->execute([$order_id]);
    $order_price = $stmt_price->fetchColumn();

    // Tambahkan biaya ke saldo driver
    $sql_update_balance = "INSERT INTO driver_wallets (driver_id, balance) VALUES (?, ?) ON DUPLICATE KEY UPDATE balance = balance + ?";
    $stmt_update_balance = $conn->prepare($sql_update_balance);
    $stmt_update_balance->execute([$driver_id, $order_price, $order_price]);

    header("Location: driver_dashboard.php?message=Pesanan_selesai");
} else {
    header("Location: accepted_order.php?order_id=" . $order_id);
}
exit;
?>