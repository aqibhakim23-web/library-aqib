CREATE DATABASE perpustakaan_db;
USE perpustakaan_db;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(100) NOT NULL,
    role ENUM('admin','user') NOT NULL
);

CREATE TABLE buku (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(100) NOT NULL,
    pengarang VARCHAR(100),
    penerbit VARCHAR(100),
    tahun INT,
    stok INT
);
INSERT INTO buku (judul, pengarang, penerbit, tahun, stok) VALUES
('Laskar Pelangi', 'Andrea Hirata', 'Bentang', 2005, 5),
('Bumi', 'Tere Liye', 'Gramedia', 2014, 3);

CREATE TABLE peminjaman (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    buku_id INT,
    tanggal_pinjam DATE,
    tanggal_kembali DATE,
    status ENUM('dipinjam','dikembalikan') DEFAULT 'dipinjam',
    
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (buku_id) REFERENCES buku(id)
);
