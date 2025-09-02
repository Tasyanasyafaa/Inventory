<?php
// File untuk mengecek dan memperbaiki struktur tabel tb_rak
include "koneksi.php";

echo "<h2>Pengecekan dan Perbaikan Struktur Tabel tb_rak</h2>";

// Cek struktur tabel tb_rak
echo "<h3>Struktur Tabel tb_rak Saat Ini:</h3>";
$sql_rak = "DESCRIBE tb_rak";
$result_rak = mysqli_query($koneksi, $sql_rak);

if ($result_rak) {
    echo "<table border='1' style='border-collapse: collapse; width: 100%; margin-bottom: 20px;'>";
    echo "<tr style='background-color: #f0f0f0;'><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
    while ($row = mysqli_fetch_assoc($result_rak)) {
        echo "<tr>";
        echo "<td>" . $row['Field'] . "</td>";
        echo "<td>" . $row['Type'] . "</td>";
        echo "<td>" . $row['Null'] . "</td>";
        echo "<td>" . $row['Key'] . "</td>";
        echo "<td>" . $row['Default'] . "</td>";
        echo "<td>" . $row['Extra'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p style='color: red;'>❌ Gagal mendapatkan struktur tabel tb_rak: " . mysqli_error($koneksi) . "</p>";
}

// Kolom yang diperlukan untuk tb_rak
$required_rak = ['id_rak', 'nama_rak', 'lokasi', 'keterangan', 'foto'];
$missing_rak = [];

echo "<h3>Pengecekan Kolom yang Diperlukan:</h3>";

foreach ($required_rak as $col) {
    $check_sql = "SHOW COLUMNS FROM tb_rak LIKE '$col'";
    $check_result = mysqli_query($koneksi, $check_sql);
    if (mysqli_num_rows($check_result) == 0) {
        $missing_rak[] = $col;
    }
}

if (empty($missing_rak)) {
    echo "<p style='color: green;'>✅ Semua kolom yang diperlukan sudah ada di tabel tb_rak</p>";
} else {
    echo "<p style='color: red;'>❌ Kolom yang hilang di tabel tb_rak: " . implode(', ', $missing_rak) . "</p>";
    
    // Tambahkan kolom yang hilang
    foreach ($missing_rak as $col) {
        if ($col == 'id_rak') {
            $add_sql = "ALTER TABLE tb_rak ADD COLUMN $col INT AUTO_INCREMENT PRIMARY KEY FIRST";
        } elseif ($col == 'lokasi' || $col == 'keterangan' || $col == 'foto') {
            $add_sql = "ALTER TABLE tb_rak ADD COLUMN $col VARCHAR(255) AFTER nama_rak";
        } else {
            $add_sql = "ALTER TABLE tb_rak ADD COLUMN $col VARCHAR(255)";
        }
        
        if (mysqli_query($koneksi, $add_sql)) {
            echo "<p style='color: green;'>✅ Berhasil menambahkan kolom $col</p>";
        } else {
            echo "<p style='color: red;'>❌ Gagal menambahkan kolom $col: " . mysqli_error($koneksi) . "</p>";
        }
    }
}

// Tampilkan sample data
echo "<h3>Sample Data tb_rak:</h3>";
$sql_sample = "SELECT * FROM tb_rak LIMIT 5";
$result_sample = mysqli_query($koneksi, $sql_sample);

if ($result_sample && mysqli_num_rows($result_sample) > 0) {
    echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
    $first = true;
    while ($row = mysqli_fetch_assoc($result_sample)) {
        if ($first) {
            echo "<tr style='background-color: #f0f0f0;'>";
            foreach ($row as $key => $value) {
                echo "<th>" . $key . "</th>";
            }
            echo "</tr>";
            $first = false;
        }
        echo "<tr>";
        foreach ($row as $value) {
            echo "<td>" . ($value ?: 'NULL') . "</td>";
        }
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p style='color: orange;'>⚠️ Tidak ada data di tabel tb_rak</p>";
}

// Test insert data sample jika tabel kosong
if (mysqli_num_rows($result_sample) == 0) {
    echo "<h3>Menambahkan Data Sample:</h3>";
    
    $sample_data = [
        ['Elektronik', 'Gudang A', 'Kategori untuk barang elektronik'],
        ['Pakaian', 'Gudang B', 'Kategori untuk pakaian dan tekstil'],
        ['Makanan', 'Gudang C', 'Kategori untuk makanan dan minuman']
    ];
    
    foreach ($sample_data as $data) {
        $sql_insert = "INSERT INTO tb_rak (nama_rak, lokasi, keterangan) VALUES ('{$data[0]}', '{$data[1]}', '{$data[2]}')";
        if (mysqli_query($koneksi, $sql_insert)) {
            echo "<p style='color: green;'>✅ Berhasil menambahkan data sample: {$data[0]}</p>";
        } else {
            echo "<p style='color: red;'>❌ Gagal menambahkan data sample: {$data[0]} - " . mysqli_error($koneksi) . "</p>";
        }
    }
}

mysqli_close($koneksi);
?>
