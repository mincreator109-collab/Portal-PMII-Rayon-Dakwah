CREATE DATABASE IF NOT EXISTS db_pmii_dakwah;
USE db_pmii_dakwah;

CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_lengkap VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(120) NOT NULL,
    password VARCHAR(255) NOT NULL,
    reset_token VARCHAR(255) DEFAULT NULL,
    reset_expires DATETIME DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS kader (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    nim VARCHAR(25) NOT NULL,
    jurusan VARCHAR(100) NOT NULL,
    angkatan INT NOT NULL,
    status ENUM('Anggota', 'Pengurus', 'Senior/Alumni') NOT NULL,
    jabatan VARCHAR(100) DEFAULT 'Kader',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS berita (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(200) NOT NULL,
    kategori VARCHAR(50) NOT NULL,
    gambar VARCHAR(255) DEFAULT NULL,
    isi TEXT NOT NULL,
    penulis VARCHAR(100) NOT NULL,
    tanggal DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Akun Admin Default: username 'dakwah_admin', password 'pmiidakwah2026'
INSERT INTO admins (nama_lengkap, username, email, password) VALUES
('Administrator Rayon Dakwah', 'dakwah_admin', 'mincreator109@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi')
ON DUPLICATE KEY UPDATE
    email = VALUES(email),
    password = VALUES(password);

INSERT INTO kader (nama, nim, jurusan, angkatan, status, jabatan) VALUES
('Ahmad Fauzan', '2111201001', 'Komunikasi dan Penyiaran Islam', 2021, 'Senior/Alumni', 'Ketua Rayon Demisioner'),
('Siti Nurhaliza', '2211202014', 'Bimbingan dan Konseling Islam', 2022, 'Pengurus', 'Ketua Rayon Dakwah'),
('Muhammad Rizky Pratama', '2311203022', 'Manajemen Dakwah', 2023, 'Pengurus', 'Sekretaris Rayon'),
('Nurul Aulia', '2411201045', 'Komunikasi dan Penyiaran Islam', 2024, 'Anggota', 'Kader Mapaba');

INSERT INTO berita (judul, kategori, gambar, isi, penulis, tanggal) VALUES
('Pelantikan Pengurus PMII Rayon Dakwah UINSI Samarinda Masa Khidmat 2026-2027', 'Organisasi', NULL, 'Pengurus Pergerakan Mahasiswa Islam Indonesia (PMII) Rayon Dakwah Komisariat UINSI Samarinda resmi dilantik dengan semangat penguatan tradisi intelektual dan dakwah kultural di lingkungan kampus.\n\nKegiatan ini dihadiri jajaran pengurus cabang, senior serta alumni Rayon Dakwah lintas angkatan, dan perwakilan organisasi mahasiswa di Fakultas Ushuluddin, Adab, dan Dakwah.', 'Biro Media & Pers', '2026-11-15'),
('Sekolah Jurnalistik dan Literasi Media Bagi Kader Baru', 'Kaderisasi', NULL, 'Bidang Kaderisasi Rayon Dakwah menyelenggarakan pelatihan penulisan esai, liputan kegiatan, serta manajemen konten media sosial bagi kader angkatan baru.\n\nForum ini dirancang agar kader terbiasa menulis secara runtut dan kritis berlandaskan nilai Ahlussunnah wal Jamaah.', 'Bidang Kaderisasi', '2026-12-02');
