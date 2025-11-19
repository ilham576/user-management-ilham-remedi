<?php
session_start();
include '../functions/user_functions.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}

$user_id = $_SESSION['user_id'];

if (isset($_GET['id'])) {
    $news_id = $_GET['id'];

    if (deleteNews($news_id, $user_id)) {
        $_SESSION['success'] = "Berita berhasil dihapus!";
    } else {
        $_SESSION['error'] = "Gagal menghapus berita.";
    }
} else {
    $_SESSION['error'] = "Berita tidak ditemukan!";
}

header('Location: dashboard.php');
exit();
?>
