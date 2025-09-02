<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Export Semua Modul</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .container {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            margin-top: 20px;
        }
        .export-card {
            border: 2px solid #e9ecef;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            transition: all 0.3s ease;
        }
        .export-card:hover {
            border-color: #007bff;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .export-card h5 {
            color: #007bff;
            margin-bottom: 15px;
        }
        .btn-export {
            background: linear-gradient(45deg, #28a745, #20c997);
            border: none;
            color: white;
            padding: 10px 20px;
            border-radius: 25px;
            font-weight: bold;
            transition: all 0.3s ease;
        }
        .btn-export:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(40, 167, 69, 0.4);
        }
        .status-badge {
            font-size: 12px;
            padding: 5px 10px;
            border-radius: 15px;
        }
        .status-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .status-warning {
            background-color: #fff3cd;
            color: #856404;
            border: 1px solid #ffeaa7;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="text-center mb-4">
            <h1 class="display-4 text-primary">
                <i class="fas fa-file-export"></i> Test Export Semua Modul
            </h1>
            <p class="lead text-muted">Verifikasi fungsi export Excel untuk semua modul inventory</p>
        </div>

        <div class="row">
            <!-- Modul Data Barang -->
            <div class="col-md-6">
                <div class="export-card">
                    <h5><i class="fas fa-archive text-primary"></i> Data Barang</h5>
                    <p class="text-muted">Export data barang dengan foto dan supplier</p>
                    <div class="d-flex justify-content-between align-items-center">
                        <a href="admin/modul/barang/export_excel.php" class="btn btn-export">
                            <i class="fas fa-download"></i> Export Excel
                        </a>
                        <span class="status-badge status-success">Ready</span>
                    </div>
                </div>
            </div>

            <!-- Modul Barang Keluar -->
            <div class="col-md-6">
                <div class="export-card">
                    <h5><i class="fas fa-cart-arrow-down text-warning"></i> Barang Keluar</h5>
                    <p class="text-muted">Export data barang keluar dengan nama peminjam</p>
                    <div class="d-flex justify-content-between align-items-center">
                        <a href="admin/modul/barangKeluar/export_excel.php" class="btn btn-export">
                            <i class="fas fa-download"></i> Export Excel
                        </a>
                        <span class="status-badge status-success">Ready</span>
                    </div>
                </div>
            </div>

            <!-- Modul Barang Kembali -->
            <div class="col-md-6">
                <div class="export-card">
                    <h5><i class="fas fa-undo text-info"></i> Barang Kembali</h5>
                    <p class="text-muted">Export data barang kembali dengan keterangan</p>
                    <div class="d-flex justify-content-between align-items-center">
                        <a href="admin/modul/barangKembali/export_excel.php" class="btn btn-export">
                            <i class="fas fa-download"></i> Export Excel
                        </a>
                        <span class="status-badge status-success">Ready</span>
                    </div>
                </div>
            </div>

            <!-- Modul Kategori Barang -->
            <div class="col-md-6">
                <div class="export-card">
                    <h5><i class="fas fa-cubes text-success"></i> Kategori Barang</h5>
                    <p class="text-muted">Export data kategori dengan lokasi dan foto</p>
                    <div class="d-flex justify-content-between align-items-center">
                        <a href="admin/modul/rak/export_rak.php" class="btn btn-export">
                            <i class="fas fa-download"></i> Export Excel
                        </a>
                        <span class="status-badge status-success">Ready</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-12">
                <div class="alert alert-info">
                    <h6><i class="fas fa-info-circle"></i> Informasi Export:</h6>
                    <ul class="mb-0">
                        <li>Semua export menggunakan format CSV yang kompatibel dengan Excel</li>
                        <li>File akan otomatis terdownload dengan nama yang sesuai</li>
                        <li>Data diurutkan berdasarkan tanggal terbaru (untuk transaksi)</li>
                        <li>Encoding UTF-8 dengan BOM untuk mendukung karakter khusus</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="text-center mt-4">
            <a href="admin/index.php" class="btn btn-outline-primary">
                <i class="fas fa-arrow-left"></i> Kembali ke Dashboard Admin
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
