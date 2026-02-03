CREATE DATABASE IF NOT EXISTS mbg_desa;
USE mbg_desa;

CREATE TABLE IF NOT EXISTS warga (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nik VARCHAR(16) UNIQUE NOT NULL,
    nama VARCHAR(100) NOT NULL,
    rt VARCHAR(3),
    rw VARCHAR(3),
    alamat TEXT
);

CREATE TABLE IF NOT EXISTS pengambilan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    warga_id INT NOT NULL,
    tanggal DATE NOT NULL,
    waktu_ambil TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('sudah', 'belum') DEFAULT 'sudah',
    keterangan TEXT,
    FOREIGN KEY (warga_id) REFERENCES warga(id) ON DELETE CASCADE
);

-- Seed data for testing
INSERT INTO warga (nik, nama, rt, rw, alamat) VALUES
('3201010101010001', 'Budi Santoso', '001', '002', 'Jl. Merdeka No. 1'),
('3201010101010002', 'Siti Aminah', '001', '002', 'Jl. Merdeka No. 2'),
('3201010101010003', 'Agus Prayitno', '002', '002', 'Jl. Mawar No. 5');
