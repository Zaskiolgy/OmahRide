<?php
session_start();
require_once '../includes/db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer' || !isset($_GET['order_id'])) {
    header("Location: customer_dashboard.php");
    exit;
}

$order_id = $_GET['order_id'];
$user_id = $_SESSION['user_id'];

$sql = "SELECT o.price, o.payment_method, u.username FROM orders o JOIN users u ON o.user_id = u.id WHERE o.id = ? AND o.user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->execute([$order_id, $user_id]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    header("Location: customer_dashboard.php");
    exit;
}

$payment_details = "";
$payment_method = $order['payment_method'];
$username = htmlspecialchars($order['username']);

switch ($payment_method) {
    case 'Bank Mandiri':
        $payment_details = "Silakan transfer ke:<br><strong>Bank Mandiri</strong><br>Nomor Rekening: <strong>123-456-7890</strong><br>Atas Nama: <strong>" . $username . "</strong><br>Jumlah: <strong>Rp " . number_format($order['price'], 2) . "</strong>";
        break;
    case 'Bank BCA':
        $payment_details = "Silakan transfer ke:<br><strong>Bank BCA</strong><br>Nomor Rekening: <strong>098-765-4321</strong><br>Atas Nama: <strong>" . $username . "</strong><br>Jumlah: <strong>Rp " . number_format($order['price'], 2) . "</strong>";
        break;
    case 'Bank BNI':
        $payment_details = "Silakan transfer ke:<br><strong>Bank BNI</strong><br>Nomor Rekening: <strong>112-233-4455</strong><br>Atas Nama: <strong>" . $username . "</strong><br>Jumlah: <strong>Rp " . number_format($order['price'], 2) . "</strong>";
        break;
    case 'Bank BRI':
        $payment_details = "Silakan transfer ke:<br><strong>Bank BRI</strong><br>Nomor Rekening: <strong>556-677-8899</strong><br>Atas Nama: <strong>" . $username . "</strong><br>Jumlah: <strong>Rp " . number_format($order['price'], 2) . "</strong>";
        break;
    case 'GoPay':
        $payment_details = "Silakan bayar menggunakan:<br><strong>GoPay</strong><br>Nomor Akun: <strong>08123456789</strong><br>Atas Nama: <strong>" . $username . "</strong><br>Jumlah: <strong>Rp " . number_format($order['price'], 2) . "</strong>";
        break;
    case 'OVO':
        $payment_details = "Silakan bayar menggunakan:<br><strong>OVO</strong><br>Nomor Akun: <strong>08987654321</strong><br>Atas Nama: <strong>" . $username . "</strong><br>Jumlah: <strong>Rp " . number_format($order['price'], 2) . "</strong>";
        break;
    case 'PayPal':
        $payment_details = "Silakan bayar menggunakan:<br><strong>PayPal</strong><br>Email: <strong>payment@ojekonline.com</strong><br>Atas Nama: <strong>" . $username . "</strong><br>Jumlah: <strong>Rp " . number_format($order['price'], 2) . "</strong>";
        break;
    default:
        $payment_details = "Metode pembayaran tidak valid.";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Pembayaran</title>
    <link rel="stylesheet" href="../public/css/style.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>
    <div class="container payment-info">
        <h2>Instruksi Pembayaran</h2>
        <div class="card">
            <p><strong>Status Transaksi:</strong> <span style="color: orange;">Pending</span></p>
            <p><strong>Metode Pembayaran:</strong> <?php echo htmlspecialchars($payment_method); ?></p>
            <hr>
            <p><?php echo $payment_details; ?></p>
            <p style="color: red; margin-top: 20px;">Ini adalah demo. Jangan gunakan data ini untuk transaksi nyata.</p>
        </div>
        <a href="confirm_payment.php?order_id=<?php echo $order_id; ?>" class="button" style="margin-top: 20px;">Konfirmasi Pembayaran</a>
    </div>
    <?php include '../includes/footer.php'; ?>
</body>
</html>