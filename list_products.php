<?php
$host = '127.0.0.1';
$user = 'root';
$pass = '';
$db = 'db_warso';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "========== ALL PRODUCTS IN DATABASE ==========\n\n";

$sql = "SELECT id, nama_produk FROM produk LIMIT 20";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo $row["id"] . " - " . $row["nama_produk"] . "\n";
    }
} else {
    echo "No products found.\n";
}

$conn->close();
?>
