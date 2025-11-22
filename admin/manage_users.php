<?php
session_start();
require_once '../includes/db_connect.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

// Query untuk mengambil data semua pengguna kecuali yang memiliki peran 'admin'
$sql = "SELECT id, username, role, date_of_birth, city, phone_number, email FROM users WHERE role != 'admin'";
$stmt = $conn->query($sql);
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Admin - Kelola Pengguna</title>
    <link rel="stylesheet" href="../public/css/style.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>
    <div class="container">
        <h2>Dashboard Admin</h2>
        <h3>Kelola Pengguna</h3>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>Role</th>
                        <th>Tgl Lahir</th>
                        <th>Umur</th>
                        <th>Kota</th>
                        <th>No. Telepon</th>
                        <th>Email</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($user['id']); ?></td>
                        <td><?php echo htmlspecialchars($user['username']); ?></td>
                        <td><?php echo htmlspecialchars($user['role']); ?></td>
                        <td><?php echo htmlspecialchars($user['date_of_birth']); ?></td>
                        <td>
                            <?php
                            $birthDate = new DateTime($user['date_of_birth']);
                            $today = new DateTime('today');
                            $age = $birthDate->diff($today)->y;
                            echo $age;
                            ?>
                        </td>
                        <td><?php echo htmlspecialchars($user['city']); ?></td>
                        <td><?php echo htmlspecialchars($user['phone_number']); ?></td>
                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                        <td>
                            <a href="delete_user.php?id=<?php echo htmlspecialchars($user['id']); ?>" 
                               onclick="return confirm('Apakah Anda yakin ingin menghapus akun ini?');" 
                               class="button small secondary">Hapus</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php include '../includes/footer.php'; ?>
</body>
</html>