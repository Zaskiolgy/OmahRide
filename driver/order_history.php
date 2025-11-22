<?php
session_start();
require_once '../includes/db_connect.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'driver') {
    header("Location: ../login.php");
    exit;
}

$driver_id = $_SESSION['user_id'];

$sql = "SELECT pickup_location, destination_location, price, created_at FROM orders WHERE driver_id = ? AND status = 'completed' ORDER BY created_at DESC";
$stmt = $conn->prepare($sql);
$stmt->execute([$driver_id]);
$order_history = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Riwayat Pesanan</title>
    <link rel="stylesheet" href="../public/css/style.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>
    <div class="container">
        <h2>Riwayat Pesanan Anda</h2>
        <?php if (empty($order_history)): ?>
            <p>Anda belum menyelesaikan pesanan apa pun.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Dari</th>
                            <th>Ke</th>
                            <th>Biaya</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($order_history as $order): ?>
                            <tr>
                                <td><?php echo isset($order['created_at']) ? htmlspecialchars(date('d-m-Y H:i', strtotime($order['created_at']))) : 'Tidak ada data'; ?></td>
                                <td><?php echo htmlspecialchars($order['pickup_location']); ?></td>
                                <td><?php echo htmlspecialchars($order['destination_location']); ?></td>
                                <td>Rp <?php echo htmlspecialchars(number_format($order['price'] ?? 0, 2)); ?></td>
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