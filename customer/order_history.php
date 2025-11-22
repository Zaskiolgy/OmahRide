<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    header("Location: ../login.php");
    exit;
}

// Gunakan path absolut relatif ke file saat ini untuk menghindari "not found"
$dbPath = __DIR__ . '/../includes/db_connect.php';
$headerPath = __DIR__ . '/../includes/header.php';
$footerPath = __DIR__ . '/../includes/footer.php';

if (file_exists($dbPath)) {
    require_once $dbPath;
} else {
    // Jika db_connect tidak ditemukan, hentikan dengan pesan yang jelas untuk debugging
    http_response_code(500);
    echo "Error: file includes/db_connect.php tidak ditemukan.";
    exit;
}

$sql = "SELECT * FROM orders WHERE user_id = ? ORDER BY order_time DESC";

try {
    $stmt = $conn->prepare($sql);
    $stmt->execute([$_SESSION['user_id']]);
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // Catat error dan tetap tampilkan halaman dengan informasi minimal
    error_log("DB error in order_history.php: " . $e->getMessage());
    $orders = [];
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Riwayat Pesanan</title>
    <link rel="stylesheet" href="<?php echo htmlspecialchars(dirname($_SERVER['SCRIPT_NAME'])) . '/../public/css/style.css'; ?>">
</head>
<body>
    <?php
    if (file_exists($headerPath)) {
        include_once $headerPath;
    } else {
        echo '<header><nav><a href="../index.php">Home</a></nav></header>';
    }
    ?>
    <div class="container">
        <h2>Riwayat Pesanan Anda</h2>
        <?php if (count($orders) > 0): ?>
            <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Dari</th>
                        <th>Ke</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($order['order_time']); ?></td>
                            <td><?php echo htmlspecialchars($order['pickup_location']); ?></td>
                            <td><?php echo htmlspecialchars($order['destination_location']); ?></td>
                            <td><?php echo htmlspecialchars($order['status']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            </div>
        <?php else: ?>
            <p>Anda belum pernah memesan ojek.</p>
        <?php endif; ?>
    </div>
    <?php
    if (file_exists($footerPath)) {
        include_once $footerPath;
    } else {
        echo '<footer><p>&copy; ' . date('Y') . ' Ojek Online</p></footer>';
    }
    ?>
</body>
</html>
</body>
</html>