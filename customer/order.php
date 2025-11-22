<?php
session_start();
require_once '../includes/db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    header("Location: ../login.php");
    exit;
}

$message = '';
$order_id = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id'];
    $pickup_location = $_POST['pickup_location'];
    $destination_location = $_POST['destination_location'];
    $price = isset($_POST['price']) && is_numeric($_POST['price']) ? (float)$_POST['price'] : 0.00;
    
    // Tentukan metode pembayaran berdasarkan input yang terisi
    if (isset($_POST['payment_method_bank'])) {
        $payment_method = $_POST['payment_method_bank'];
    } elseif (isset($_POST['payment_method_emoney'])) {
        $payment_method = $_POST['payment_method_emoney'];
    } else {
        $payment_method = 'Cash'; // Default jika tidak ada yang dipilih
    }
    
    // --- Bagian yang Diperbaiki ---
    // Tambahkan 'driver_id', 'order_time', 'status', dan 'cancellation_reason'
    $sql = "INSERT INTO orders (user_id, driver_id, pickup_location, destination_location, price, payment_method, order_time, status, cancellation_reason) VALUES (?, ?, ?, ?, ?, ?, NOW(), 'pending', ?)";
    $stmt = $conn->prepare($sql);
    
    // Pastikan urutan parameter sesuai dengan urutan kolom di SQL
    $stmt->execute([$user_id, null, $pickup_location, $destination_location, $price, $payment_method, null]);
    
    // --- Akhir Bagian yang Diperbaiki ---
    
    $order_id = $conn->lastInsertId();

    if ($payment_method === 'Cash') {
        $message = "Pesanan berhasil dibuat! Menunggu driver...";
        header("Location: customer_dashboard.php?order_id=" . $order_id);
        exit;
    } else {
        header("Location: payment_page.php?order_id=" . $order_id);
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Pesan Ojek</title>
    <link rel="stylesheet" href="../public/css/style.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>
    <div class="container form-container">
        <h2>Pesan Ojek</h2>
        <?php if ($message): ?>
            <p class="success"><?php echo htmlspecialchars($message); ?></p>
        <?php endif; ?>
        <form action="order.php" method="POST">
            <label for="pickup_location">Lokasi Jemput:</label>
            <input type="text" id="pickup_location" name="pickup_location" required>
            <label for="destination_location">Lokasi Tujuan:</label>
            <input type="text" id="destination_location" name="destination_location" required>
            
            <label for="price">Perkiraan Biaya:</label>
            <input type="text" id="price" name="price" placeholder="Biaya akan muncul otomatis" readonly>

            <label for="main_payment_method">Metode Pembayaran:</label>
            <select id="main_payment_method">
                <option value="cash">Cash</option>
                <option value="bank">Transfer Bank</option>
                <option value="emoney">E-Money</option>
            </select>

            <div id="bank-group" style="display: none;">
                <label for="payment_method_bank">Pilih Bank:</label>
                <select id="payment_method_bank" name="payment_method_bank">
                    <option value="Bank Mandiri">Bank Mandiri</option>
                    <option value="Bank BCA">Bank BCA</option>
                    <option value="Bank BNI">Bank BNI</option>
                    <option value="Bank BRI">Bank BRI</option>
                </select>
            </div>

            <div id="emoney-group" style="display: none;">
                <label for="payment_method_emoney">Pilih E-Money:</label>
                <select id="payment_method_emoney" name="payment_method_emoney">
                    <option value="GoPay">GoPay</option>
                    <option value="OVO">OVO</option>
                    <option value="PayPal">PayPal</option>
                </select>
            </div>
            
            <button type="submit">Pesan Sekarang</button>
        </form>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const pickupInput = document.getElementById('pickup_location');
            const destinationInput = document.getElementById('destination_location');
            const priceInput = document.getElementById('price');
            const mainPaymentMethod = document.getElementById('main_payment_method');
            const bankGroup = document.getElementById('bank-group');
            const emoneyGroup = document.getElementById('emoney-group');
            const ratePerKm = 5000;

            function calculateDistance() {
                const randomDistance = Math.floor(Math.random() * 15) + 5;
                return randomDistance;
            }

            function updatePrice() {
                if (pickupInput.value && destinationInput.value) {
                    const distance = calculateDistance();
                    const price = distance * ratePerKm;
                    priceInput.value = price.toFixed(2);
                } else {
                    priceInput.value = '';
                }
            }

            function updatePaymentForm() {
                const selectedMethod = mainPaymentMethod.value;
                bankGroup.style.display = 'none';
                emoneyGroup.style.display = 'none';

                if (selectedMethod === 'bank') {
                    bankGroup.style.display = 'block';
                } else if (selectedMethod === 'emoney') {
                    emoneyGroup.style.display = 'block';
                }
            }

            pickupInput.addEventListener('input', updatePrice);
            destinationInput.addEventListener('input', updatePrice);
            mainPaymentMethod.addEventListener('change', updatePaymentForm);

            // Inisialisasi tampilan saat halaman dimuat
            updatePaymentForm();
        });
    </script>
    <?php include '../includes/footer.php'; ?>
</body>
</html>