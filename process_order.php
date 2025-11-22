<?php
session_start();
require_once 'includes/db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    header('Location: login.php');
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id'];
    $pickup_location = $_POST['pickup_location'];
    $destination_location = $_POST['destination_location'];

    try {
        $sql = "INSERT INTO orders (user_id, pickup_location, destination_location) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$user_id, $pickup_location, $destination_location]);
        $order_id = $conn->lastInsertId();
        header("Location: customer/order_status.php?order_id=" . $order_id);
        exit;
    } catch (PDOException $e) {
        die("Error: " . $e->getMessage());
    }
}
?>