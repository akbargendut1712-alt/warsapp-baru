<?php
// Script to apply Minuman Dingin product images and populate the database.
// Run: php tools/apply_minuman_dingin_images.php

require __DIR__ . '/../vendor/autoload.php';
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();

$sourceDir = __DIR__ . '/../public/frontend/img_produk_baru/Foto Produk/Minuman Dingin';
if (!is_dir($sourceDir)) {
    echo "Folder tidak ditemukan: $sourceDir\n";
    exit(1);
}

$products = [
    'Es Jeruk Manis.jpg' => ['harga' => 20000, 'detail' => 'Es jeruk manis dingin dengan potongan jeruk segar, minuman sempurna untuk melepas dahaga.'],
    'Es Jeruk Nipis.jpg' => ['harga' => 20000, 'detail' => 'Es jeruk nipis segar dengan rasa asam manis, cocok untuk menghilangkan panas.'],
    'Es Pala.jpg' => ['harga' => 15000, 'detail' => 'Es pala manis dan harum, minuman dingin khas yang menyegarkan.'],
    'Es Mangga.jpg' => ['harga' => 15000, 'detail' => 'Es mangga dengan rasa buah asli yang manis dan segar, sempurna untuk cuaca panas.'],
    'Es Cappuccino.jpg' => ['harga' => 18000, 'detail' => 'Es cappuccino dingin dengan busa kopi lembut dan rasa kopi premium.'],
    'Es Milo.jpg' => ['harga' => 18000, 'detail' => 'Es Milo dingin kaya cokelat, cocok untuk anak-anak dan penggemar Milo.'],
    'Es Lemon Tea.jpg' => ['harga' => 18000, 'detail' => 'Es lemon tea segar dengan perpaduan teh dan lemon, minuman dingin yang menyegarkan.'],
    'Es Kopi Mix.jpg' => ['harga' => 18000, 'detail' => 'Es kopi mix dingin dengan perpaduan kopi dan susu yang lezat.'],
    'Es Teh Tarik.jpg' => ['harga' => 18000, 'detail' => 'Es teh tarik dingin dengan busa teh yang creamy dan rasa manis pas.'],
    'Es Kopi Hitam.jpg' => ['harga' => 13000, 'detail' => 'Es kopi hitam dingin pekat dan segar, pilihan untuk pecinta kopi sejati.'],
    'Es Teh Manis.jpg' => ['harga' => 10000, 'detail' => 'Es teh manis dingin dengan rasa teh segar dan gula yang pas.'],
    'Es Teh Tawar.jpg' => ['harga' => 5000, 'detail' => 'Es teh tawar dingin, sederhana dan menyegarkan tanpa tambahan gula.'],
];

$files = array_values(array_filter(scandir($sourceDir), function ($name) use ($sourceDir) {
    return is_file($sourceDir . DIRECTORY_SEPARATOR . $name) && preg_match('/\.(jpe?g|png|webp|gif|avif)$/i', $name);
}));

if (count($files) === 0) {
    echo "Tidak ada file gambar di $sourceDir\n";
    exit(1);
}

function convertToJpg(string $sourcePath, string $targetPath): bool
{
    $data = file_get_contents($sourcePath);
    if ($data === false) {
        return false;
    }
    $image = @imagecreatefromstring($data);
    if (!$image) {
        return false;
    }
    $result = imagejpeg($image, $targetPath, 90);
    imagedestroy($image);
    return $result;
}

$normalizedMap = [];
foreach ($files as $file) {
    $path = $sourceDir . DIRECTORY_SEPARATOR . $file;
    $info = pathinfo($file);
    $expectedName = $info['filename'];
    $expectedName = preg_replace('/\s+/', ' ', trim($expectedName));
    $expectedName = mb_convert_case($expectedName, MB_CASE_TITLE, 'UTF-8');
    $expectedName = str_replace('Es ', 'Es ', $expectedName);
    $expectedName = str_replace('Teh ', 'Teh ', $expectedName);
    $expectedName = str_replace('Kopi ', 'Kopi ', $expectedName);
    $targetFile = $expectedName . '.jpg';

    if (strtolower($info['extension']) !== 'jpg' && strtolower($info['extension']) !== 'jpeg') {
        $targetPath = $sourceDir . DIRECTORY_SEPARATOR . $targetFile;
        echo "Converting $file -> $targetFile... ";
        if (!convertToJpg($path, $targetPath)) {
            echo "failed\n";
            continue;
        }
        echo "done\n";
        if ($targetFile !== $file) {
            unlink($path);
        }
        $normalizedMap[$targetFile] = $targetFile;
    } else {
        if ($file !== $targetFile) {
            rename($path, $sourceDir . DIRECTORY_SEPARATOR . $targetFile);
        }
        $normalizedMap[$targetFile] = $targetFile;
    }
}

try {
    $pdo = new PDO(
        sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
            $_ENV['DB_HOST'], $_ENV['DB_PORT'], $_ENV['DB_DATABASE']),
        $_ENV['DB_USERNAME'], $_ENV['DB_PASSWORD']
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $pdo->prepare("SELECT id FROM kategori WHERE nama_kategori = 'Minuman Dingin' LIMIT 1");
    $stmt->execute();
    $kategoriId = $stmt->fetchColumn();
    if (!$kategoriId) {
        $stmt = $pdo->prepare("INSERT INTO kategori (nama_kategori, created_at, updated_at) VALUES ('Minuman Dingin', NOW(), NOW())");
        $stmt->execute();
        $kategoriId = $pdo->lastInsertId();
    }

    $created = 0;
    foreach ($products as $fileName => $meta) {
        if (!isset($normalizedMap[$fileName])) {
            echo "WARN: file tidak ditemukan untuk produk $fileName\n";
            continue;
        }

        $productName = pathinfo($fileName, PATHINFO_FILENAME);

        $existing = $pdo->prepare('SELECT id FROM produk WHERE nama_produk = ? LIMIT 1');
        $existing->execute([$productName]);
        if ($existing->fetchColumn()) {
            echo "SKIP: produk sudah ada -> $productName\n";
            continue;
        }

        $stmt = $pdo->prepare(
            'INSERT INTO produk (kategori_id, user_id, status, nama_produk, detail, harga, stok, berat, foto, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())'
        );
        $stmt->execute([
            $kategoriId,
            1,
            1,
            $productName,
            $meta['detail'],
            $meta['harga'],
            30,
            300,
            $fileName,
        ]);
        echo "Created product: $productName\n";
        $created++;
    }

    echo "Done. Products created: $created\n";
    echo "Pastikan folder gambar sekarang berisi file .jpg untuk Minuman Dingin.\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    exit(1);
}
