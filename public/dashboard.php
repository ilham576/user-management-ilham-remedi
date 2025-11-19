<?php
// Cek apakah sesi sudah dimulai
if (session_status() == PHP_SESSION_NONE) {
    session_start(); // Mulai sesi hanya jika belum dimulai
}

include '../includes/header.php';
include '../functions/user_functions.php';

// Cek apakah pengguna sudah login
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');  // Arahkan ke login jika belum login
    exit;
}

$user_id = $_SESSION['user_id'];

// Ambil data pengguna
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

// Ambil berita-berita yang diposting oleh pengguna
$stmt = $pdo->prepare("SELECT * FROM news WHERE user_id = ?");
$stmt->execute([$user_id]);
$news = $stmt->fetchAll();
?>

<div class="container">
    <h2>Dashboard Pengguna</h2>

    <!-- Profil Pengguna -->
    <div class="profile">
        <h3>Profil Pengguna</h3>
        <p><strong>Nama:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
        <p><strong>Status:</strong> <?php echo $user['status']; ?></p>
        <!-- Hapus bagian "Ubah Profil" -->
        <a href="change_password.php">Ubah Password</a>
    </div>

    <!-- Daftar Berita -->
    <div class="news">
        <h3>Berita Anda</h3>
        <a href="create_news.php">Buat Berita Baru</a>
        <table>
            <thead>
                <tr>
                    <th>Judul</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($news as $article): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($article['title']); ?></td>
                        <td><?php echo $article['status']; ?></td>
                        <td>
                            <a href="edit_news.php?id=<?php echo $article['id']; ?>">Edit</a> |
                            <a href="delete_news.php?id=<?php echo $article['id']; ?>" onclick="return confirm('Yakin ingin menghapus berita ini?')">Hapus</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
