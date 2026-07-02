CREATE DATABASE IF NOT EXISTS campgear_db;
USE campgear_db;

CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    no_hp VARCHAR(20),
    alamat TEXT,
    foto_ktp VARCHAR(255),
    foto_profil VARCHAR(255) DEFAULT NULL,
    role ENUM('admin','penyewa') DEFAULT 'penyewa',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nama_kategori VARCHAR(100) NOT NULL,
    slug VARCHAR(100) UNIQUE NOT NULL
);

CREATE TABLE items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    category_id INT,
    nama_alat VARCHAR(200) NOT NULL,
    slug VARCHAR(200) UNIQUE NOT NULL,
    deskripsi TEXT,
    harga_sewa DECIMAL(10,2) NOT NULL,
    stok INT DEFAULT 1,
    gambar VARCHAR(255),
    status ENUM('tersedia','disewakan') DEFAULT 'tersedia',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

CREATE TABLE rentals (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    tgl_sewa DATE NOT NULL,
    tgl_kembali DATE NOT NULL,
    tgl_pesan TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('pending','diproses','disewa','selesai','dibatalkan') DEFAULT 'pending',
    total_harga DECIMAL(12,2),
    catatan TEXT,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE rental_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    rental_id INT NOT NULL,
    item_id INT NOT NULL,
    qty INT DEFAULT 1,
    harga_subtotal DECIMAL(10,2),
    FOREIGN KEY (rental_id) REFERENCES rentals(id) ON DELETE CASCADE,
    FOREIGN KEY (item_id) REFERENCES items(id) ON DELETE CASCADE
);

-- Migration: add foto_profil column if upgrading from previous version
-- ALTER TABLE users ADD COLUMN foto_profil VARCHAR(255) DEFAULT NULL AFTER foto_ktp;

INSERT INTO categories (nama_kategori, slug) VALUES
('Tenda', 'tenda'),
('Matras', 'matras'),
('Kursi & Meja', 'kursi-meja'),
('Alat Masak', 'alat-masak'),
('Paket Camping', 'paket-camping'),
('Pakaian', 'pakaian');

INSERT INTO items (category_id, nama_alat, slug, deskripsi, harga_sewa, stok, gambar) VALUES
(1, 'Tenda Dome 2-4 Orang', 'tenda-dome-2-4-orang', 'Tenda dome kapasitas 2-4 orang, tahan air, mudah dipasang. Cocok untuk camping keluarga atau kelompok kecil.', 50000, 10, 'tenda.jpg'),
(2, 'Matras Lipat Busa', 'matras-lipat-busa', 'Matras lipat busa nyaman untuk tidur, ringan dan mudah dibawa.', 20000, 15, 'matras.jpg'),
(3, 'Set Kursi & Meja Lipat', 'set-kursi-meja-lipat', 'Set kursi dan meja lipat portable, cocok untuk bersantai di area camping.', 35000, 8, 'kursi dan meja.jpg'),
(4, 'Kompor Portable + Peralatan Masak', 'kompor-portable-peralatan-masak', 'Kompor portable gas + set peralatan masak lengkap untuk memasak di alam terbuka.', 30000, 12, 'alat masak.jpg'),
(4, 'Paket Lengkap Alat Masak', 'paket-lengkap-alat-masak', 'Paket lengkap peralatan masak termasuk kompor, panci, wajan, piring, gelas, dan sendok.', 50000, 10, 'paket lengkap alat masak.jpg'),
(5, 'Paket Camping Hemat (1-2 Orang)', 'paket-camping-hemat-1-2-orang', 'Paket camping ekonomis untuk 1-2 orang. Termasuk tenda kecil, matras, dan alat masak sederhana.', 75000, 5, 'paket 1.jpg'),
(5, 'Paket Camping Standar (2-4 Orang)', 'paket-camping-standar-2-4-orang', 'Paket camping standar untuk 2-4 orang. Termasuk tenda, matras, kursi-meja, dan alat masak.', 120000, 5, 'paket 2.jpg'),
(5, 'Paket Camping Lengkap (4-6 Orang)', 'paket-camping-lengkap-4-6-orang', 'Paket camping super lengkap untuk 4-6 orang. Semua perlengkapan lengkap untuk kenyamanan maksimal.', 200000, 3, 'paket 3.jpg'),
(6, 'Jas Hujan & Pakaian Hangat', 'jas-hujan-pakaian-hangat', 'Jas hujan berkualitas dan pakaian hangat untuk melindungi dari cuaca dingin dan hujan.', 15000, 20, 'sewa pakaian.jpg');

INSERT INTO users (username, password, nama_lengkap, email, no_hp, alamat, role) VALUES
('admin', '$2y$10$k4wCZ9ztpkc1noaUFV7iD.qsV6tsWl5AM0aXLp3/jvT2vSqR7M5xq', 'Admin CampGear', 'admin@campgear.com', '081234567890', 'Jl. Camping No. 1, Jakarta', 'admin');
-- Password admin: admin123
