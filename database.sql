-- Database untuk Sistem Informasi Geografis Desa
CREATE DATABASE IF NOT EXISTS sig_desa CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sig_desa;

-- Tabel Admin
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Kategori Fasilitas
CREATE TABLE IF NOT EXISTS kategori_fasilitas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(100) NOT NULL,
    icon VARCHAR(50),
    warna VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Kondisi Fasilitas
CREATE TABLE IF NOT EXISTS kondisi_fasilitas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_kondisi VARCHAR(50) NOT NULL,
    warna VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Infrastruktur/Fasilitas
CREATE TABLE IF NOT EXISTS infrastruktur (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(200) NOT NULL,
    kategori_id INT NOT NULL,
    kondisi_id INT NOT NULL,
    latitude DECIMAL(10, 8) NOT NULL,
    longitude DECIMAL(11, 8) NOT NULL,
    deskripsi TEXT,
    foto VARCHAR(255),
    pengelola VARCHAR(100),
    alamat TEXT,
    tahun_dibangun YEAR,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (kategori_id) REFERENCES kategori_fasilitas(id),
    FOREIGN KEY (kondisi_id) REFERENCES kondisi_fasilitas(id)
);

-- Tabel Layer
CREATE TABLE IF NOT EXISTS layers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_layer VARCHAR(100) NOT NULL,
    tipe VARCHAR(50) NOT NULL, -- 'road', 'bridge', 'facility', 'social', 'plan'
    visible BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Riwayat Pembaruan
CREATE TABLE IF NOT EXISTS riwayat_pembaruan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    infrastruktur_id INT NOT NULL,
    admin_id INT,
    perubahan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (infrastruktur_id) REFERENCES infrastruktur(id),
    FOREIGN KEY (admin_id) REFERENCES admins(id)
);

-- Insert Data Default
INSERT INTO admins (username, password, nama_lengkap, email) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', 'admin@desa.local');
-- Password default: password

INSERT INTO kategori_fasilitas (nama_kategori, icon, warna) VALUES
('Jalan Desa', 'road', '#FF6B6B'),
('Jembatan', 'bridge', '#4ECDC4'),
('Pendidikan', 'school', '#45B7D1'),
('Ibadah', 'mosque', '#96CEB4'),
('Kesehatan', 'hospital', '#FFEAA7'),
('Fasilitas Sosial', 'community', '#DDA0DD'),
('Fasilitas Ekonomi', 'shop', '#FFA07A'),
('Rencana Pembangunan', 'plan', '#98D8C8');

INSERT INTO kondisi_fasilitas (nama_kondisi, warna) VALUES
('Baik', '#2ECC71'),
('Rusak Ringan', '#F39C12'),
('Rusak Berat', '#E74C3C'),
('Butuh Perbaikan', '#3498DB');

INSERT INTO layers (nama_layer, tipe, visible) VALUES
('Layer Jalan Desa', 'road', TRUE),
('Layer Jembatan', 'bridge', TRUE),
('Layer Fasilitas Umum', 'facility', TRUE),
('Layer Fasilitas Sosial & Ekonomi', 'social', TRUE),
('Layer Rencana Pembangunan', 'plan', TRUE);

-- Insert Sample Data
INSERT INTO infrastruktur (nama, kategori_id, kondisi_id, latitude, longitude, deskripsi, pengelola, alamat) VALUES
('Jalan Raya Desa', 1, 1, -6.72083, 110.62139, 'Jalan utama desa dengan kondisi baik', 'Desa', 'Jalan Raya Kedungmutih'),
('Jembatan Kali Sari', 2, 2, -6.72100, 110.62150, 'Jembatan penghubung antar dusun, perlu perbaikan', 'Dinas PUPR', 'Dusun Krajan'),
('SDN 1 Kedungmutih', 3, 1, -6.72200, 110.62000, 'Sekolah Dasar Negeri dengan 6 ruang kelas', 'Dinas Pendidikan', 'Dusun Krajan'),
('Masjid Al-Ikhlas', 4, 1, -6.71900, 110.62200, 'Masjid utama desa dengan kapasitas 500 jamaah', 'Takmir Masjid', 'Dusun Krajan'),
('Puskesmas Pembantu', 5, 1, -6.72300, 110.62100, 'Fasilitas kesehatan tingkat desa', 'Dinas Kesehatan', 'Dusun Krajan'),
('Pasar Desa', 7, 1, -6.72000, 110.62050, 'Pasar tradisional desa', 'BUMDes', 'Dusun Krajan'),
('Rencana Pembangunan Jalan Baru', 8, 3, -6.72400, 110.62250, 'Rencana pembangunan jalan baru tahun 2024', 'Desa', 'Dusun Ngemplak');

