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

// Ambil data pengguna
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

// Proses update profil
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_profile'])) {
    $full_name = $_POST['full_name'];
    $bio = $_POST['bio'];

    // Menangani foto profil
    $profile_picture = $user['profile_picture']; // Defaultnya menggunakan foto lama
    if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] == 0) {
        // Upload foto baru jika ada
        $image_name = $_FILES['profile_picture']['name'];
        $image_tmp = $_FILES['profile_picture']['tmp_name'];
        $image_ext = pathinfo($image_name, PATHINFO_EXTENSION);
        $new_image_name = "profile_" . time() . "." . $image_ext;
        $image_path = "../assets/images/" . $new_image_name;

        // Pindahkan file gambar ke folder yang sesuai
        move_uploaded_file($image_tmp, $image_path);

        $profile_picture = $new_image_name;
    }

    // Update profil di database
    $stmt = $pdo->prepare("UPDATE users SET full_name = ?, bio = ?, profile_picture = ? WHERE id = ?");
    $stmt->execute([$full_name, $bio, $profile_picture, $user_id]);

    $_SESSION['success'] = "Profil berhasil diperbarui!";
    header('Location: dashboard.php');
    exit;
}
?>

<div class="container">
    <h2>Perbarui Profil</h2>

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

    <!-- Form Update Profil -->
    <form action="update_profile.php" method="POST" enctype="multipart/form-data">
        <label for="full_name">Nama Lengkap:</label>
        <input type="text" id="full_name" name="full_name" value="<?php echo htmlspecialchars($user['full_name']); ?>" required>

        <label for="bio">Bio:</label>
        <textarea id="bio" name="bio" rows="5" required><?php echo htmlspecialchars($user['bio']); ?></textarea>

        <label for="profile_picture">Foto Profil:</label>
        <input type="file" id="profile_picture" name="profile_picture">

        <button type="submit" name="update_profile">Perbarui Profil</button>
    </form>
</div>

<?php include '../includes/footer.php'; ?>
