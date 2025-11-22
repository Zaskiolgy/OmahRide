<?php
session_start();
require_once '../includes/db_connect.php';

if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'customer') {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Cek apakah ada pesanan yang aktif untuk pelanggan ini
try {
    $sql = "SELECT id FROM orders WHERE user_id = ? AND status IN ('pending', 'accepted', 'on_the_way')";
    $stmt = $conn->prepare($sql);

    if ($stmt && $stmt->execute([$user_id])) {
        $active_order = $stmt->fetch(PDO::FETCH_ASSOC);
    } else {
        $active_order = false;
    }
} catch (PDOException $e) {
    error_log("DB error in customer_dashboard.php: " . $e->getMessage());
    $active_order = false;
}

if ($active_order && !empty($active_order['id'])) {
    header("Location: order_status.php?order_id=" . urlencode($active_order['id']));
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Dashboard Customer</title>
    <link rel="stylesheet" href="../public/css/style.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>
    <div class="container welcome-page">
        <h2>Dashboard Customer</h2>
        <a href="order.php" class="button">Pesan Ojek</a>
    </div>
    <?php include '../includes/footer.php'; ?>
</body>
</html>