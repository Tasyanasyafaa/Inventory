-- Database untuk modul Barang Kembali
-- Tabel untuk menyimpan data barang yang dikembalikan

-- Buat tabel tb_barang_kembali
CREATE TABLE IF NOT EXISTS `tb_barang_kembali` (
  `id_kembali` int(11) NOT NULL AUTO_INCREMENT,
  `no_brg_kembali` varchar(50) NOT NULL,
  `tanggal_kembali` date NOT NULL,
  `petugas` varchar(100) NOT NULL,
  `nama_brg` varchar(200) NOT NULL,
  `stok_sebelum` int(11) NOT NULL,
  `jml_kembali` int(11) NOT NULL,
  `stok_sesudah` int(11) NOT NULL,
  `keterangan` text,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_kembali`),
  UNIQUE KEY `no_brg_kembali` (`no_brg_kembali`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert beberapa data contoh
INSERT INTO `tb_` (`no_brg_kembali`, `tanggal_kembali`, `petugas`, `nama_brg`, `stok_sebelum`, `jml_kembali`, `stok_sesudah`, `keterangan`) VALUES
('KB001', '2025-01-20', 'Anwar', 'Flashdisk 12 gb', 23, 5, 28, 'Barang dikembalikan dalam kondisi baik'),
('KB002', '2025-01-21', 'Petugas', 'Handphone T34', 50, 10, 60, 'Barang dikembalikan lengkap'),
('KB003', '2025-01-22', 'Admin', 'SSD IOS 1 TB', 91, 3, 94, 'Barang dikembalikan sesuai jadwal');

-- Tambahkan index untuk optimasi query
ALTER TABLE `tb_barang_kembali` ADD INDEX `idx_nama_brg` (`nama_brg`);
ALTER TABLE `tb_barang_kembali` ADD INDEX `idx_tanggal` (`tanggal_kembali`);
ALTER TABLE `tb_barang_kembali` ADD INDEX `idx_petugas` (`petugas`);

