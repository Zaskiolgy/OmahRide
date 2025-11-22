
<header>
    <nav>
        <?php if (isset($_SESSION['user_id'])): ?>
            <?php if ($_SESSION['role'] === 'customer'): ?>
                <a href="order_history.php">Riwayat</a>
                <a href="../profile.php">Profil</a>
                <a href="../logout.php">Logout</a>
            <?php elseif ($_SESSION['role'] === 'driver'): ?>
                <a href="../driver/driver_dashboard.php">Dashboard</a>
                <a href="../driver/order_history.php">Riwayat</a>
                <a href="../driver/earnings.php">Pendapatan</a>
                <a href="../profile.php">Profil</a>
                <a href="../logout.php">Logout</a>
            <?php elseif ($_SESSION['role'] === 'admin'): ?>
                <a href="../admin/manage_users.php">Kelola Pengguna</a>
                <a href="../admin/order_history.php">Riwayat Pesanan</a>
                <a href="../logout.php">Logout</a>
            <?php endif; ?>
        <?php else: ?>
            <a href="/login.php">Login</a>
            <a href="/register.php">Daftar</a>
        <?php endif; ?>
    </nav>
</header>