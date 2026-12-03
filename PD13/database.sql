CREATE DATABASE kampus CHARACTER SET utf8mb4;
USE kampus;

CREATE TABLE mahasiswa (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nim VARCHAR(12) NOT NULL UNIQUE,
    nama VARCHAR(50) NOT NULL,
    jurusan VARCHAR(30) NOT NULL
);

INSERT INTO mahasiswa (nim, nama, jurusan) VALUES
('20260001', 'Budi Santoso', 'Informatika'),
('20260002', 'Siti Aminah', 'Sistem Informasi'),
('20260003', 'Andi Pratama', 'Informatika');