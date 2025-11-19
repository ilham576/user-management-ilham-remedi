<?php
session_start();
include '../includes/header.php';
include '../functions/user_functions.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}

$user_id = $_SESSION['user_id'];

if (!isset($_GET['id'])) {
    header('Location: dashboard.php');
    exit();
}

$news_id = $_GET['id'];
$news = getNewsById($news_id, $user_id);

if (!$news) {
    $_SESSION['error'] = "Berita tidak ditemukan!";
    header('Location: dashboard.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_news'])) {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $status = $_POST['status'];

    if (updateNews($news_id, $title, $content, $status)) {
        $_SESSION['success'] = "Berita berhasil diperbarui!";
        header('Location: dashboard.php');
        exit();
    } else {
        $_SESSION['error'] = "Gagal memperbarui berita.";
    }
}
?>

<div class="container">
    <h2>Edit Berita</h2>
    <form action="" method="POST">
        <label>Judul Berita:</label>
        <input type="text" name="title" value="<?php echo htmlspecialchars($news['title']); ?>" required>
        <label>Konten Berita:</label>
        <textarea name="content" rows="5" required><?php echo htmlspecialchars($news['content']); ?></textarea>
        <label>Status Berita:</label>
        <select name="status" required>
            <option value="DRAFT" <?php echo $news['status']=='DRAFT'?'selected':''; ?>>DRAFT</option>
            <option value="PUBLISHED" <?php echo $news['status']=='PUBLISHED'?'selected':''; ?>>PUBLISHED</option>
            <option value="ARCHIVED" <?php echo $news['status']=='ARCHIVED'?'selected':''; ?>>ARCHIVED</option>
        </select>
        <button type="submit" name="update_news">Perbarui Berita</button>
    </form>
</div>

<?php include '../includes/footer.php'; ?>
