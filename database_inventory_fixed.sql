-- Database Inventory Management System - Fixed Version
-- File: database_inventory_fixed.sql
-- Tanggal: 2025-01-22
-- Deskripsi: Database yang sudah diperbaiki dan konsisten

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

-- --------------------------------------------------------
-- Database: `inventory`
-- --------------------------------------------------------

CREATE DATABASE IF NOT EXISTS `inventory` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `inventory`;

-- --------------------------------------------------------
-- Table structure for table `tb_admin`
-- --------------------------------------------------------

CREATE TABLE `tb_admin` (
  `id_admin` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `telepon` varchar(255) NOT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_admin`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table structure for table `tb_rak`
-- --------------------------------------------------------

CREATE TABLE `tb_rak` (
  `id_rak` int(11) NOT NULL AUTO_INCREMENT,
  `nama_rak` varchar(255) NOT NULL,
  `keterangan` text,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_rak`),
  UNIQUE KEY `nama_rak` (`nama_rak`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table structure for table `tb_supplier`
-- --------------------------------------------------------

CREATE TABLE `tb_supplier` (
  `id_supplier` int(11) NOT NULL AUTO_INCREMENT,
  `nama_supplier` varchar(255) NOT NULL,
  `kontak` varchar(255) NOT NULL,
  `alamat` text NOT NULL,
  `telepon` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_supplier`),
  UNIQUE KEY `nama_supplier` (`nama_supplier`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table structure for table `tb_barang`
-- --------------------------------------------------------

CREATE TABLE `tb_barang` (
  `id_barang` int(11) NOT NULL AUTO_INCREMENT,
  `kode_barang` varchar(50) NOT NULL,
  `nama_barang` varchar(255) NOT NULL,
  `stok` int(11) NOT NULL DEFAULT 0,
  `rak_id` int(11) NOT NULL,
  `supplier_id` int(11) NOT NULL,
  `harga` decimal(15,2) DEFAULT 0.00,
  `satuan` varchar(50) DEFAULT 'pcs',
  `foto` varchar(255) DEFAULT NULL,
  `keterangan` text,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_barang`),
  UNIQUE KEY `kode_barang` (`kode_barang`),
  UNIQUE KEY `nama_barang` (`nama_barang`),
  KEY `rak_id` (`rak_id`),
  KEY `supplier_id` (`supplier_id`),
  CONSTRAINT `fk_barang_rak` FOREIGN KEY (`rak_id`) REFERENCES `tb_rak` (`id_rak`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_barang_supplier` FOREIGN KEY (`supplier_id`) REFERENCES `tb_supplier` (`id_supplier`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table structure for table `tb_petugas`
-- --------------------------------------------------------

CREATE TABLE `tb_petugas` (
  `id_petugas` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `telepon` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `status` enum('aktif','nonaktif') DEFAULT 'aktif',
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_petugas`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table structure for table `tb_barang_masuk`
-- --------------------------------------------------------

CREATE TABLE `tb_barang_masuk` (
  `id_masuk` int(11) NOT NULL AUTO_INCREMENT,
  `no_transaksi` varchar(50) NOT NULL,
  `tanggal_masuk` date NOT NULL,
  `barang_id` int(11) NOT NULL,
  `jumlah_masuk` int(11) NOT NULL,
  `harga_beli` decimal(15,2) DEFAULT 0.00,
  `supplier_id` int(11) NOT NULL,
  `petugas_id` int(11) NOT NULL,
  `keterangan` text,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_masuk`),
  UNIQUE KEY `no_transaksi` (`no_transaksi`),
  KEY `barang_id` (`barang_id`),
  KEY `supplier_id` (`supplier_id`),
  KEY `petugas_id` (`petugas_id`),
  CONSTRAINT `fk_masuk_barang` FOREIGN KEY (`barang_id`) REFERENCES `tb_barang` (`id_barang`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_masuk_supplier` FOREIGN KEY (`supplier_id`) REFERENCES `tb_supplier` (`id_supplier`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_masuk_petugas` FOREIGN KEY (`petugas_id`) REFERENCES `tb_petugas` (`id_petugas`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table structure for table `tb_barang_keluar`
-- --------------------------------------------------------

CREATE TABLE `tb_barang_keluar` (
  `id_keluar` int(11) NOT NULL AUTO_INCREMENT,
  `no_transaksi` varchar(50) NOT NULL,
  `tanggal_kembali` date NOT NULL,
  `barang_id` int(11) NOT NULL,
  `jumlah_pinjam` int(11) NOT NULL,
  `nama_peminjam` varchar(255) NOT NULL,
  `petugas_id` int(11) NOT NULL,
  `admin_id` int(11) NOT NULL,
  `status` enum('dipinjam','dikembalikan','hilang') DEFAULT 'dipinjam',
  `keterangan` text,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_keluar`),
  UNIQUE KEY `no_transaksi` (`no_transaksi`),
  KEY `barang_id` (`barang_id`),
  KEY `petugas_id` (`petugas_id`),
  KEY `admin_id` (`admin_id`),
  CONSTRAINT `fk_keluar_barang` FOREIGN KEY (`barang_id`) REFERENCES `tb_barang` (`id_barang`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_keluar_petugas` FOREIGN KEY (`petugas_id`) REFERENCES `tb_petugas` (`id_petugas`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_keluar_admin` FOREIGN KEY (`admin_id`) REFERENCES `tb_admin` (`id_admin`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table structure for table `tb_barang_kembali`
-- --------------------------------------------------------

CREATE TABLE `tb_barang_kembali` (
  `id_kembali` int(11) NOT NULL AUTO_INCREMENT,
  `no_transaksi` varchar(50) NOT NULL,
  `barang_keluar_id` int(11) NOT NULL,
  `tanggal_kembali` date NOT NULL,
  `jumlah_kembali` int(11) NOT NULL,
  `kondisi` enum('baik','rusak','hilang') DEFAULT 'baik',
  `petugas_id` int(11) NOT NULL,
  `admin_id` int(11) NOT NULL,
  `keterangan` text,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_kembali`),
  UNIQUE KEY `no_transaksi` (`no_transaksi`),
  KEY `barang_keluar_id` (`barang_keluar_id`),
  KEY `petugas_id` (`petugas_id`),
  KEY `admin_id` (`admin_id`),
  CONSTRAINT `fk_kembali_keluar` FOREIGN KEY (`barang_keluar_id`) REFERENCES `tb_barang_keluar` (`id_keluar`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_kembali_petugas` FOREIGN KEY (`petugas_id`) REFERENCES `tb_petugas` (`id_petugas`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_kembali_admin` FOREIGN KEY (`admin_id`) REFERENCES `tb_admin` (`id_admin`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Insert sample data
-- --------------------------------------------------------

-- Insert admin
INSERT INTO `tb_admin` (`username`, `password`, `nama`, `telepon`) VALUES
('admin', '21232f297a57a5a743894a0e4a801fc3', 'Administrator', '08123456789');

-- Insert rak
INSERT INTO `tb_rak` (`nama_rak`, `keterangan`) VALUES
('RAK 001', 'Rak untuk elektronik'),
('RAK 002', 'Rak untuk komputer'),
('RAK 003', 'Rak untuk aksesoris'),
('RAK 004', 'Rak untuk sparepart');

-- Insert supplier
INSERT INTO `tb_supplier` (`nama_supplier`, `kontak`, `alamat`, `telepon`, `email`) VALUES
('CV. Abadi Sentosa', 'Budi Santoso', 'Jl. Pekan 5 Pasarbaru km 2', '081208828388', 'abadi@sentosa.com'),
('CV. Matahari', 'Surya', 'JL. Matahari No. 123', '0820283882883', 'matahari@aman.com'),
('CV Indah Pertiwi', 'Indah', 'Jl. Makmur Raya No. 45', '081202928382', 'indah@pertiwi.com'),
('PT Budi Beriman', 'Budi', 'Jl. Mekarpati Km 10', '081292039992', 'budi@beriman.com'),
('CV. Ayu Senja', 'Ayu', 'Pantai Jingga, KM 01', '081202928322', 'ayu@senja.com');

-- Insert petugas
INSERT INTO `tb_petugas` (`username`, `password`, `nama`, `telepon`, `email`) VALUES
('petugas1', 'd41d8cd98f00b204e9800998ecf8427e', 'Petugas Satu', '0812838281', 'petugas1@inventory.com'),
('petugas2', 'd41d8cd98f00b204e9800998ecf8427e', 'Petugas Dua', '0812838282', 'petugas2@inventory.com');

-- Insert barang
INSERT INTO `tb_barang` (`kode_barang`, `nama_barang`, `stok`, `rak_id`, `supplier_id`, `harga`, `satuan`) VALUES
('BRG001', 'RAM DDR4 8GB', 50, 2, 1, 450000.00, 'pcs'),
('BRG002', 'SSD 256GB SATA', 30, 2, 1, 350000.00, 'pcs'),
('BRG003', 'Mouse Wireless', 100, 3, 2, 75000.00, 'pcs'),
('BRG004', 'Keyboard Mechanical', 25, 3, 2, 250000.00, 'pcs'),
('BRG005', 'Monitor 24"', 15, 1, 3, 1200000.00, 'pcs');

-- --------------------------------------------------------
-- Create indexes for better performance
-- --------------------------------------------------------

CREATE INDEX `idx_barang_kode` ON `tb_barang` (`kode_barang`);
CREATE INDEX `idx_barang_nama` ON `tb_barang` (`nama_barang`);
CREATE INDEX `idx_barang_stok` ON `tb_barang` (`stok`);
CREATE INDEX `idx_masuk_tanggal` ON `tb_barang_masuk` (`tanggal_masuk`);
CREATE INDEX `idx_keluar_tanggal` ON `tb_barang_keluar` (`tanggal_kembali`);
CREATE INDEX `idx_kembali_tanggal` ON `tb_barang_kembali` (`tanggal_kembali`);
CREATE INDEX `idx_keluar_status` ON `tb_barang_keluar` (`status`);
CREATE INDEX `idx_keluar_peminjam` ON `tb_barang_keluar` (`nama_peminjam`);

-- --------------------------------------------------------
-- Create views for easier reporting
-- --------------------------------------------------------

-- View untuk stok barang
CREATE VIEW `v_stok_barang` AS
SELECT 
    b.kode_barang,
    b.nama_barang,
    b.stok,
    r.nama_rak as kategori,
    s.nama_supplier,
    b.harga,
    b.satuan,
    b.created_at
FROM tb_barang b
JOIN tb_rak r ON b.rak_id = r.id_rak
JOIN tb_supplier s ON b.supplier_id = s.id_supplier;

-- View untuk barang keluar
CREATE VIEW `v_barang_keluar` AS
SELECT 
    bk.no_transaksi,
    bk.tanggal_kembali,
    b.nama_barang,
    bk.jumlah_pinjam,
    bk.nama_peminjam,
    p.nama as petugas,
    a.nama as admin,
    bk.status,
    bk.keterangan
FROM tb_barang_keluar bk
JOIN tb_barang b ON bk.barang_id = b.id_barang
JOIN tb_petugas p ON bk.petugas_id = p.id_petugas
JOIN tb_admin a ON bk.admin_id = a.id_admin;

-- View untuk barang kembali
CREATE VIEW `v_barang_kembali` AS
SELECT 
    bkm.no_transaksi,
    bk.no_transaksi as no_pinjam,
    b.nama_barang,
    bkm.tanggal_kembali,
    bkm.jumlah_kembali,
    bkm.kondisi,
    p.nama as petugas,
    a.nama as admin,
    bkm.keterangan
FROM tb_barang_kembali bkm
JOIN tb_barang_keluar bk ON bkm.barang_keluar_id = bk.id_keluar
JOIN tb_barang b ON bk.barang_id = b.id_barang
JOIN tb_petugas p ON bkm.petugas_id = p.id_petugas
JOIN tb_admin a ON bkm.admin_id = a.id_admin;

-- --------------------------------------------------------
-- Create triggers for automatic stock management
-- --------------------------------------------------------

DELIMITER $$

-- Trigger untuk update stok saat barang masuk
CREATE TRIGGER `tr_barang_masuk_stok` 
AFTER INSERT ON `tb_barang_masuk`
FOR EACH ROW
BEGIN
    UPDATE tb_barang 
    SET stok = stok + NEW.jumlah_masuk 
    WHERE id_barang = NEW.barang_id;
END$$

-- Trigger untuk update stok saat barang keluar
CREATE TRIGGER `tr_barang_keluar_stok` 
AFTER INSERT ON `tb_barang_keluar`
FOR EACH ROW
BEGIN
    UPDATE tb_barang 
    SET stok = stok - NEW.jumlah_pinjam 
    WHERE id_barang = NEW.barang_id;
END$$

-- Trigger untuk update stok saat barang kembali
CREATE TRIGGER `tr_barang_kembali_stok` 
AFTER INSERT ON `tb_barang_kembali`
FOR EACH ROW
BEGIN
    UPDATE tb_barang 
    SET stok = stok + NEW.jumlah_kembali 
    WHERE id_barang = (SELECT barang_id FROM tb_barang_keluar WHERE id_keluar = NEW.barang_keluar_id);
END$$

DELIMITER ;

-- --------------------------------------------------------
-- Commit transaction
-- --------------------------------------------------------

COMMIT;
