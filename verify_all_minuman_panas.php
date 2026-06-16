<?php
require 'vendor/autoload.php';
$dotenv = \Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

try {
    $pdo = new PDO(
        sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', 
            $_ENV['DB_HOST'], $_ENV['DB_PORT'], $_ENV['DB_DATABASE']),
        $_ENV['DB_USERNAME'], $_ENV['DB_PASSWORD']
    );
    
    $rows = $pdo->query("
        SELECT p.id, p.nama_produk, p.foto, p.harga, p.stok, p.berat
        FROM produk p
        WHERE p.kategori_id IN (
            SELECT id FROM kategori 
            WHERE nama_kategori = 'Minuman Panas'
        ) 
        ORDER BY p.nama_produk
    ")->fetchAll(PDO::FETCH_ASSOC);
    
    $publicPath = 'public/frontend/img_produk_baru/Foto Produk/Minuman Panas';
    $actualFiles = [];
    if (is_dir($publicPath)) {
        $files = scandir($publicPath);
        foreach ($files as $file) {
            if (preg_match('/\.(jpg|jpeg|png|webp|gif)$/i', $file)) {
                $actualFiles[strtolower($file)] = $file;
            }
        }
    }
    
    echo "=== VERIFIKASI MINUMAN PANAS ===\n\n";
    echo sprintf("%-25s | %-30s | %-15s | Harga | Stok | Berat | Status\n", 'Produk', 'File', 'Size KB');
    echo str_repeat("-", 120) . "\n";
    
    foreach ($rows as $row) {
        $fileName = $row['foto'];
        $fileKey = strtolower($fileName);
        $fileExists = isset($actualFiles[$fileKey]);
        $fileSize = 0;
        $status = $fileExists ? '✓ OK' : '✗ MISSING';
        
        if ($fileExists) {
            $filePath = $publicPath . '/' . $actualFiles[$fileKey];
            $fileSize = filesize($filePath) / 1024;
        }
        
        printf("%-25s | %-30s | %6.1f KB | %5s | %4s | %5s | %s\n",
            substr($row['nama_produk'], 0, 25),
            substr($fileName, 0, 30),
            $fileSize,
            'Rp ' . number_format($row['harga']),
            $row['stok'],
            $row['berat'].'g',
            $status
        );
    }
    
    echo "\n\nTotal products: " . count($rows) . "\n";
    echo "Total image files: " . count($actualFiles) . "\n";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
