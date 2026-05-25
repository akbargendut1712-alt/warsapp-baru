<?php
$host = '127.0.0.1';
$user = 'root';
$pass = '';
$db = 'db_warso';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "========== CHECKING FOTO_PRODUK TABLE ==========\n\n";

$sql = "SELECT COUNT(*) as total FROM foto_produk";
$result = $conn->query($sql);
$row = $result->fetch_assoc();
echo "Total records in foto_produk: " . $row["total"] . "\n\n";

if ($row["total"] > 0) {
    echo "Sample records:\n";
    $sql = "SELECT * FROM foto_produk LIMIT 10";
    $result = $conn->query($sql);
    while($row = $result->fetch_assoc()) {
        echo "ID: " . $row["id"] . ", Produk ID: " . $row["produk_id"] . ", Foto: " . $row["foto"] . "\n";
    }
}

$conn->close();
?>
