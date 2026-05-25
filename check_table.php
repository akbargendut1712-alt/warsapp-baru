<?php
$host = '127.0.0.1';
$user = 'root';
$pass = '';
$db = 'db_warso';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// First, let's check the table structure
$sql = "DESCRIBE foto_produk";
$result = $conn->query($sql);

echo "Columns in foto_produk table:\n";
echo str_repeat("-", 50) . "\n";
while($row = $result->fetch_assoc()) {
    echo $row["Field"] . " (" . $row["Type"] . ")\n";
}

$conn->close();
?>
