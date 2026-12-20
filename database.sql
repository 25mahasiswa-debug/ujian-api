CREATE DATABASE IF NOT EXISTS katering;
USE katering;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL
);

CREATE TABLE menu (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  kategori VARCHAR(50) NOT NULL,
  harga INT NOT NULL,
  alergi_kacang TINYINT(1) NOT NULL DEFAULT 0,
  alergi_udang TINYINT(1) NOT NULL DEFAULT 0,
  alergi_telur TINYINT(1) NOT NULL DEFAULT 0,
  alergi_susu TINYINT(1) NOT NULL DEFAULT 0,
  aktif TINYINT(1) NOT NULL DEFAULT 1
);

CREATE TABLE pesanan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama_pemesan VARCHAR(100) NOT NULL,
  no_hp VARCHAR(20) NOT NULL,
  tanggal_acara DATE NOT NULL,
  menu_id INT NOT NULL,
  porsi INT NOT NULL,
  alamat TEXT NOT NULL,
  status ENUM('baru','dimasak','dikirim','batal') NOT NULL DEFAULT 'baru',
  FOREIGN KEY (menu_id) REFERENCES menu(id)
);

INSERT INTO menu (nama, kategori, harga, alergi_kacang, alergi_udang, alergi_telur, alergi_susu) VALUES
('Nasi Box Ayam Bakar', 'Nasi Box', 25000, 0, 0, 0, 0),
('Gado-gado', 'Salad', 20000, 1, 0, 1, 0),
('Udang Saus Padang', 'Lauk', 35000, 0, 1, 0, 0),
('Puding Susu', 'Dessert', 12000, 0, 0, 1, 1),
('Nasi Goreng', 'Nasi Box', 18000, 0, 0, 1, 0),
('Ayam Geprek', 'Lauk', 20000, 0, 0, 0, 0),
('Mie Goreng', 'Mie', 15000, 0, 0, 1, 0),
('Soto Ayam', 'Sup', 17000, 0, 0, 0, 0),
('Es Teh Manis', 'Minuman', 5000, 0, 0, 0, 0),
('Jus Alpukat', 'Minuman', 12000, 0, 0, 0, 0);