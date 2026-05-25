<?php
$host = '127.0.0.1';
$user = 'root';
$pass = '';
$db = 'db_warso';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "========== GAMBAR UNTUK PRODUK UTAMA ==========\n\n";

// Query for specific products
$products = ['Ayam Goreng', 'Sayur Asem', 'Teh'];

foreach ($products as $prod) {
    $sql = "SELECT fp.id, fp.foto, p.nama_produk 
            FROM foto_produk fp 
            JOIN produk p ON fp.produk_id = p.id 
            WHERE p.nama_produk LIKE '%$prod%'
            ORDER BY p.nama_produk";
    
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        echo "\n--- Produk: $prod ---\n";
        while($row = $result->fetch_assoc()) {
            echo "  Produk: " . $row["nama_produk"] . "\n";
            echo "  File Gambar: " . $row["foto"] . "\n";
        }
    } else {
        echo "\n--- Produk: $prod ---\n";
        echo "  (Tidak ada gambar)\n";
    }
}

echo "\n\n========== SEMUA PRODUK DENGAN GAMBAR ==========\n\n";

$sql = "SELECT DISTINCT p.id, p.nama_produk, COUNT(fp.id) as jumlah_gambar
        FROM produk p
        LEFT JOIN foto_produk fp ON p.id = fp.produk_id
        GROUP BY p.id, p.nama_produk
        HAVING COUNT(fp.id) > 0
        ORDER BY p.nama_produk";

$result = $conn->query($sql);

while($row = $result->fetch_assoc()) {
    echo $row["nama_produk"] . " - " . $row["jumlah_gambar"] . " gambar\n";
}

$conn->close();
?>
