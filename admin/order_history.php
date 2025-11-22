<?php
session_start();
require_once '../includes/db_connect.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

// Mengambil semua riwayat pesanan dengan informasi customer dan driver
$sql = "SELECT 
            o.id,
            o.pickup_location,
            o.destination_location,
            o.price,
            o.status,
            o.created_at,
            c.username AS customer_name,
            d.username AS driver_name
        FROM orders o
        JOIN users c ON o.user_id = c.id
        LEFT JOIN users d ON o.driver_id = d.id
        ORDER BY o.created_at DESC";
$stmt = $conn->query($sql);
$order_history = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Admin - Riwayat Pesanan</title>
    <link rel="stylesheet" href="../public/css/style.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>
    <div class="container">
        <h2>Riwayat Semua Pesanan</h2>
        <?php if (empty($order_history)): ?>
            <p>Tidak ada riwayat pesanan untuk ditampilkan.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Tanggal</th>
                            <th>Customer</th>
                            <th>Driver</th>
                            <th>Dari</th>
                            <th>Ke</th>
                            <th>Biaya</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($order_history as $order): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($order['id']); ?></td>
                                <td><?php echo htmlspecialchars($order['customer_name']); ?></td>
                                <td><?php echo htmlspecialchars($order['driver_name'] ?? 'Belum Ditugaskan'); ?></td>
                                <td><?php echo htmlspecialchars($order['pickup_location']); ?></td>
                                <td><?php echo htmlspecialchars($order['destination_location']); ?></td>
                                <td>Rp <?php echo htmlspecialchars(number_format($order['price'] ?? 0, 2)); ?></td>
                                <td><?php echo htmlspecialchars($order['status']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
    <?php include '../includes/footer.php'; ?>
</body>
</html>