<?php
include '../includes/header.php';
include '../functions/user_functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    if (!empty($email)) {
        sendResetPasswordEmail($email); // Fungsi ini sudah handle redirect & session
        exit();
    } else {
        $_SESSION['error'] = "Email wajib diisi!";
        header('Location: forgot-password.php');
        exit();
    }
}
?>

<div class="container">
    <h2>Lupa Password</h2>

    <?php if(isset($_SESSION['success'])): ?>
        <div class="alert alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
    <?php endif; ?>

    <?php if(isset($_SESSION['error'])): ?>
        <div class="alert alert-danger"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <label>Email:</label>
        <input type="email" name="email" required>
        <button type="submit">Kirim Link Reset Password</button>
    </form>
</div>

<?php include '../includes/footer.php'; ?>
