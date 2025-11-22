<?php
session_start();

// gunakan path absolut agar include tidak "not found"
$dbPath = __DIR__ . '/../includes/db_connect.php';
if (!file_exists($dbPath)) {
    http_response_code(500);
    echo 'Error: includes/db_connect.php tidak ditemukan.';
    exit;
}
require_once $dbPath;

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'driver') {
    header("Location: ../login.php");
    exit;
}

$driver_id = $_SESSION['user_id'];

// Hitung base relatif untuk redirect agar link bekerja di subfolder
$scriptDir = rtrim(str_replace('\\','/', dirname($_SERVER['SCRIPT_NAME'])), '/');
$base = ($scriptDir === '/' || $scriptDir === '\\') ? '' : $scriptDir;

// Cek apakah driver memiliki pesanan yang aktif
$sql_active = "SELECT id FROM orders WHERE driver_id = ? AND status IN ('accepted', 'on_the_way')";
$stmt_active = $conn->prepare($sql_active);
$stmt_active->execute([$driver_id]);
$active_order = $stmt_active->fetch(PDO::FETCH_ASSOC);

if ($active_order) {
    header("Location: " . htmlspecialchars($base) . "/driver/accepted_order.php?order_id=" . urlencode($active_order['id']));
    exit;
}

// Tampilkan pesanan yang menunggu jika tidak ada yang aktif
$sql_pending = "SELECT id, pickup_location, destination_location FROM orders WHERE status = 'pending'";
$stmt_pending = $conn->prepare($sql_pending);
$stmt_pending->execute();
$pending_orders = $stmt_pending->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Dashboard Driver</title>
    <link rel="stylesheet" href="../public/css/style.css">
</head>
<body>
    <?php include __DIR__ . '/../includes/header.php'; ?>

    <!-- Hidden working links (tidak mengubah tampilan) -->
    <div class="sr-only-links" aria-hidden="false" style="position:absolute;left:-9999px;top:auto;width:1px;height:1px;overflow:hidden;">
        <a href="http://localhost/ojek_online/driver/driver_dashboard.php">Driver Dashboard</a>
        <a href="http://localhost/ojek_online/driver/order_history.php">Driver Order History</a>
        <a href="http://localhost/ojek_online/driver/earnings.php">Driver Earnings</a>
        <a href="http://localhost/ojek_online/profile.php">Profile</a>
        <a href="http://localhost/ojek_online/logout.php">Logout</a>
    </div>

    <div class="container">
        <h2>Dashboard Driver</h2>
        <h3>Pesanan Masuk</h3>
        <?php if (empty($pending_orders)): ?>
            <p>Tidak ada pesanan yang tersedia saat ini.</p>
        <?php else: ?>
            <ul>
                <?php foreach ($pending_orders as $order): ?>
                    <li>
                        Dari: <?php echo htmlspecialchars($order['pickup_location']); ?><br>
                        Tujuan: <?php echo htmlspecialchars($order['destination_location']); ?>
                        <a href="<?php echo htmlspecialchars($base . '/driver/accept_order.php?order_id=' . urlencode($order['id'])); ?>" class="button small">Terima Pesanan</a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>
    <?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>