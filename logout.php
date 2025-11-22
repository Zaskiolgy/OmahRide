<?php
session_start();

// Ambil nama user (jika ingin tampilkan) lalu hapus session
$userName = isset($_SESSION['username']) ? $_SESSION['username'] : null;
session_unset();
session_destroy();

// Hapus cookie sesi jika ada
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Logout — OmahRide</title>
    <link rel="stylesheet" href="public/css/style.css">
</head>
<body>
    <?php
    $headerFile = __DIR__ . '/includes/header.php';
    if (file_exists($headerFile)) {
        include_once $headerFile;
    } else {
        echo '<header><nav style="text-align:center;padding:12px;"><a href="index.php">Home</a></nav></header>';
    }
    ?>
    <div class="container welcome-page">
        <h2 class="welcome-title">Anda Telah Logout</h2>
        <?php if ($userName): ?>
            <p class="welcome-text">Terima kasih, <?php echo htmlspecialchars($userName); ?>. Sampai jumpa lagi.</p>
        <?php else: ?>
            <p class="welcome-text">Anda telah keluar dari akun.</p>
        <?php endif; ?>

        <div class="cta-buttons logout-actions">
            <a href="login.php" class="button">Masuk Lagi</a>
            <a href="index.php" class="button secondary">Kembali ke Beranda</a>
        </div>
    </div>
    <?php
    $footerFile = __DIR__ . '/includes/footer.php';
    if (file_exists($footerFile)) {
        include_once $footerFile;
    } else {
        echo '<footer style="text-align:center;padding:16px;"><p>&copy; '.date('Y').' Ojek Online</p></footer>';
    }
    ?>
</body>
</html>
