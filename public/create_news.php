<?php
session_start();
include '../includes/header.php';
include '../functions/user_functions.php';

// Redirect jika belum login
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['create_news'])) {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $status = $_POST['status'];
    $user_id = $_SESSION['user_id'];

    if (createNews($user_id, $title, $content, $status)) {
        $_SESSION['success'] = "Berita berhasil dibuat!";
        header('Location: dashboard.php');
        exit();
    } else {
        $_SESSION['error'] = "Terjadi kesalahan saat membuat berita.";
    }
}
?>

<div class="container">
    <h2>Tambah Berita Baru</h2>

    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
    <?php endif; ?>
    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
    <?php endif; ?>

    <form action="" method="POST">
        <label>Judul Berita:</label>
        <input type="text" name="title" required>
        <label>Konten Berita:</label>
        <textarea name="content" rows="5" required></textarea>
        <label>Status Berita:</label>
        <select name="status" required>
            <option value="DRAFT">DRAFT</option>
            <option value="PUBLISHED">PUBLISHED</option>
            <option value="ARCHIVED">ARCHIVED</option>
        </select>
        <button type="submit" name="create_news">Buat Berita</button>
    </form>
</div>

<?php include '../includes/footer.php'; ?>
