<?php
/**
 * Install Composer and Dependencies for Inventory System
 * File: install_composer.php
 * 
 * Script ini akan menginstall Composer dan dependencies yang diperlukan
 * untuk fitur export Excel dan PDF
 */

echo "<h1>🔧 Install Composer & Dependencies</h1>";
echo "<hr>";

// Cek apakah Composer sudah terinstall
if (file_exists('composer.phar')) {
    echo "✅ Composer sudah ada (composer.phar)<br>";
} else {
    echo "❌ Composer belum ada, akan di-download...<br>";
    
    // Download Composer
    $composerUrl = 'https://getcomposer.org/composer.phar';
    $composerPath = 'composer.phar';
    
    if (file_put_contents($composerPath, file_get_contents($composerUrl))) {
        echo "✅ Composer berhasil di-download<br>";
    } else {
        echo "❌ Gagal download Composer<br>";
        echo "Silakan download manual dari: <a href='$composerUrl' target='_blank'>$composerUrl</a><br>";
    }
}

// Buat composer.json jika belum ada
if (!file_exists('composer.json')) {
    echo "📝 Membuat composer.json...<br>";
    
    $composerJson = [
        'name' => 'inventory/system',
        'description' => 'Inventory Management System',
        'type' => 'project',
        'require' => [
            'phpoffice/phpspreadsheet' => '^1.29',
            'tecnickcom/tcpdf' => '^6.6'
        ],
        'autoload' => [
            'psr-4' => [
                'App\\' => 'src/'
            ]
        ]
    ];
    
    file_put_contents('composer.json', json_encode($composerJson, JSON_PRETTY_PRINT));
    echo "✅ composer.json berhasil dibuat<br>";
} else {
    echo "✅ composer.json sudah ada<br>";
}

// Install dependencies
if (file_exists('composer.phar')) {
    echo "📦 Menginstall dependencies...<br>";
    
    // Jalankan composer install
    $output = [];
    $returnVar = 0;
    
    exec('php composer.phar install --no-dev --optimize-autoloader 2>&1', $output, $returnVar);
    
    if ($returnVar === 0) {
        echo "✅ Dependencies berhasil diinstall<br>";
        echo "<pre>" . implode("\n", $output) . "</pre>";
    } else {
        echo "❌ Gagal install dependencies<br>";
        echo "<pre>" . implode("\n", $output) . "</pre>";
        echo "<br>Silakan jalankan manual: <code>php composer.phar install</code><br>";
    }
} else {
    echo "❌ Composer tidak tersedia, tidak bisa install dependencies<br>";
}

// Cek apakah vendor/autoload.php sudah ada
if (file_exists('vendor/autoload.php')) {
    echo "✅ vendor/autoload.php sudah tersedia<br>";
} else {
    echo "❌ vendor/autoload.php belum tersedia<br>";
    echo "Pastikan Composer berhasil menginstall dependencies<br>";
}

// Buat direktori yang diperlukan
$directories = ['vendor', 'exports', 'uploads'];
foreach ($directories as $dir) {
    if (!is_dir($dir)) {
        if (mkdir($dir, 0755, true)) {
            echo "✅ Direktori '$dir' berhasil dibuat<br>";
        } else {
            echo "❌ Gagal membuat direktori '$dir'<br>";
        }
    } else {
        echo "✅ Direktori '$dir' sudah ada<br>";
    }
}

echo "<hr>";
echo "<h2>📋 Langkah Selanjutnya:</h2>";
echo "<ol>";
echo "<li>Pastikan Composer berhasil menginstall dependencies</li>";
echo "<li>Test fitur export Excel dan PDF</li>";
echo "<li>Jika ada error, cek error log</li>";
echo "</ol>";

echo "<h2>🔗 Test Links:</h2>";
echo "<ul>";
echo "<li><a href='admin/modul/barang/export_excel.php' target='_blank'>Test Export Excel</a></li>";
echo "<li><a href='admin/modul/barang/export_pdf.php' target='_blank'>Test Export PDF</a></li>";
echo "</ul>";

echo "<hr>";
echo "<p><strong>Note:</strong> Jika ada masalah dengan Composer, silakan install manual:</p>";
echo "<code>composer require phpoffice/phpspreadsheet tecnickcom/tcpdf</code>";
?>
