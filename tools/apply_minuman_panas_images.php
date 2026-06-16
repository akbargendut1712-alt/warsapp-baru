<?php
// Script to move user-provided images into the Minuman Panas product folder
// Place your new images in: uploads/minuman_panas/
// Then run: php tools/apply_minuman_panas_images.php

require __DIR__ . '/../vendor/autoload.php';
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();

$srcDir = __DIR__ . '/../uploads/minuman_panas';
$destDir = __DIR__ . '/../public/frontend/img_produk_baru/Foto Produk/Minuman Panas';
$backupDir = __DIR__ . '/../public/frontend/img_produk_baru/Foto Produk/Minuman Panas_backup_' . date('Ymd_His');

if (!is_dir($srcDir)) {
    echo "Source folder not found: $srcDir\n";
    echo "Please upload your images into $srcDir and re-run this script.\n";
    exit(1);
}

$expected = [
    'Cappucino Panas.jpg',
    'Drip Warso.jpg',
    'Jeruk Manis Panas.jpg',
    'Jeruk Nipis Panas.png',
    'Kopi Hitam Panas.jpg',
    'Kopi Mix Panas.jpg',
    'Kopi Susu Panas.webp',
    'Milo Panas.jpg',
    'Teh Susu Panas.jpg',
    'Teh Tarik Panas.jpg',
    'Teh Tawar Panas.jpg',
];

// Collect source images (common extensions)
$files = array_values(array_filter(scandir($srcDir), function($f) use ($srcDir){
    return is_file($srcDir . '/' . $f) && preg_match('/\.(jpe?g|png|webp|gif)$/i', $f);
}));

if (count($files) === 0) {
    echo "No image files found in $srcDir\n";
    exit(1);
}

// Sort files by name to have deterministic order (user can prefix numbers)
natcasesort($files);
$files = array_values($files);

echo "Found " . count($files) . " image(s) in uploads folder.\n";

// Create backup of existing destination files
if (!is_dir($backupDir)) mkdir($backupDir, 0755, true);
foreach ($expected as $fname) {
    $path = $destDir . '/' . $fname;
    if (is_file($path)) {
        copy($path, $backupDir . '/' . $fname);
    }
}

echo "Backup of current Minuman Panas images written to: $backupDir\n";

// Map and copy
$mapping = [];
for ($i = 0; $i < count($expected); $i++) {
    if (!isset($files[$i])) break;
    $src = $srcDir . '/' . $files[$i];
    $dst = $destDir . '/' . $expected[$i];

    if (!is_dir($destDir)) mkdir($destDir, 0755, true);

    if (!copy($src, $dst)) {
        echo "Failed to copy $src -> $dst\n";
    } else {
        $mapping[$files[$i]] = $expected[$i];
        echo "Copied: $files[$i] -> $expected[$i]\n";
    }
}

if (count($mapping) === 0) {
    echo "No files were copied. Check permissions.\n";
    exit(1);
}

// Update database foto fields for Minuman Panas products (optional)
try {
    $pdo = new PDO(
        sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', 
            $_ENV['DB_HOST'], $_ENV['DB_PORT'], $_ENV['DB_DATABASE']),
        $_ENV['DB_USERNAME'], $_ENV['DB_PASSWORD']
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    foreach ($mapping as $orig => $target) {
        // Attempt to update by product name matching the expected name (target without extension might match),
        // fallback: update all Minuman Panas products who currently have old filename
        $basenameNoExt = pathinfo($target, PATHINFO_FILENAME);
        // Try update by product name heuristic: product name contains first word of filename
        $words = preg_split('/[ _-]+/', $basenameNoExt);
        $like = $words[0] ?? '';
        if ($like) {
            $stmt = $pdo->prepare("UPDATE produk SET foto = ? WHERE kategori_id IN (SELECT id FROM kategori WHERE nama_kategori='Minuman Panas') AND LOWER(nama_produk) LIKE ? LIMIT 1");
            $stmt->execute([$target, '%' . strtolower($like) . '%']);
        }
    }
    echo "Database update attempts completed (heuristic). Verify entries in DB if needed.\n";
} catch (Exception $e) {
    echo "DB update skipped: " . $e->getMessage() . "\n";
}

echo "Done. Please check the frontend product pages.\n";
