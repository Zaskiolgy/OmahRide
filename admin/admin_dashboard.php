<?php
session_start();

// Paths
$dbPath     = __DIR__ . '/../includes/db_connect.php';
$headerFile = __DIR__ . '/../includes/header.php';
$footerFile = __DIR__ . '/../includes/footer.php';
$cssFile    = __DIR__ . '/../public/css/admin_style.css';

// Include DB if ada
$dbAvailable = false;
if (file_exists($dbPath)) {
    require_once $dbPath;
    $dbAvailable = isset($conn) && $conn !== null;
} else {
    error_log("DB file not found: $dbPath");
}

// Pastikan hanya admin yang bisa akses
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit();
}

// Default values
$total_users = 0;
$total_drivers = 0;
$total_orders = 0;

// Ambil data statistik dengan aman, mendukung PDO atau MySQLi
if ($dbAvailable) {
    try {
        if ($conn instanceof PDO) {
            $stmt = $conn->prepare("SELECT COUNT(*) FROM users WHERE role = 'customer'");
            $stmt->execute();
            $total_users = (int) $stmt->fetchColumn();

            $stmt = $conn->prepare("SELECT COUNT(*) FROM users WHERE role = 'driver'");
            $stmt->execute();
            $total_drivers = (int) $stmt->fetchColumn();

            $stmt = $conn->prepare("SELECT COUNT(*) FROM orders");
            $stmt->execute();
            $total_orders = (int) $stmt->fetchColumn();
        } elseif (is_object($conn) && method_exists($conn, 'query')) { // likely mysqli
            $res = $conn->query("SELECT COUNT(*) AS total FROM users WHERE role='customer'");
            $row = $res ? $res->fetch_assoc() : null;
            $total_users = $row ? (int)$row['total'] : 0;

            $res = $conn->query("SELECT COUNT(*) AS total FROM users WHERE role='driver'");
            $row = $res ? $res->fetch_assoc() : null;
            $total_drivers = $row ? (int)$row['total'] : 0;

            $res = $conn->query("SELECT COUNT(*) AS total FROM orders");
            $row = $res ? $res->fetch_assoc() : null;
            $total_orders = $row ? (int)$row['total'] : 0;
        } else {
            error_log("Unknown DB connection type in admin_dashboard.php");
        }
    } catch (Exception $e) {
        error_log("DB error in admin_dashboard.php: " . $e->getMessage());
    }
} else {
    // jika DB tidak tersedia, biarkan halaman tampil dengan nilai nol dan pesan log
    error_log("Database unavailable for admin dashboard.");
}

// Helper untuk link CSS relatif
$cssHref = file_exists($cssFile) ? '../public/css/admin_style.css' : '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Dashboard Admin</title>
    <?php if ($cssHref): ?>
        <link rel="stylesheet" href="<?php echo htmlspecialchars($cssHref); ?>">
    <?php endif; ?>
    <style>
        /* Fallback minimal styling jika admin_style.css tidak ada */
        .container { max-width: 1100px; margin: 24px auto; padding: 18px; box-sizing: border-box; }
        .dashboard { display:flex; gap:16px; flex-wrap:wrap; }
        .card { flex:1 1 220px; background:#fff; border-radius:8px; padding:18px; box-shadow:0 6px 18px rgba(0,0,0,0.06); }
        .card h3 { margin:0 0 8px; color:#d63384; } /* pink accent */
        .card p { font-size:1.6rem; margin:0; font-weight:700; color:#333; }
    </style>
</head>
<body>
    <?php
    if (file_exists($headerFile)) {
        include_once $headerFile;
    } else {
        echo '<header><nav style="text-align:center;padding:12px;"><a href="../index.php">Home</a> | <a href="../login.php">Login</a></nav></header>';
    }
    ?>

    <div class="container">
        <h1>Selamat Datang, Admin!</h1>
        <div class="dashboard" role="region" aria-label="Statistik dashboard">
            <div class="card">
                <h3>Total Pengguna</h3>
                <p><?php echo htmlspecialchars($total_users); ?></p>
            </div>
            <div class="card">
                <h3>Total Driver</h3>
                <p><?php echo htmlspecialchars($total_drivers); ?></p>
            </div>
            <div class="card">
                <h3>Total Order</h3>
                <p><?php echo htmlspecialchars($total_orders); ?></p>
            </div>
        </div>
    </div>

    <?php
    if (file_exists($footerFile)) {
        include_once $footerFile;
    } else {
        echo '<footer style="text-align:center;padding:16px;"><p>&copy; '.date('Y').' Ojek Online</p></footer>';
    }
    ?>
</body>
</html>
