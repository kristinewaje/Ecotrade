<?php
$conn = new mysqli("127.0.0.1", "root", "", "eco_trade", 3306);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
echo "Connected successfully!";
?>
