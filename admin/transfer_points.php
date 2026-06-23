<?php
session_start();
$conn = new mysqli('localhost', 'root', '', 'eco_trade');

if ($conn->connect_error) {
    die(json_encode(['success' => false, 'message' => 'Database connection failed.']));
}

header('Content-Type: application/json');

// ✅ Ensure admin is logged in
if (!isset($_SESSION['admin_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized access.']);
    exit();
}

$data = json_decode(file_get_contents("php://input"), true);
$userId = intval($data['userId'] ?? 0);
$amount = intval($data['amount'] ?? 0);

if ($userId <= 0 || $amount <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid input.']);
    exit();
}

$admin_id = $_SESSION['admin_id'];

// ✅ Fetch admin points
$adminQuery = $conn->query("SELECT points FROM admins WHERE id = '$admin_id'");
if (!$adminQuery || $adminQuery->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'Admin not found.']);
    exit();
}

$admin = $adminQuery->fetch_assoc();
$adminPoints = intval($admin['points']);

// ✅ Check if admin has enough points
if ($adminPoints < $amount) {
    echo json_encode(['success' => false, 'message' => 'Not enough points.']);
    exit();
}

// ✅ Check if user exists (using account_id)
$userQuery = $conn->query("SELECT points FROM user WHERE account_id = '$userId'");
if (!$userQuery || $userQuery->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'User not found.']);
    exit();
}

$user = $userQuery->fetch_assoc();
$userPoints = intval($user['points']);

// ✅ Begin transaction
$conn->begin_transaction();

try {
    // Deduct from admin
    $conn->query("UPDATE admins SET points = points - $amount WHERE id = '$admin_id'");

    // Add to user (using account_id)
    $conn->query("UPDATE user SET points = points + $amount WHERE account_id = '$userId'");

    $conn->commit();
    echo json_encode(['success' => true, 'message' => 'Points transferred successfully!']);
} catch (Exception $e) {
    $conn->rollback();
    echo json_encode(['success' => false, 'message' => 'Transfer failed. Please try again.']);
}

$conn->close();
?>
