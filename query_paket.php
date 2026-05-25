<?php
$host = '127.0.0.1';
$user = 'root';
$pass = '';
$db = 'db_warso';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT fp.id, fp.foto, p.nama_produk 
        FROM foto_produk fp 
        JOIN produk p ON fp.produk_id = p.id 
        WHERE p.nama_produk LIKE '%Paket%'
        ORDER BY p.nama_produk";

$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "\n========== GAMBAR PRODUK PAKET ==========\n\n";
    while($row = $result->fetch_assoc()) {
        echo "Produk: " . $row["nama_produk"] . "\n";
        echo "File Gambar: " . $row["foto"] . "\n";
        echo "---\n";
    }
} else {
    echo "No products with 'Paket' found.\n";
}

$conn->close();
?>
