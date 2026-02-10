CREATE DATABASE koperasi;
USE koperasi;

CREATE TABLE users (
  id_user INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100),
  email VARCHAR(100),
  password VARCHAR(255),
  role ENUM('admin','anggota')
);

CREATE TABLE pinjaman (
  id_pinjaman INT AUTO_INCREMENT PRIMARY KEY,
  id_user INT,
  jumlah DECIMAL(12,2),
  tenor INT,
  bunga FLOAT,
  status ENUM('pending','disetujui','ditolak'),
  tanggal DATE,
  FOREIGN KEY (id_user) REFERENCES users(id_user)
);

CREATE TABLE angsuran (
  id_angsuran INT AUTO_INCREMENT PRIMARY KEY,
  id_pinjaman INT,
  tanggal DATE,
  jumlah_bayar DECIMAL(12,2),
  sisa DECIMAL(12,2),
  FOREIGN KEY (id_pinjaman) REFERENCES pinjaman(id_pinjaman)
);
