<?php
session_start();
require_once __DIR__ . '/../includes/db_connect.php';

// Pastikan admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

// Harusnya hapus lewat POST + CSRF. Jika masih pakai GET, validasi ketat.
$id = isset($_REQUEST['id']) ? $_REQUEST['id'] : null;
if ($id === null || !ctype_digit((string)$id)) {
    header("Location: manage_users.php?msg=invalid_id");
    exit;
}
$user_id_to_delete = (int)$id;

try {
    // Cek apakah user ada dan ambil role
    $sql_check_role = "SELECT role FROM users WHERE id = ?";
    $stmt_check_role = $conn->prepare($sql_check_role);
    $stmt_check_role->execute([$user_id_to_delete]);
    $user_role_to_delete = $stmt_check_role->fetchColumn();

    if ($user_role_to_delete === false) {
        // Tidak ditemukan
        header("Location: manage_users.php?msg=user_not_found");
        exit;
    }

    if ($user_role_to_delete === 'customer' || $user_role_to_delete === 'driver') {
        // Hapus user dan cek rowCount untuk memastikan berhasil
        $sql_delete = "DELETE FROM users WHERE id = ?";
        $stmt_delete = $conn->prepare($sql_delete);
        $stmt_delete->execute([$user_id_to_delete]);

        $deleted = $stmt_delete->rowCount();
        if ($deleted > 0) {
            header("Location: manage_users.php?msg=deleted");
            exit;
        } else {
            // Gagal hapus walau ada record (jarang)
            error_log("Failed to delete user id=$user_id_to_delete");
            header("Location: manage_users.php?msg=delete_failed");
            exit;
        }
    } else {
        // Cegah hapus admin melalui halaman ini
        header("Location: manage_users.php?msg=cannot_delete_admin");
        exit;
    }
} catch (PDOException $e) {
    // Jangan echo error ke user — hanya log
    error_log("DB error in delete_user.php: " . $e->getMessage());
    header("Location: manage_users.php?msg=db_error");
    exit;
}
?>