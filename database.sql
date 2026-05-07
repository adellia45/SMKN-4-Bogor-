-- ============================================
-- DATABASE: biodatapamusa
-- SMKN 4 Bogor - Sistem Informasi Siswa
-- ============================================

CREATE DATABASE IF NOT EXISTS biodatapamusa;
USE biodatapamusa;

-- Tabel Kelas
CREATE TABLE IF NOT EXISTS kelas (
    id_kelas INT PRIMARY KEY AUTO_INCREMENT,
    nama_kelas VARCHAR(50) NOT NULL,
    jurusan VARCHAR(100) NOT NULL,
    wali_kelas VARCHAR(100) NOT NULL
);

-- Tabel Siswa
CREATE TABLE IF NOT EXISTS siswa (
    nis VARCHAR(20) PRIMARY KEY,
    namasiswa VARCHAR(100) NOT NULL,
    jk ENUM('L','P') NOT NULL,
    alamat TEXT NOT NULL,
    tanggallahir DATE NOT NULL,
    id_kelas INT,
    FOREIGN KEY (id_kelas) REFERENCES kelas(id_kelas) ON DELETE SET NULL
);

-- Tabel Akun
CREATE TABLE IF NOT EXISTS akun (
    id_akun INT PRIMARY KEY AUTO_INCREMENT,
    nama VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    level INT NOT NULL COMMENT '1=Operator Siswa, 2=Operator Kelas, 3=Admin'
);

-- ============================================
-- DATA CONTOH
-- ============================================

-- Data Kelas
INSERT INTO kelas (nama_kelas, jurusan, wali_kelas) VALUES
('X PPLG 1', 'Pengembangan Perangkat Lunak dan Gim', 'Ibu Sri Dewi, S.Pd'),
('X PPLG 2', 'Pengembangan Perangkat Lunak dan Gim', 'Bapak Ahmad Fauzi, S.Kom'),
('X TJKT 1', 'Teknik Komputer dan Jaringan', 'Bapak Hendra Wijaya, S.T'),
('XI TKRO 1', 'Teknik Kendaraan Ringan Otomotif', 'Bapak Dedi Mulyadi, S.Pd'),
('XI TKRO 2', 'Teknik Kendaraan Ringan Otomotif', 'Bapak Rudi Hartono, S.Pd'),
('XII PPLG 1', 'Pengembangan Perangkat Lunak dan Gim', 'Ibu Rina Marlina, S.Kom'),
('XII TJKT 1', 'Teknik Komputer dan Jaringan', 'Bapak Joko Susilo, S.T'),
('X TPFL 1', 'Teknik Pengelasan dan Fabrikasi Logam', 'Bapak Wahyu Pratama, S.Pd');

-- Data Siswa
INSERT INTO siswa (nis, namasiswa, jk, alamat, tanggallahir, id_kelas) VALUES
('2024001', 'Ahmad Rizky Pratama', 'L', 'Jl. Merdeka No. 10, Bogor', '2008-05-15', 1),
('2024002', 'Anisa Rahma Dewi', 'P', 'Jl. Sudirman No. 25, Bogor', '2008-08-22', 1),
('2024003', 'Budi Santoso', 'L', 'Jl. Pajajaran No. 5, Bogor', '2008-03-10', 2),
('2024004', 'Citra Lestari', 'P', 'Jl. Juanda No. 15, Bogor', '2008-11-30', 2),
('2024005', 'Dimas Prayoga', 'L', 'Jl. Salak No. 8, Bogor', '2008-01-20', 3),
('2024006', 'Eka Putri Sari', 'P', 'Jl. Kapten Muslihat No. 12, Bogor', '2008-07-05', 3),
('2024007', 'Fajar Nugroho', 'L', 'Jl. Paledang No. 20, Bogor', '2007-09-18', 4),
('2024008', 'Gita Anjani', 'P', 'Jl. Baranangsiang No. 7, Bogor', '2007-12-25', 4),
('2024009', 'Hendra Kurniawan', 'L', 'Jl. Tegal Lega No. 30, Bogor', '2007-04-12', 5),
('2024010', 'Indah Permata Sari', 'P', 'Jl. Cibinong No. 18, Bogor', '2007-06-08', 5),
('2023011', 'Rizki Putra', 'L', 'Jl. Dramaga No. 22, Bogor', '2006-02-14', 6),
('2023012', 'Siti Nurhaliza', 'P', 'Jl. Tajur No. 14, Bogor', '2006-10-28', 6),
('2023013', 'Yoga Aditya', 'L', 'Jl. Katulampa No. 9, Bogor', '2006-05-20', 7),
('2023014', 'Zahra Aulia', 'P', 'Jl. Sukasari No. 11, Bogor', '2006-08-15', 7),
('2024015', 'Bayu Pratama', 'L', 'Jl. Ciheuleut No. 16, Bogor', '2008-04-03', 8);

-- Data Akun (Password = 123456 untuk semua)
INSERT INTO akun (nama, username, password, level) VALUES
('Administrator', 'admin', '123456', 3),
('Operator Kelas', 'op_kelas', '123456', 2),
('Operator Siswa', 'op_siswa', '123456', 1);