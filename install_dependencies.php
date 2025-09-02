<?php
/**
 * Script Instalasi Otomatis Dependencies
 * Sistem Inventaris dengan Export Excel/PDF dan Charts
 */

echo "🚀 Memulai instalasi dependencies untuk Sistem Inventaris...\n\n";

// Cek PHP version
echo "📋 Checking PHP version...\n";
if (version_compare(PHP_VERSION, '7.4.0', '<')) {
    echo "❌ Error: PHP version harus >= 7.4.0 (Current: " . PHP_VERSION . ")\n";
    exit(1);
}
echo "✅ PHP version: " . PHP_VERSION . "\n\n";

// Cek extensions yang diperlukan
echo "📋 Checking PHP extensions...\n";
$required_extensions = ['gd', 'zip', 'xml', 'mbstring'];
$missing_extensions = [];

foreach ($required_extensions as $ext) {
    if (!extension_loaded($ext)) {
        $missing_extensions[] = $ext;
        echo "❌ Missing: " . $ext . "\n";
    } else {
        echo "✅ Found: " . $ext . "\n";
    }
}

if (!empty($missing_extensions)) {
    echo "\n❌ Error: Beberapa extension PHP tidak tersedia:\n";
    echo implode(', ', $missing_extensions) . "\n";
    echo "Silakan install extension tersebut di php.ini\n\n";
    exit(1);
}
echo "\n";

// Cek Composer
echo "📋 Checking Composer...\n";
if (!file_exists('composer.json')) {
    echo "❌ Error: composer.json tidak ditemukan\n";
    echo "Pastikan file composer.json ada di root directory\n\n";
    exit(1);
}
echo "✅ composer.json ditemukan\n\n";

// Cek apakah vendor folder sudah ada
if (is_dir('vendor')) {
    echo "📋 Vendor folder sudah ada, checking dependencies...\n";
    if (file_exists('vendor/autoload.php')) {
        echo "✅ Dependencies sudah terinstall\n\n";
        
        // Test loading classes
        echo "📋 Testing dependencies...\n";
        try {
            require_once 'vendor/autoload.php';
            
            // Test PHPSpreadsheet
            if (class_exists('PhpOffice\PhpSpreadsheet\Spreadsheet')) {
                echo "✅ PHPSpreadsheet loaded successfully\n";
            } else {
                echo "❌ PHPSpreadsheet tidak bisa di-load\n";
            }
            
            // Test TCPDF
            if (class_exists('TCPDF')) {
                echo "✅ TCPDF loaded successfully\n";
            } else {
                echo "❌ TCPDF tidak bisa di-load\n";
            }
            
        } catch (Exception $e) {
            echo "❌ Error loading dependencies: " . $e->getMessage() . "\n";
        }
        
        echo "\n🎉 Instalasi selesai! Dependencies sudah tersedia.\n";
        exit(0);
    }
}

// Install dependencies via Composer
echo "📋 Installing dependencies via Composer...\n";
echo "⚠️  Pastikan Composer sudah terinstall di sistem\n\n";

// Check if composer command is available
$composer_output = shell_exec('composer --version 2>&1');
if (strpos($composer_output, 'Composer version') === false) {
    echo "❌ Error: Composer tidak tersedia\n";
    echo "Silakan install Composer terlebih dahulu:\n";
    echo "https://getcomposer.org/download/\n\n";
    exit(1);
}

echo "✅ Composer tersedia\n";
echo "📦 Installing dependencies...\n";

// Run composer install
$output = shell_exec('composer install --no-dev --optimize-autoloader 2>&1');
echo $output;

if (strpos($output, 'Generating autoload files') !== false) {
    echo "\n✅ Dependencies berhasil diinstall!\n";
} else {
    echo "\n❌ Error saat install dependencies\n";
    echo "Output: " . $output . "\n";
    exit(1);
}

// Test installation
echo "\n📋 Testing installation...\n";
try {
    require_once 'vendor/autoload.php';
    
    // Test PHPSpreadsheet
    if (class_exists('PhpOffice\PhpSpreadsheet\Spreadsheet')) {
        echo "✅ PHPSpreadsheet: OK\n";
    } else {
        echo "❌ PHPSpreadsheet: FAILED\n";
    }
    
    // Test TCPDF
    if (class_exists('TCPDF')) {
        echo "✅ TCPDF: OK\n";
    } else {
        echo "❌ TCPDF: FAILED\n";
    }
    
} catch (Exception $e) {
    echo "❌ Error testing dependencies: " . $e->getMessage() . "\n";
    exit(1);
}

// Create necessary directories
echo "\n📋 Creating necessary directories...\n";
$directories = [
    'foto',
    'admin/modul/barang',
    'logs'
];

foreach ($directories as $dir) {
    if (!is_dir($dir)) {
        if (mkdir($dir, 0755, true)) {
            echo "✅ Created: " . $dir . "\n";
        } else {
            echo "❌ Failed to create: " . $dir . "\n";
        }
    } else {
        echo "✅ Directory exists: " . $dir . "\n";
    }
}

// Set permissions
echo "\n📋 Setting permissions...\n";
$permissions = [
    'foto' => 0755,
    'admin/modul/barang' => 0755,
    'logs' => 0755
];

foreach ($permissions as $path => $perm) {
    if (is_dir($path)) {
        if (chmod($path, $perm)) {
            echo "✅ Permissions set for: " . $path . "\n";
        } else {
            echo "❌ Failed to set permissions for: " . $path . "\n";
        }
    }
}

// Create sample .htaccess for security
echo "\n📋 Creating security files...\n";
$htaccess_content = "Options -Indexes\nDeny from all\n";
if (file_put_contents('foto/.htaccess', $htaccess_content)) {
    echo "✅ Created: foto/.htaccess\n";
} else {
    echo "❌ Failed to create: foto/.htaccess\n";
}

// Final check
echo "\n📋 Final verification...\n";
$checks = [
    'vendor/autoload.php' => 'Composer autoloader',
    'composer.json' => 'Composer configuration',
    'foto' => 'Foto directory',
    'admin/modul/barang' => 'Barang module directory'
];

$all_good = true;
foreach ($checks as $file => $description) {
    if (file_exists($file) || is_dir($file)) {
        echo "✅ " . $description . ": OK\n";
    } else {
        echo "❌ " . $description . ": MISSING\n";
        $all_good = false;
    }
}

echo "\n";
if ($all_good) {
    echo "🎉 Instalasi berhasil selesai!\n\n";
    echo "📖 Langkah selanjutnya:\n";
    echo "1. Pastikan database sudah terkonfigurasi dengan benar\n";
    echo "2. Upload foto produk ke folder 'foto/'\n";
    echo "3. Test export Excel: admin/modul/barang/export_excel.php\n";
    echo "4. Test export PDF: admin/modul/barang/export_pdf.php\n";
    echo "5. Dashboard charts sudah terintegrasi di admin/awal.php\n\n";
    
    echo "🔧 Troubleshooting:\n";
    echo "- Jika ada error, cek logs di folder 'logs/'\n";
    echo "- Pastikan memory_limit PHP >= 128M\n";
    echo "- Pastikan max_execution_time >= 300\n\n";
    
    echo "📚 Dokumentasi lengkap tersedia di: README_EXPORT_CHARTS.md\n";
} else {
    echo "❌ Instalasi tidak lengkap, silakan cek error di atas\n";
    exit(1);
}

echo "\n✨ Terima kasih telah menggunakan Sistem Inventaris!\n";
?>
