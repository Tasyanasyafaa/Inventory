# Fitur Export Excel/PDF dan Dashboard Charts - Sistem Inventaris

## 🚀 Fitur yang Tersedia

### 1. **Export Data Barang**
- ✅ **Export Excel (.xlsx)**: Data barang dengan foto produk dan styling yang rapi
- ✅ **Export PDF (.pdf)**: Laporan PDF dengan foto produk dan tabel yang terformat
- ✅ **Foto Produk**: Setiap barang menampilkan foto produk dalam laporan
- ✅ **Styling**: Header berwarna, border, dan warna stok berdasarkan level

### 2. **Dashboard Charts**
- 📊 **Pie Chart**: Jumlah barang per kategori
- 🍩 **Doughnut Chart**: Status stok barang (rendah, sedang, tinggi)
- 📈 **Line Chart**: Total stok per bulan (12 bulan terakhir)
- 📊 **Bar Chart**: Transaksi barang masuk/keluar per bulan
- 📊 **Statistics Cards**: Total barang, kategori, stok, dan transaksi

### 3. **Integrasi Database**
- 🗄️ **MySQL Integration**: Semua data diambil langsung dari database
- 🔄 **Real-time Data**: Data charts selalu up-to-date
- 📊 **Dynamic Charts**: Charts menyesuaikan dengan data yang ada

## 📋 Persyaratan Sistem

### **Server Requirements:**
- PHP >= 7.4
- MySQL >= 5.7 atau MariaDB >= 10.2
- Composer (untuk package management)
- Extension PHP: `gd`, `zip`, `xml`

### **Browser Requirements:**
- Modern browser dengan dukungan JavaScript
- Chart.js (akan di-load otomatis dari CDN)

## 🛠️ Instalasi

### **1. Install Dependencies via Composer**
```bash
# Masuk ke direktori project
cd /path/to/inventory

# Install dependencies
composer install
```

### **2. Pastikan Struktur Folder**
```
inventory/
├── admin/
│   ├── modul/
│   │   └── barang/
│   │       ├── export_excel.php
│   │       ├── export_pdf.php
│   │       └── title.php
│   ├── awal.php (dashboard dengan charts)
│   └── koneksi.php
├── vendor/          # Akan dibuat otomatis oleh Composer
├── foto/            # Folder untuk foto produk
└── composer.json
```

### **3. Setup Database**
Pastikan tabel berikut sudah ada:
- `tb_barang` (dengan kolom: kode_brg, nama_brg, rak, stok, satuan, harga, tgl_input, foto)
- `tb_rak` (dengan kolom: nama_rak)
- `tb_barang_out` (dengan kolom: tanggal_kembali)

## 📖 Cara Penggunaan

### **1. Export Excel**
1. Buka halaman **Data Barang**
2. Klik tombol **"Export Excel (.xlsx)"**
3. File akan otomatis terdownload dengan nama: `Data_Barang_Inventaris_YYYY-MM-DD_HH-MM-SS.xlsx`

### **2. Export PDF**
1. Buka halaman **Data Barang**
2. Klik tombol **"Export PDF (.pdf)"**
3. File akan otomatis terdownload dengan nama: `Data_Barang_Inventaris_YYYY-MM-DD_HH-MM-SS.pdf`

### **3. Dashboard Charts**
1. Buka halaman **Dashboard Admin** (halaman utama setelah login)
2. Charts akan otomatis muncul di bagian bawah dashboard
3. Fitur charts terintegrasi langsung dengan dashboard admin

## 🎨 Fitur Charts

### **Chart 1: Jumlah Barang per Kategori**
- **Type**: Pie Chart
- **Data**: Menampilkan distribusi barang berdasarkan kategori/rak
- **Colors**: Otomatis dengan warna yang berbeda untuk setiap kategori

### **Chart 2: Status Stok Barang**
- **Type**: Doughnut Chart
- **Data**: 
  - Stok Rendah (≤10): Merah
  - Stok Sedang (11-50): Kuning
  - Stok Tinggi (>50): Hijau

### **Chart 3: Total Stok per Bulan**
- **Type**: Line Chart
- **Data**: Trend stok barang dalam 12 bulan terakhir
- **Features**: Area fill, smooth curves, responsive

### **Chart 4: Transaksi Barang per Bulan**
- **Type**: Bar Chart
- **Data**: Perbandingan barang masuk vs keluar per bulan
- **Colors**: Hijau (masuk), Merah (keluar)

## 🔧 Konfigurasi

### **1. Customize Chart Colors**
Edit file `admin/awal.php` bagian colors:
```php
$colors_kategori = [
    '#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', 
    '#9966FF', '#FF9F40', '#FF6384', '#C9CBCF'
];
```

### **2. Customize Excel Styling**
Edit file `export_excel.php` bagian styling:
```php
$headerStyle = [
    'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '007BFF']],
    // ... more styling options
];
```

### **3. Customize PDF Layout**
Edit file `export_pdf.php` bagian layout:
```php
$pdf = new TCPDF('L', 'mm', 'A4', true, 'UTF-8', false);
// 'L' = Landscape, 'P' = Portrait
// 'A4' = ukuran kertas
```

## 🐛 Troubleshooting

### **Error: "Class 'PhpOffice\PhpSpreadsheet\Spreadsheet' not found"**
```bash
# Solusi: Install dependencies
composer install
```

### **Error: "Class 'TCPDF' not found"**
```bash
# Solusi: Install dependencies
composer install
```

### **Error: "Cannot create/write to file"**
```bash
# Solusi: Set permission folder
chmod 755 admin/modul/barang/
chmod 755 foto/
```

### **Charts tidak muncul**
- Pastikan JavaScript enabled di browser
- Cek console browser untuk error
- Pastikan Chart.js CDN bisa diakses

### **Export gagal**
- Cek memory limit PHP (minimal 128M)
- Cek disk space
- Cek permission folder

## 📱 Responsive Design

### **Mobile Friendly:**
- Charts responsive untuk semua ukuran layar
- Bootstrap grid system
- Touch-friendly interface

### **Desktop Optimized:**
- High-resolution charts
- Full-width layout
- Professional appearance

## 🔒 Security Features

### **Session Management:**
- Semua halaman dilindungi session
- Validasi user authentication
- CSRF protection

### **File Upload Security:**
- Validasi file type
- File size limits
- Secure file naming

## 📊 Performance Optimization

### **Database Queries:**
- Optimized SQL queries
- Proper indexing
- Efficient data fetching

### **Chart Rendering:**
- Lazy loading untuk charts
- Efficient data processing
- Minimal JavaScript overhead

## 🚀 Future Enhancements

### **Planned Features:**
- [ ] Export dengan filter (tanggal, kategori, stok)
- [ ] Scheduled reports (otomatis kirim email)
- [ ] More chart types (scatter, radar, etc.)
- [ ] Interactive charts dengan drill-down
- [ ] Export ke format lain (CSV, JSON)

### **Customization Options:**
- [ ] Theme customization
- [ ] Chart color schemes
- [ ] Export templates
- [ ] Multi-language support

## 📞 Support

### **Technical Support:**
- Buat issue di repository
- Dokumentasi lengkap tersedia
- Contoh kode dan best practices

### **Community:**
- Forum diskusi
- Code sharing
- Feature requests

---

**Dibuat dengan ❤️ untuk Sistem Inventaris yang Lebih Baik**
