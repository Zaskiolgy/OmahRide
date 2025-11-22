<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$dbPath     = __DIR__ . '/includes/db_connect.php';
$headerPath = __DIR__ . '/includes/header.php';
$footerPath = __DIR__ . '/includes/footer.php';

if (!file_exists($dbPath)) {
    http_response_code(500);
    echo 'Error: includes/db_connect.php tidak ditemukan. Periksa lokasi file.';
    exit;
}
require_once $dbPath;

if (!isset($conn)) {
    http_response_code(500);
    echo 'Error: koneksi database tidak tersedia.';
    exit;
}

$user_id = (int) $_SESSION['user_id'];

try {
    $sql = "SELECT username, role, date_of_birth, city, phone_number, email FROM users WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$user_id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    http_response_code(500);
    echo 'Error: Gagal mengambil data pengguna. ' . $e->getMessage();
    exit;
}

if (!$user) {
    echo "Pengguna tidak ditemukan.";
    exit;
}

// Menghitung umur dari tanggal lahir jika data tersedia
$age = "Tidak ada data";
if (!empty($user['date_of_birth'])) {
    $birthDate = new DateTime($user['date_of_birth']);
    $today = new DateTime('today');
    $age = $birthDate->diff($today)->y;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Profil Saya</title>
    <link rel="stylesheet" href="public/css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    <div class="container profile-card">
        <h2>Profil Pengguna</h2>
        <div class="profile-info">
            <p><strong>Username:</strong> <?php echo htmlspecialchars($user['username'] ?? 'Tidak ada data'); ?></p>
            <p><strong>Peran:</strong> <?php echo htmlspecialchars($user['role'] ?? 'Tidak ada data'); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email'] ?? 'Tidak ada data'); ?></p>
            <p><strong>Nomor Telepon:</strong> <?php echo htmlspecialchars($user['phone_number'] ?? 'Tidak ada data'); ?></p>
            <p><strong>Umur:</strong> <?php echo htmlspecialchars($age); ?> tahun</p>
            <p><strong>Tanggal Lahir:</strong> <?php echo htmlspecialchars($user['date_of_birth'] ?? 'Tidak ada data'); ?></p>
            <p><strong>Asal Kota:</strong> <?php echo htmlspecialchars($user['city'] ?? 'Tidak ada data'); ?></p>
            <p><strong>Password:</strong> <span class="password-note">Tidak dapat ditampilkan demi keamanan</span></p>
        </div>
        <a href="javascript:history.back()" class="button secondary back-button">Kembali</a>
    </div>
    <?php include 'includes/footer.php'; ?>
</body>
</html>