<?php
session_start();
include '../includes/header.php'; // Pastikan header.php sudah ada
?>

<div class="container">
    <h2>Registrasi Akun Baru</h2>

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

    <!-- Form Registrasi -->
    <form action="../functions/user_functions.php" method="POST">
        <label for="email">Email:</label>
        <input type="email" id="email" name="email" placeholder="Masukkan email" required>

        <label for="password">Password:</label>
        <input type="password" id="password" name="password" placeholder="Masukkan password" required>

        <button type="submit" name="register">Daftar</button>
    </form>
</div>

<?php include '../includes/footer.php'; // Pastikan footer.php sudah ada ?>
