<?php
// Pastikan path ini benar
require '../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Fungsi untuk mengirim email
function sendEmail($to, $subject, $message) {
    $mail = new PHPMailer(true);  // Buat instance PHPMailer

    try {
        // Konfigurasi server SMTP
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';  // Host SMTP
        $mail->SMTPAuth = true;
        $mail->Username = 'greadiak@gmail.com';  // Ganti dengan email Anda
        $mail->Password = 'ipgj xukj ovku fwbo';  // Ganti dengan password email Anda
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        // Pengaturan pengirim dan penerima
        $mail->setFrom('your-email@gmail.com', 'Web Berita Kampus');
        $mail->addAddress($to);  // Alamat email penerima

        // Isi email
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = $message;

        // Kirim email
        if ($mail->send()) {
            return true;
        } else {
            return false;
        }
    } catch (Exception $e) {
        // Menampilkan error jika pengiriman email gagal
        echo "Error saat mengirim email: {$mail->ErrorInfo}";
        return false;
    }
}
