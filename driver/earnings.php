<?php
session_start();
require_once '../includes/db_connect.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'driver') {
    header("Location: ../login.php");
    exit;
}

$driver_id = $_SESSION['user_id'];
$message = isset($_GET['message']) ? htmlspecialchars($_GET['message']) : '';

// Ambil total pendapatan
$sql_total = "SELECT balance FROM driver_wallets WHERE driver_id = ?";
$stmt_total = $conn->prepare($sql_total);
$stmt_total->execute([$driver_id]);
$total_earnings = $stmt_total->fetchColumn() ?? 0;

// Ambil pendapatan hari ini
$sql_daily = "SELECT SUM(price) FROM orders WHERE driver_id = ? AND status = 'completed' AND DATE(created_at) = CURDATE()";
$stmt_daily = $conn->prepare($sql_daily);
$stmt_daily->execute([$driver_id]);
$daily_earnings = $stmt_daily->fetchColumn() ?? 0;

// Ambil pendapatan bulan ini
$sql_monthly = "SELECT SUM(price) FROM orders WHERE driver_id = ? AND status = 'completed' AND MONTH(created_at) = MONTH(CURDATE()) AND YEAR(created_at) = YEAR(CURDATE())";
$stmt_monthly = $conn->prepare($sql_monthly);
$stmt_monthly->execute([$driver_id]);
$monthly_earnings = $stmt_monthly->fetchColumn() ?? 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Pendapatan Driver</title>
    <link rel="stylesheet" href="../public/css/style.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>
    <div class="container">
        <h2>Pendapatan Anda</h2>
        <?php if ($message === 'withdrawal_success'): ?>
            <p class="success">Penarikan berhasil! Saldo Anda sekarang Rp 0.00.</p>
        <?php endif; ?>
        <div class="info-cards">
            <div class="card">
                <h3>Total Pendapatan</h3>
                <p>Rp <?php echo number_format($total_earnings, 2); ?></p>
            </div>
            <div class="card">
                <h3>Pendapatan Hari Ini</h3>
                <p>Rp <?php echo number_format($daily_earnings, 2); ?></p>
            </div>
            <div class="card">
                <h3>Pendapatan Bulan Ini</h3>
                <p>Rp <?php echo number_format($monthly_earnings, 2); ?></p>
            </div>
        </div>
        <div class="button-container" style="margin-top: 20px;">
            <a href="withdraw.php" class="button" onclick="return confirm('Apakah Anda yakin ingin menarik semua saldo Anda?');">Tarik Saldo</a>
        </div>
    </div>
    <?php include '../includes/footer.php'; ?>
</body>
</html>