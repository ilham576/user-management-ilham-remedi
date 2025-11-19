<?php
session_start();
include '../includes/header.php'; // Pastikan header.php sudah ada
?>

<div class="container">
    <h2>Login</h2>

    <!-- Menampilkan pesan sukses jika ada -->
    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success">
            <?php echo $_SESSION['success']; ?>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <!-- Menampilkan pesan error jika ada -->
    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger">
            <?php echo $_SESSION['error']; ?>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <!-- Form Login -->
    <form action="login.php" method="POST">
        <label for="email">Email:</label>
        <input type="email" id="email" name="email" placeholder="Masukkan email" required>

        <label for="password">Password:</label>
        <input type="password" id="password" name="password" placeholder="Masukkan password" required>

        <button type="submit" name="login">Login</button>
    </form>

    <br>

    <!-- Tautan untuk daftar akun -->
    <p>Belum punya akun? <a href="register.php">Daftar di sini</a></p>

    <!-- Link untuk reset password -->
    <p><a href="reset-password.php">Lupa password?</a></p>
</div>

<?php include '../includes/footer.php'; ?>
