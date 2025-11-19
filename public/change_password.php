<?php
session_start();
include '../includes/header.php';
include '../functions/user_functions.php';

// Cek apakah pengguna sudah login
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// Proses update password
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['change_password'])) {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    // Verifikasi password lama
    $stmt = $pdo->prepare("SELECT password FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch();

    if (password_verify($current_password, $user['password'])) {
        if ($new_password === $confirm_password) {
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
            $stmt->execute([$hashed_password, $user_id]);

            $_SESSION['success'] = "Password berhasil diperbarui!";
            header('Location: dashboard.php');
            exit;
        } else {
            $_SESSION['error'] = "Password baru dan konfirmasi password tidak cocok.";
        }
    } else {
        $_SESSION['error'] = "Password lama tidak valid.";
    }
}
?>

<div class="container">
    <h2>Ubah Password</h2>

    <!-- Form Ubah Password -->
    <form action="change_password.php" method="POST">
        <label for="current_password">Password Lama:</label>
        <input type="password" id="current_password" name="current_password" required>

        <label for="new_password">Password Baru:</label>
        <input type="password" id="new_password" name="new_password" required>

        <label for="confirm_password">Konfirmasi Password Baru:</label>
        <input type="password" id="confirm_password" name="confirm_password" required>

        <button type="submit" name="change_password">Ubah Password</button>
    </form>
</div>

<?php include '../includes/footer.php'; ?>
