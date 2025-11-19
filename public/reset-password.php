<?php
include '../includes/header.php';
include '../functions/user_functions.php';

// Cek token
if (!isset($_GET['token']) || empty($_GET['token'])) {
    // Token tidak ada → redirect ke forgot-password
    $_SESSION['error'] = "Token tidak ditemukan! Silakan minta link reset password baru.";
    header('Location: forgot-password.php');
    exit();
}

$token = $_GET['token'];

$stmt = $pdo->prepare("SELECT * FROM users WHERE reset_token = ?");
$stmt->execute([$token]);
$user = $stmt->fetch();

if (!$user || strtotime($user['reset_token_expiry']) < time()) {
    $_SESSION['error'] = "Token reset password tidak valid atau telah kedaluwarsa.";
    header('Location: forgot-password.php');
    exit();
}

// Proses form submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if ($new_password === $confirm_password) {
        resetPassword($token, $new_password); // Fungsi ini sudah handle redirect
        exit();
    } else {
        $_SESSION['error'] = "Password baru dan konfirmasi tidak cocok.";
        header('Location: reset-password.php?token=' . $token);
        exit();
    }
}
?>

<div class="container">
    <h2>Reset Password</h2>

    <?php if(isset($_SESSION['success'])): ?>
        <div class="alert alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
    <?php endif; ?>

    <?php if(isset($_SESSION['error'])): ?>
        <div class="alert alert-danger"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <label>New Password</label>
        <input type="password" name="new_password" required>
        <label>Confirm Password</label>
        <input type="password" name="confirm_password" required>
        <button type="submit">Reset Password</button>
    </form>
</div>

<?php include '../includes/footer.php'; ?>
