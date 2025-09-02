# 🗄️ Database Inventory Management System - Fixed Version

## 📋 Deskripsi
Database ini telah diperbaiki dan dibuat konsisten untuk sistem manajemen inventaris yang lengkap dan terstruktur dengan baik.

## 🚀 Fitur Utama

### ✅ **Struktur Database yang Konsisten**
- **Foreign Key Constraints** untuk integritas data
- **Auto-increment IDs** untuk primary keys
- **Timestamps** untuk tracking waktu
- **Indexes** untuk performa optimal
- **Views** untuk reporting yang mudah
- **Triggers** untuk manajemen stok otomatis

### ✅ **Tabel Utama**
1. **`tb_admin`** - Data administrator sistem
2. **`tb_rak`** - Kategori/rak penyimpanan barang
3. **`tb_supplier`** - Data supplier/pemasok
4. **`tb_barang`** - Master data barang
5. **`tb_petugas`** - Data petugas operasional
6. **`tb_barang_masuk`** - Transaksi barang masuk
7. **`tb_barang_keluar`** - Transaksi peminjaman barang
8. **`tb_barang_kembali`** - Transaksi pengembalian barang

## 📊 Struktur Tabel Detail

### **1. Tabel `tb_admin`**
```sql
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
);
```

### **2. Tabel `tb_barang`**
```sql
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
  UNIQUE KEY `nama_barang` (`nama_barang`)
);
```

### **3. Tabel `tb_barang_keluar`**
```sql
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
  UNIQUE KEY `no_transaksi` (`no_transaksi`)
);
```

### **4. Tabel `tb_barang_kembali`**
```sql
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
  UNIQUE KEY `no_transaksi` (`no_transaksi`)
);
```

## 🔧 Cara Penggunaan

### **1. Import Database**
```bash
# Opsi 1: Menggunakan phpMyAdmin
1. Buka phpMyAdmin
2. Buat database baru bernama 'inventory'
3. Import file 'database_inventory_fixed.sql'

# Opsi 2: Menggunakan Command Line
mysql -u username -p database_name < database_inventory_fixed.sql
```

### **2. Update Dashboard Admin**
```bash
# Ganti file admin/awal.php dengan admin/awal_fixed.php
cp admin/awal_fixed.php admin/awal.php
```

### **3. Test Sistem**
1. Login sebagai admin
2. Cek dashboard charts
3. Test CRUD operations
4. Verifikasi foreign key constraints

## 📈 Views untuk Reporting

### **1. View `v_stok_barang`**
```sql
SELECT 
    b.kode_barang,
    b.nama_barang,
    b.stok,
    r.nama_rak as kategori,
    s.nama_supplier,
    b.harga,
    b.satuan
FROM tb_barang b
JOIN tb_rak r ON b.rak_id = r.id_rak
JOIN tb_supplier s ON b.supplier_id = s.id_supplier;
```

### **2. View `v_barang_keluar`**
```sql
SELECT 
    bk.no_transaksi,
    bk.tanggal_kembali,
    b.nama_barang,
    bk.jumlah_pinjam,
    bk.nama_peminjam,
    p.nama as petugas,
    a.nama as admin,
    bk.status
FROM tb_barang_keluar bk
JOIN tb_barang b ON bk.barang_id = b.id_barang
JOIN tb_petugas p ON bk.petugas_id = p.id_petugas
JOIN tb_admin a ON bk.admin_id = a.id_admin;
```

## ⚡ Triggers untuk Manajemen Stok Otomatis

### **1. Trigger Barang Masuk**
```sql
CREATE TRIGGER `tr_barang_masuk_stok` 
AFTER INSERT ON `tb_barang_masuk`
FOR EACH ROW
BEGIN
    UPDATE tb_barang 
    SET stok = stok + NEW.jumlah_masuk 
    WHERE id_barang = NEW.barang_id;
END
```

