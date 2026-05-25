<?php
$host = '127.0.0.1';
$user = 'root';
$pass = '';
$db = 'db_warso';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "========== SEARCHING FOR PRODUCT NAMES ==========\n\n";

// Search for products with various keywords
$keywords = ['Paket', 'paket', 'PAKET', 'bundle', 'Bundle', 'BUNDLE', 'Combo', 'combo', 'COMBO'];

foreach ($keywords as $kw) {
    $sql = "SELECT id, nama_produk FROM produk WHERE nama_produk LIKE '%$kw%'";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        echo "\n--- Found with keyword '$kw' ---\n";
        while($row = $result->fetch_assoc()) {
            echo $row["id"] . " - " . $row["nama_produk"] . "\n";
        }
    }
}

// Also show total count and some more products
echo "\n--- Total product count ---\n";
$sql = "SELECT COUNT(*) as total FROM produk";
$result = $conn->query($sql);
$row = $result->fetch_assoc();
echo "Total products: " . $row["total"] . "\n";

// Show last 10 products
echo "\n--- Last 10 products ---\n";
$sql = "SELECT id, nama_produk FROM produk ORDER BY id DESC LIMIT 10";
$result = $conn->query($sql);
while($row = $result->fetch_assoc()) {
    echo $row["id"] . " - " . $row["nama_produk"] . "\n";
}

$conn->close();
?>
