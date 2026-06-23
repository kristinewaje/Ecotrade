<?php
$conn = new mysqli('localhost', 'root', '', 'eco_trade');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
