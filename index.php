<?php
session_start();

// Hitung base URL relatif berdasarkan lokasi skrip agar link bekerja di subfolder (Laragon)
$scriptDir = rtrim(str_replace('\\','/', dirname($_SERVER['SCRIPT_NAME'])), '/');
$base = ($scriptDir === '/' || $scriptDir === '\\') ? '' : $scriptDir;

// helper untuk membangun URL aman
function app_url($path) {
    global $base;
    return htmlspecialchars($base . '/' . ltrim($path, '/'));
}

$headerFile = __DIR__ . '/includes/header.php';
$footerFile = __DIR__ . '/includes/footer.php';
$cssPath = __DIR__ . '/public/css/style.css';
$cssUrl = file_exists($cssPath) ? app_url('public/css/style.css') : '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>OmahRide</title>
    <?php if ($cssUrl): ?>
        <link rel="stylesheet" href="<?php echo $cssUrl; ?>">
    <?php endif; ?>
</head>
<body>
    <?php
    if (file_exists($headerFile)) {
        include_once $headerFile;
    } else {
        // fallback header agar tidak muncul error "not found"
        echo '<header><nav style="text-align:center;padding:12px;"><a href="'.app_url('index.php').'">Home</a> | <a href="'.app_url('login.php').'">Login</a> | <a href="'.app_url('register.php').'">Daftar</a></nav></header>';
    }
    ?>

    <div class="container welcome-page">
        <h1 class="welcome-title">Selamat Datang di Ojek Muslimah - Ojek Online</h1>
        <p class="welcome-text">Solusi transportasi cepat dan aman Anda.</p>
        <div class="cta-buttons">
            <a href="<?php echo app_url('login.php'); ?>" class="button">Login</a>
            <a href="<?php echo app_url('register.php'); ?>" class="button secondary">Daftar</a>
        </div>
    </div>

    <?php
    if (file_exists($footerFile)) {
        include_once $footerFile;
    } else {
        // fallback footer
        echo '<footer style="text-align:center;padding:16px;"><p>&copy; '.date('Y').' Ojek Online</p></footer>';
    }
    ?>
</body>
</html>