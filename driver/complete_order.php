<?php
session_start();
require_once '../includes/db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'driver' || !isset($_GET['order_id'])) {
    header("Location: driver_dashboard.php");
    exit;
}

$order_id = $_GET['order_id'];

$sql = "UPDATE orders SET status = 'completed' WHERE id = ? AND driver_id = ?";
$stmt = $conn->prepare($sql);
$stmt->execute([$order_id, $_SESSION['user_id']]);

header("Location: driver_dashboard.php?message=Pesanan_selesai");
exit;
?>