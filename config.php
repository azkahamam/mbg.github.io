<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'mbg_desa';

$conn = mysqli_connect($host, $user, $pass);

if (!$conn) {
    die("Koneksi ke server gagal: " . mysqli_connect_error());
}

// Cek apakah database ada, jika tidak maka buat
$db_check = mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS $db");
mysqli_select_db($conn, $db);

// Buat tabel jika belum ada
$tableWarga = "CREATE TABLE IF NOT EXISTS warga (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nik VARCHAR(16) UNIQUE NOT NULL,
    nama VARCHAR(100) NOT NULL,
    rt VARCHAR(3),
    rw VARCHAR(3),
    alamat TEXT,
    kategori ENUM('Ibu Hamil', 'Balita') NOT NULL
)";
mysqli_query($conn, $tableWarga);

// Tambah kolom kategori jika belum ada (untuk database yang sudah terlanjur dibuat)
mysqli_query($conn, "ALTER TABLE warga ADD COLUMN IF NOT EXISTS kategori ENUM('Ibu Hamil', 'Balita') NOT NULL AFTER nama");

$tablePengambilan = "CREATE TABLE IF NOT EXISTS pengambilan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    warga_id INT NOT NULL,
    tanggal DATE NOT NULL,
    waktu_ambil TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('sudah', 'belum') DEFAULT 'sudah',
    keterangan TEXT,
    FOREIGN KEY (warga_id) REFERENCES warga(id) ON DELETE CASCADE
)";
mysqli_query($conn, $tablePengambilan);
?>
