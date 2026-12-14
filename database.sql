CREATE DATABASE IF NOT EXISTS db_nusatix CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_nusatix;
CREATE TABLE admins (id INT AUTO_INCREMENT PRIMARY KEY, username VARCHAR(50) NOT NULL UNIQUE, password VARCHAR(255) NOT NULL) ENGINE=InnoDB;
CREATE TABLE destinations (
 id INT AUTO_INCREMENT PRIMARY KEY, nama VARCHAR(150) NOT NULL, lokasi VARCHAR(150) NOT NULL,
 deskripsi TEXT, harga DECIMAL(12,2) NOT NULL DEFAULT 0, kuota INT NOT NULL DEFAULT 0,
 poster VARCHAR(500) DEFAULT NULL, dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
CREATE TABLE orders (
 id INT AUTO_INCREMENT PRIMARY KEY, kode_pesanan VARCHAR(40) NOT NULL UNIQUE,
 destination_id INT NOT NULL, nama_pemesan VARCHAR(120) NOT NULL, email VARCHAR(150) NOT NULL,
 no_hp VARCHAR(30) NOT NULL, jumlah_tiket INT NOT NULL, total_bayar DECIMAL(12,2) NOT NULL,
 bukti_bayar VARCHAR(255) NOT NULL,
 status ENUM('Menunggu Verifikasi','Lunas','Ditolak') NOT NULL DEFAULT 'Menunggu Verifikasi',
 stok_dikurangi TINYINT(1) NOT NULL DEFAULT 0, dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_order_destination FOREIGN KEY(destination_id) REFERENCES destinations(id) ON DELETE RESTRICT
) ENGINE=InnoDB;
INSERT INTO destinations(nama,lokasi,deskripsi,harga,kuota,poster) VALUES
('Pantai Pasir Putih','Anyer, Banten','Nikmati suasana pantai dan pemandangan laut.',35000,100,'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=900'),
('Kebun Raya','Bogor, Jawa Barat','Wisata alam dengan udara sejuk dan area hijau.',25000,80,'https://images.unsplash.com/photo-1441974231531-c6227db76b6e?w=900'),
('Bukit Panorama','Bandung, Jawa Barat','Pemandangan perbukitan untuk liburan.',40000,60,'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?w=900');
