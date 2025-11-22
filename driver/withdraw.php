<?php
session_start();
require_once '../includes/db_connect.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'driver') {
    header("Location: ../login.php");
    exit;
}

$driver_id = $_SESSION['user_id'];

// Reset saldo driver menjadi nol
$sql = "UPDATE driver_wallets SET balance = 0 WHERE driver_id = ?";
$stmt = $conn->prepare($sql);
$stmt->execute([$driver_id]);

// Redirect kembali ke halaman pendapatan dengan pesan sukses
header("Location: earnings.php?message=withdrawal_success");
exit;
?>