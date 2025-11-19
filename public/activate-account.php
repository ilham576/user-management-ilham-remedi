<?php
session_start();
include '../config/database.php'; // Pastikan koneksi database sudah benar

// Cek apakah ada token dalam URL
if (isset($_GET['token'])) {
    $token = $_GET['token'];

    // Verifikasi token aktivasi di database
    $stmt = $pdo->prepare("SELECT * FROM users WHERE activation_token = ?");
    $stmt->execute([$token]);
    $user = $stmt->fetch();

    if ($user) {
        // Token valid, aktifkan akun dan hapus token
        $stmt = $pdo->prepare("UPDATE users SET status = 'ACTIVE', activation_token = NULL WHERE id = ?");
        $stmt->execute([$user['id']]);

        // Set pesan sukses
        $_SESSION['success'] = "Akun Anda berhasil diaktifkan! Silakan login.";

        // Redirect ke halaman login
        header('Location: ../public/index.php'); // Redirect ke halaman login
        exit;
    } else {
        // Jika token tidak valid atau sudah kedaluwarsa
        $_SESSION['error'] = "Token tidak valid atau sudah kedaluwarsa.";
        header('Location: ../public/index.php');  // Redirect ke halaman login
        exit;
    }
} else {
    // Jika tidak ada token dalam URL
    $_SESSION['error'] = "Token aktivasi tidak ditemukan.";
    header('Location: ../public/index.php');  // Redirect ke halaman login
    exit;
}
?>
