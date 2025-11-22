<?php
session_start();
require_once '../includes/db_connect.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer' || !isset($_GET['order_id'])) {
    header("Location: customer_dashboard.php");
    exit;
}

$order_id = $_GET['order_id'];
$user_id = $_SESSION['user_id'];

$sql = "SELECT o.status, d.username AS driver_name
        FROM orders o
        LEFT JOIN users d ON o.driver_id = d.id
        WHERE o.id = ? AND o.user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->execute([$order_id, $user_id]);
$order_status = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order_status) {
    header("Location: customer_dashboard.php");
    exit;
}

$status_text = [
    'pending' => 'Menunggu driver menerima pesanan.',
    'accepted' => 'Driver telah menerima pesanan. Sedang menunggu driver menuju lokasi Anda.',
    'on_the_way' => 'Driver sedang menuju lokasi penjemputan Anda.',
    'completed' => 'Pesanan telah selesai.',
    'cancelled' => 'Pesanan telah dibatalkan.'
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Status Pesanan</title>
    <link rel="stylesheet" href="../public/css/style.css">
    <?php if ($order_status['status'] !== 'completed' && $order_status['status'] !== 'cancelled'): ?>
    <meta http-equiv="refresh" content="5">
    <?php endif; ?>
</head>
<body>
    <?php include '../includes/header.php'; ?>
    <div class="container status-card">
        <h2>Status Pesanan Anda</h2>
        <p><strong>Status Saat Ini:</strong> <?php echo htmlspecialchars($status_text[$order_status['status']]); ?></p>
        <?php if ($order_status['driver_name']): ?>
            <p><strong>Driver Anda:</strong> <?php echo htmlspecialchars($order_status['driver_name']); ?></p>
        <?php endif; ?>
        <?php if ($order_status['status'] === 'completed' || $order_status['status'] === 'cancelled'): ?>
            <a href="customer_dashboard.php" class="button">Kembali ke Dashboard</a>
        <?php endif; ?>
    </div>
    <?php include '../includes/footer.php'; ?>
</body>
</html>