-- Database dan tabel untuk aplikasi Pencapaian Karyawan
CREATE DATABASE IF NOT EXISTS db_karyawan;
USE db_karyawan;

CREATE TABLE IF NOT EXISTS karyawan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    target INT NOT NULL DEFAULT 1000000,
    output INT NOT NULL DEFAULT 0
);

-- Data contoh
INSERT INTO karyawan (nama, target, output) VALUES
('Abdul', 1000000, 960000),
('Budi', 1000000, 420000),
('Beni', 1000000, 1000000),
('Rian', 1000000, 950000),
('Romi', 1000000, 1500000),
('Farhan', 1000000, 550000),
('Krisna', 1000000, 953000),
('Fajar', 1000000, 1053000),
('Heri', 1000000, 876300),
('Nopri', 1000000, 300000),
('Dermawan', 1000000, 989000);
