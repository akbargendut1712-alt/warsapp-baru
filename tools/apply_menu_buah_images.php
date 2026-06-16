<?php
// Script to normalize Menu Buah product images to JPG.
// Run: php tools/apply_menu_buah_images.php

require __DIR__ . '/../vendor/autoload.php';
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();

$sourceDir = __DIR__ . '/../public/frontend/img_produk_baru/Foto Produk/Menu Buah';
if (!is_dir($sourceDir)) {
    echo "Folder tidak ditemukan: $sourceDir\n";
    exit(1);
}

$files = array_values(array_filter(scandir($sourceDir), function ($name) use ($sourceDir) {
    return is_file($sourceDir . DIRECTORY_SEPARATOR . $name) && preg_match('/\.(jpe?g|png|webp|gif|avif)$/i', $name);
}));

if (empty($files)) {
    echo "Tidak ada file gambar di $sourceDir\n";
    exit(1);
}

define('FIX_FILE', true);

function toJpg($sourcePath, $destPath)
{
    $image = @imagecreatefromstring(file_get_contents($sourcePath));
    if (!$image) {
        return false;
    }
    if (!imagejpeg($image, $destPath, 90)) {
        imagedestroy($image);
        return false;
    }
    imagedestroy($image);
    return true;
}

foreach ($files as $file) {
    $path = $sourceDir . DIRECTORY_SEPARATOR . $file;
    $info = pathinfo($path);
    $extension = strtolower($info['extension']);
    $basename = $info['filename'];
    $target = $sourceDir . DIRECTORY_SEPARATOR . $basename . '.jpg';

    if ($extension !== 'jpg' && $extension !== 'jpeg') {
        echo "Converting $file -> " . basename($target) . "... ";
        if (!toJpg($path, $target)) {
            echo "FAILED\n";
            continue;
        }
        if ($target !== $path) {
            if (!unlink($path)) {
                echo "(failed remove source)\n";
                continue;
            }
        }
        echo "done\n";
    } elseif ($file !== basename($target)) {
        echo "Renaming $file -> " . basename($target) . "... ";
        if (!rename($path, $target)) {
            echo "FAILED\n";
            continue;
        }
        echo "done\n";
    }
}

echo "Normalization complete. Current files:\n";
$final = array_values(array_filter(scandir($sourceDir), function ($name) use ($sourceDir) {
    return is_file($sourceDir . DIRECTORY_SEPARATOR . $name) && preg_match('/\.jpg$/i', $name);
}));
foreach ($final as $file) {
    echo "- $file\n";
}
