<?php
// notifikasi.php
// Jalankan dari command line: php notifikasi.php
// Sebelum pakai, install PHPMailer: composer require phpmailer/phpmailer
include 'koneksi.php';
require 'vendor/autoload.php'; // pastikan composer install

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$q = "SELECT *, (output/target)*100 AS persen FROM karyawan WHERE (output/target)*100 <= 50";
$res = mysqli_query($conn, $q);

if (!$res) {
    echo "Query error: " . mysqli_error($conn) . PHP_EOL;
    exit;
}

$found = false;
while ($r = mysqli_fetch_assoc($res)) {
    $found = true;
    $nama = $r['nama'];
    $persen = round($r['persen'],2);

    // Setup PHPMailer
    $mail = new PHPMailer(true);
    try {
        // SMTP config - Ganti dengan kredensial Anda
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'emailanda@gmail.com'; // ganti
        $mail->Password = 'password-aplikasi';   // ganti dengan app password atau secret
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        $mail->setFrom('emailanda@gmail.com', 'Admin Produksi');
        $mail->addAddress('penerima@example.com'); // ganti tujuan atau ambil dari DB jika ada
        $mail->Subject = 'Notifikasi Pencapaian Rendah: ' . $nama;
        $mail->Body = "Karyawan {$nama} hanya mencapai {$persen}% dari target.";

        $mail->send();
        echo "Terkirim notifikasi untuk {$nama}" . PHP_EOL;
    } catch (Exception $e) {
        echo "Gagal kirim untuk {$nama}. Error: " . $mail->ErrorInfo . PHP_EOL;
    }
}

if (!$found) {
    echo "Tidak ada karyawan dengan pencapaian ≤50%." . PHP_EOL;
}
