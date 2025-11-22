<?php
session_start();
require_once '../includes/db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'driver' || !isset($_GET['order_id'])) {
    header("Location: driver_dashboard.php");
    exit;
}

$order_id = $_GET['order_id'];
$driver_id = $_SESSION['user_id'];

$sql = "SELECT o.pickup_location, o.destination_location, o.price, o.status, u.username AS customer_name
        FROM orders o
        JOIN users u ON o.user_id = u.id
        WHERE o.id = ? AND o.driver_id = ?";
$stmt = $conn->prepare($sql);
$stmt->execute([$order_id, $driver_id]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    header("Location: driver_dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Pesanan Aktif</title>
    <link rel="stylesheet" href="../public/css/style.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css" />
    <style>
        #map { height: 400px; width: 100%; margin-bottom: 20px; border-radius: 8px; }
    </style>
</head>
<body>
    <?php include '../includes/header.php'; ?>
    <div class="container">
        <h2>Pesanan Aktif</h2>
        <p><strong>Customer:</strong> <?php echo htmlspecialchars($order['customer_name']); ?></p>
        <p><strong>Lokasi Jemput:</strong> <?php echo htmlspecialchars($order['pickup_location']); ?></p>
        <p><strong>Lokasi Tujuan:</strong> <?php echo htmlspecialchars($order['destination_location']); ?></p>
        <p><strong>Biaya:</strong> Rp <?php echo number_format($order['price'], 2); ?></p>
        <p><strong>Status:</strong> <?php echo htmlspecialchars($order['status']); ?></p>
        
        <div id="map"></div>

        <div class="cta-buttons">
            <?php if ($order['status'] === 'accepted'): ?>
                <a href="update_status.php?order_id=<?php echo $order_id; ?>&status=on_the_way" class="button">Driver Sedang Menuju Lokasi</a>
            <?php elseif ($order['status'] === 'on_the_way'): ?>
                <a href="update_status.php?order_id=<?php echo $order_id; ?>&status=completed" class="button">Pelanggan Telah Naik</a>
            <?php endif; ?>
            <a href="cancel_order.php?order_id=<?php echo $order_id; ?>" class="button secondary" onclick="return confirm('Apakah Anda yakin ingin membatalkan pesanan ini?');">Batalkan Pesanan</a>
        </div>
    </div>
    <script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            var map = L.map('map').setView([-6.2, 106.8166], 13);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
            }).addTo(map);

            var pickupMarker = L.marker([-6.175110, 106.865036]).addTo(map).bindPopup("<b>Lokasi Jemput</b>").openPopup();
            var destinationMarker = L.marker([-6.229728, 106.689405]).addTo(map).bindPopup("<b>Lokasi Tujuan</b>").openPopup();

            var route = L.polyline([
                [pickupMarker.getLatLng().lat, pickupMarker.getLatLng().lng],
                [destinationMarker.getLatLng().lat, destinationMarker.getLatLng().lng]
            ]).addTo(map);

            map.fitBounds(route.getBounds());
        });
    </script>
    <?php include '../includes/footer.php'; ?>
</body>
</html>