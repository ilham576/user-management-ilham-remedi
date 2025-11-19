<?php
session_start();
include '../config/database.php'; // Pastikan file database.php sudah ada dan terhubung
require '../scripts/send_email.php'; // Include file untuk mengirim email (PHPMailer)

// Cek apakah ada form yang dikirim untuk registrasi
if (isset($_POST['register'])) {
    // Ambil email dan password dari form registrasi
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Panggil fungsi registrasi
    registerUser($email, $password);
}

// Fungsi untuk registrasi pengguna
function registerUser($email, $password) {
    global $pdo;

    // Cek apakah email sudah terdaftar
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user) {
        // Jika email sudah terdaftar, kirimkan pesan error
        $_SESSION['error'] = "Email sudah terdaftar!";
        header('Location: ../public/register.php');
        exit;
    }

    // Enkripsi password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $activationToken = bin2hex(random_bytes(50)); // Token aktivasi unik

    // Masukkan data ke dalam tabel users (status 'PENDING' menunggu aktivasi)
    $stmt = $pdo->prepare("INSERT INTO users (email, password, activation_token, status) VALUES (?, ?, ?, 'PENDING')");
    $stmt->execute([$email, $hashedPassword, $activationToken]);

    // Kirim email aktivasi ke pengguna
    sendActivationEmail($email, $activationToken); // Memanggil fungsi dari send_email.php

    // Redirect setelah berhasil registrasi
    $_SESSION['success'] = "Registrasi berhasil! Silakan cek email Anda untuk aktivasi akun.";
    header('Location: ../public/register.php'); // Redirect kembali ke halaman registrasi
    exit;
}

// Fungsi untuk mengirimkan email aktivasi
function sendActivationEmail($email, $activationToken) {
    // Buat link aktivasi
    $activationLink = "http://localhost/USER-MANAGEMENT/public/activate-account.php?token=$activationToken";

    // Kirim email
    $message = "Klik link berikut untuk mengaktifkan akun Anda: <a href=\"$activationLink\">Aktifkan Akun</a>";
    sendEmail($email, "Aktivasi Akun Berita Kampus", $message); // Memanggil fungsi dari send_email.php
}
// ------------------ Reset Password ------------------ //
function sendResetPasswordEmail($email) {
    global $pdo;

    // Cek email di DB
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if (!$user) {
        $_SESSION['error'] = "Email tidak terdaftar!";
        header('Location: ../public/forgot-password.php');
        exit;
    }

    // Generate token & expiry 1 jam
    $resetToken = bin2hex(random_bytes(32));
    $resetTokenExpiry = date('Y-m-d H:i:s', strtotime('+1 hour'));

    // Update DB
    $stmt2 = $pdo->prepare("UPDATE users SET reset_token = ?, reset_token_expiry = ? WHERE email = ?");
    $stmt2->execute([$resetToken, $resetTokenExpiry, $email]);

    // Kirim email
    $resetLink = "http://localhost/USER-MANAGEMENT/public/reset-password.php?token=$resetToken";
    sendEmail($email, "Reset Password - Web Berita Kampus", 
        "Klik link berikut untuk reset password Anda: <a href='$resetLink'>Reset Password</a>");

    $_SESSION['success'] = "Link reset password telah dikirim ke email Anda!";
    header('Location: ../public/forgot-password.php');
    exit;
}

function resetPassword($token, $newPassword) {
    global $pdo;

    $stmt = $pdo->prepare("SELECT * FROM users WHERE reset_token = ?");
    $stmt->execute([$token]);
    $user = $stmt->fetch();

    if (!$user || strtotime($user['reset_token_expiry']) < time()) {
        $_SESSION['error'] = "Token tidak valid atau telah kedaluwarsa!";
        header('Location: ../public/forgot-password.php');
        exit;
    }

    $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

    $stmt2 = $pdo->prepare("UPDATE users SET password = ?, reset_token = NULL, reset_token_expiry = NULL WHERE id = ?");
    $stmt2->execute([$hashedPassword, $user['id']]);

    $_SESSION['success'] = "Password berhasil diubah. Silakan login!";
    header('Location: ../public/index.php');
    exit;
}

// Fungsi membuat berita baru
function createNews($user_id, $title, $content, $status) {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO news (user_id, title, content, status) VALUES (?, ?, ?, ?)");
    return $stmt->execute([$user_id, $title, $content, $status]);
}

// Fungsi mengambil berita milik user
function getNewsByUser($user_id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM news WHERE user_id = ? ORDER BY id DESC");
    $stmt->execute([$user_id]);
    return $stmt->fetchAll();
}

// Fungsi mengambil satu berita
function getNewsById($news_id, $user_id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM news WHERE id = ? AND user_id = ?");
    $stmt->execute([$news_id, $user_id]);
    return $stmt->fetch();
}

// Fungsi update berita
function updateNews($news_id, $title, $content, $status) {
    global $pdo;
    $stmt = $pdo->prepare("UPDATE news SET title = ?, content = ?, status = ? WHERE id = ?");
    return $stmt->execute([$title, $content, $status, $news_id]);
}

// Fungsi hapus berita
function deleteNews($news_id, $user_id) {
    global $pdo;
    $stmt = $pdo->prepare("DELETE FROM news WHERE id = ? AND user_id = ?");
    return $stmt->execute([$news_id, $user_id]);
}
?>