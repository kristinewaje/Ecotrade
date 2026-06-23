<?php
session_start();
header('Content-Type: application/json');

$conn = new mysqli("localhost", "eco_trade", "eco_trade", "eco_trade");

if ($conn->connect_error) {
    echo json_encode(["status" => "error", "message" => "DB connection failed"]);
    exit;
}

$user_id = $_SESSION['user'] ?? null;

if (!$user_id) {
    echo json_encode(["status" => "error", "message" => "not_logged_in"]);
    exit;
}

// ✅ Get the single field + value from AJAX
$field = $_POST['field'] ?? null;
$value = $_POST['value'] ?? null;

// Allowed fields (affiliation, points, total_bottles are excluded)
$allowed_fields = ["full_name", "birth_date", "gender", "username", "email", "password", "number"];

if (!$field || !in_array($field, $allowed_fields)) {
    echo json_encode(["status" => "error", "message" => "Invalid field"]);
    exit;
}

// Build dynamic SQL
$sql = "UPDATE user SET $field = ? WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("si", $value, $user_id);

if ($stmt->execute()) {
    echo json_encode(["status" => "success", "message" => "Profile updated"]);
} else {
    echo json_encode(["status" => "error", "message" => "Update failed"]);
}

$stmt->close();
$conn->close();
?>
