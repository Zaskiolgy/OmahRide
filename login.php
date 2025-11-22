<?php
session_start();
require_once 'includes/db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $login_input = $_POST['login_input'];
    $password = $_POST['password'];

    // Query untuk mencari pengguna berdasarkan username, email, atau phone_number
    $sql = "SELECT id, password, role, username FROM users WHERE username = ? OR email = ? OR phone_number = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$login_input, $login_input, $login_input]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];

        switch ($user['role']) {
            case 'admin':
                header("Location: admin/manage_users.php");
                break;
            case 'customer':
                header("Location: customer/customer_dashboard.php");
                break;
            case 'driver':
                header("Location: driver/driver_dashboard.php");
                break;
        }
        exit;
    } else {
        $error_message = "Username, email, atau nomor telepon salah, atau password tidak cocok.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Login</title>
    <link rel="stylesheet" href="public/css/style.css">
</head>
<body>
    <div class="container form-container">
        <h2>Login</h2>
        <?php if (isset($error_message)): ?>
            <p class="error"><?php echo htmlspecialchars($error_message); ?></p>
        <?php endif; ?>
        <form action="login.php" method="POST">
            <label for="login_input">Username / Email / No. Telepon:</label>
            <input type="text" id="login_input" name="login_input" required>
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>
            <button type="submit">Login</button>
        </form>
        <p class="link-text">Belum punya akun? <a href="register.php">Daftar di sini</a></p>
    </div>
</body>
</html>