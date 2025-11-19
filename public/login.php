<?php
session_start();
include '../config/database.php'; // Pastikan koneksi ke database sudah benar

// Cek jika form login telah disubmit
if (isset($_POST['login'])) {
    // Ambil email dan password dari form
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Cek apakah email ada di database
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        // Cek apakah akun aktif
        if ($user['status'] == 'ACTIVE') {
            // Simpan data pengguna dalam session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_email'] = $user['email'];

            // Redirect ke Dashboard setelah login berhasil
            header('Location: dashboard.php');
            exit;
        } else {
            // Jika akun belum aktif
            $_SESSION['error'] = "Akun Anda belum aktif. Silakan cek email untuk aktivasi.";
            header('Location: index.php');
            exit;
        }
    } else {
        // Jika email atau password salah
        $_SESSION['error'] = "Email atau password salah.";
        header('Location: index.php');
        exit;
    }
}
?>
