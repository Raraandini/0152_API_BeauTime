CREATE DATABASE IF NOT EXISTS beautime_db
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE beautime_db;

-- Tabel pengguna
CREATE TABLE IF NOT EXISTS `user` (
    id_user INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    no_hp VARCHAR(20) NOT NULL,
    role ENUM('admin', 'pelanggan')
        NOT NULL DEFAULT 'pelanggan',
    refresh_token TEXT DEFAULT NULL
) ENGINE=InnoDB;

-- Tabel layanan perawatan
CREATE TABLE IF NOT EXISTS layanan_treatment (
    id_layanan INT AUTO_INCREMENT PRIMARY KEY,
    nama_layanan VARCHAR(100) NOT NULL,
    deskripsi TEXT NOT NULL,
    harga DECIMAL(12,2) NOT NULL,
    durasi_menit INT NOT NULL
) ENGINE=InnoDB;

-- Tabel jadwal tersedia
CREATE TABLE IF NOT EXISTS jadwal_tersedia (
    id_jadwal INT AUTO_INCREMENT PRIMARY KEY,
    tanggal DATE NOT NULL,
    jam_mulai TIME NOT NULL,
    jam_selesai TIME NOT NULL,
    status_tersedia BOOLEAN NOT NULL DEFAULT TRUE,
    UNIQUE (tanggal, jam_mulai, jam_selesai)
) ENGINE=InnoDB;

-- Tabel booking reservasi
CREATE TABLE IF NOT EXISTS booking_reservasi (
    id_booking INT AUTO_INCREMENT PRIMARY KEY,
    id_user INT NOT NULL,
    id_layanan INT NOT NULL,
    id_jadwal INT NOT NULL,
    nomor_antrean VARCHAR(30) NOT NULL UNIQUE,
    status_booking ENUM(
        'Menunggu',
        'Diproses',
        'Selesai',
        'Dibatalkan'
    ) NOT NULL DEFAULT 'Menunggu',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (id_user)
        REFERENCES `user`(id_user)
        ON DELETE RESTRICT ON UPDATE CASCADE,

    FOREIGN KEY (id_layanan)
        REFERENCES layanan_treatment(id_layanan)
        ON DELETE RESTRICT ON UPDATE CASCADE,

    FOREIGN KEY (id_jadwal)
        REFERENCES jadwal_tersedia(id_jadwal)
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;