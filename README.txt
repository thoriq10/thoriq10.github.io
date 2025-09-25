
Aplikasi Pencapaian Karyawan (PHP + MySQL)
-----------------------------------------

Isi paket:
- index.php        -> Tampilan utama (tabel + grafik)
- koneksi.php      -> Koneksi database
- notifikasi.php   -> Script notifikasi email (menggunakan PHPMailer)
- db_karyawan.sql  -> SQL untuk membuat database + data contoh
- README.txt       -> file ini

Cara pakai (lokal dengan XAMPP / LAMP):
1. Ekstrak folder ini di htdocs (XAMPP) atau di folder web server Anda.
2. Import file db_karyawan.sql ke MySQL (phpMyAdmin atau mysql cli):
   - phpMyAdmin: buka Import -> pilih file db_karyawan.sql -> Go
   - atau: mysql -u root -p < db_karyawan.sql
3. Sesuaikan kredensial di koneksi.php bila perlu.
4. Buka browser ke http://localhost/pencapaian_karyawan/index.php

Notifikasi email:
- notifikasi.php menggunakan PHPMailer. Untuk menggunakannya:
  a. Install composer (jika belum): https://getcomposer.org/
  b. Jalankan di folder project: composer require phpmailer/phpmailer
  c. Edit notifikasi.php: ganti username/password dan alamat tujuan.
  d. Jalankan: php notifikasi.php  (atau buat cron job jika ingin otomatis)

Catatan:
- Grafik memakai Chart.js via CDN.
- Jika butuh SMS, gunakan layanan pihak ketiga (Twilio, etc.) dan panggil API di notifikasi.php.
- Untuk keamanan produksi: jangan simpan password email di file; gunakan environment variables.
