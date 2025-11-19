<?php
// Konfigurasi koneksi database
$host = 'localhost';
$dbname = 'berita_kampus'; // Ganti dengan nama database Anda
$username = 'root'; // Default untuk XAMPP
$password = ''; // Default untuk XAMPP (kosong)

try {
    // Membuat koneksi ke database
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Koneksi gagal: " . $e->getMessage());
}
?>
