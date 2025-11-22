<?php
include('../includes/db_connect.php');
session_start();

// Pastikan hanya driver yang bisa akses
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'driver') {
    header('Location: ../login.php');
    exit();
}

// Ambil semua order dengan status 'pending'
$query = "SELECT * FROM orders WHERE status='pending' ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Order Menunggu</title>
    <link rel="stylesheet" href="../public/css/style.css">
</head>
<body>
    <?php include('../includes/header.php'); ?>
    <div class="container">
        <h1>Daftar Order Menunggu</h1>
        <table border="1" cellpadding="10" cellspacing="0">
            <tr>
                <th>ID Order</th>
                <th>Nama Customer</th>
                <th>Lokasi Jemput</th>
                <th>Tujuan</th>
                <th>Aksi</th>
            </tr>
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?= $row['order_id']; ?></td>
                    <td><?= $row['customer_name']; ?></td>
                    <td><?= $row['pickup_location']; ?></td>
                    <td><?= $row['destination']; ?></td>
                    <td><a href="accept_order.php?id=<?= $row['order_id']; ?>">Terima</a></td>
                </tr>
            <?php } ?>
        </table>
    </div>
    <?php include('../includes/footer.php'); ?>
</body>
</html>
