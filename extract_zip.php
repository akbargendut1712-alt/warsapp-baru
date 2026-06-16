<?php
$zip = new ZipArchive();
if ($zip->open('Minuman Panas.zip') === TRUE) {
    $zip->extractTo('temp_extract');
    
    echo "Files in zip:\n\n";
    for ($i = 0; $i < $zip->numFiles; $i++) {
        $name = $zip->getNameIndex($i);
        if (preg_match('/\.(jpg|jpeg|png|webp|gif)$/i', $name)) {
            echo basename($name) . "\n";
        }
    }
    $zip->close();
} else {
    echo "Failed to open zip file\n";
}