### **2. Trigger Barang Keluar**
```sql
CREATE TRIGGER `tr_barang_keluar_stok` 
AFTER INSERT ON `tb_barang_keluar`
FOR EACH ROW
BEGIN
    UPDATE tb_barang 
    SET stok = stok - NEW.jumlah_pinjam 
    WHERE id_barang = NEW.barang_id;
END
```

### **3. Trigger Barang Kembali**
```sql
CREATE TRIGGER `tr_barang_kembali_stok` 
AFTER INSERT ON `tb_barang_kembali`
FOR EACH ROW
BEGIN
    UPDATE tb_barang 
    SET stok = stok + NEW.jumlah_kembali 
    WHERE id_barang = (SELECT barang_id FROM tb_barang_keluar WHERE id_keluar = NEW.barang_keluar_id);
END
```

## 🔍 Perbedaan dengan Database Lama

| Aspek | Database Lama | Database Baru |
|-------|---------------|---------------|
| **Struktur** | Tidak konsisten | Konsisten dengan foreign keys |
| **Stok** | Manual update | Otomatis dengan triggers |
| **Integritas** | Tidak ada constraint | Full referential integrity |
| **Performance** | Tidak ada index | Optimized dengan indexes |
| **Reporting** | Query manual | Views yang mudah digunakan |
| **Tracking** | Tidak ada timestamp | Full audit trail |

## 🚨 Migrasi dari Database Lama

### **1. Backup Database Lama**
```sql
mysqldump -u username -p inventory_old > backup_old.sql
```

### **2. Import Database Baru**
```sql
mysql -u username -p inventory < database_inventory_fixed.sql
```

### **3. Migrasi Data (Jika Diperlukan)**
```sql
-- Contoh migrasi data barang
INSERT INTO tb_barang (kode_barang, nama_barang, stok, rak_id, supplier_id)
SELECT 
    kode_brg as kode_barang,
    nama_brg as nama_barang,
    stok,
    (SELECT id_rak FROM tb_rak WHERE nama_rak = rak LIMIT 1) as rak_id,
    (SELECT id_supplier FROM tb_supplier WHERE nama_supplier = supplier LIMIT 1) as supplier_id
FROM tb_barang_old;
```

## ✅ Keuntungan Database Baru

1. **Data Integrity** - Foreign key constraints mencegah data orphan
2. **Performance** - Indexes mempercepat query
3. **Maintenance** - Triggers otomatis update stok
4. **Reporting** - Views memudahkan pembuatan laporan
5. **Scalability** - Struktur yang siap untuk pengembangan
6. **Security** - Validasi data yang lebih ketat
7. **Audit Trail** - Tracking waktu untuk setiap transaksi

## 🐛 Troubleshooting

### **Error: Foreign Key Constraint Fails**
```sql
-- Cek data yang tidak valid
SELECT * FROM tb_barang WHERE rak_id NOT IN (SELECT id_rak FROM tb_rak);
SELECT * FROM tb_barang WHERE supplier_id NOT IN (SELECT id_supplier FROM tb_supplier);
```

### **Error: Duplicate Entry**
```sql
-- Cek data duplikat
SELECT kode_barang, COUNT(*) FROM tb_barang GROUP BY kode_barang HAVING COUNT(*) > 1;
SELECT nama_barang, COUNT(*) FROM tb_barang GROUP BY nama_barang HAVING COUNT(*) > 1;
```

### **Charts Tidak Muncul**
1. Cek console browser untuk error JavaScript
2. Verifikasi data di tabel `tb_rak` dan `tb_barang`
3. Pastikan Chart.js CDN dapat diakses

## 📞 Support

Jika ada masalah atau pertanyaan:
1. Cek error log MySQL
2. Verifikasi foreign key constraints
3. Test dengan data sample yang disediakan
4. Pastikan semua tabel dan triggers terbuat dengan benar

---

**🎯 Database ini siap untuk production dan dapat diandalkan untuk sistem inventaris yang profesional!**
