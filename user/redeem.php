
<?php
session_start();
require('../includes/connection.php'); // make sure this path is correct
header('Content-Type: application/json; charset=utf-8');

// Only POST allowed
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success'=>false, 'message'=>'Invalid request method.']);
    exit;
}

// Session check (you use $_SESSION['user'] in your dashboard)
if (!isset($_SESSION['user'])) {
    http_response_code(401);
    echo json_encode(['success'=>false, 'message'=>'You are not logged in.']);
    exit;
}
$user_id = intval($_SESSION['user']);

// Validate supply_id
$supply_id = isset($_POST['supply_id']) ? intval($_POST['supply_id']) : 0;
if ($supply_id <= 0) {
    http_response_code(400);
    echo json_encode(['success'=>false, 'message'=>'Invalid item selected.']);
    exit;
}

// Check if supply exists & is in stock
$stmt = $conn->prepare("SELECT id, name, quantity FROM school_supplies WHERE id = ? LIMIT 1");
$stmt->bind_param("i", $supply_id);
$stmt->execute();
$result = $stmt->get_result();
$supply = $result->fetch_assoc();
$stmt->close();

if (!$supply) {
    http_response_code(404);
    echo json_encode(['success'=>false, 'message'=>'Item not found.']);
    exit;
}

if (intval($supply['quantity']) <= 0) {
    http_response_code(400);
    echo json_encode(['success'=>false, 'message'=>'Item is out of stock.']);
    exit;
}

// Prevent duplicate pending request for same item by same user
$stmt = $conn->prepare("SELECT id FROM redemption_requests WHERE user_id = ? AND supply_id = ? AND status = 'Pending' LIMIT 1");
$stmt->bind_param("ii", $user_id, $supply_id);
$stmt->execute();
$result = $stmt->get_result();
$existing = $result->fetch_assoc();
$stmt->close();

if ($existing) {
    http_response_code(409);
    echo json_encode(['success'=>false, 'message'=>'You already have a pending request for this item.']);
    exit;
}

// Insert the pending request (points and stock are deducted only on admin approval)
$stmt = $conn->prepare("INSERT INTO redemption_requests (user_id, supply_id, status, requested_at) VALUES (?, ?, 'Pending', NOW())");
$stmt->bind_param("ii", $user_id, $supply_id);

if ($stmt->execute()) {
    echo json_encode(['success'=>true, 'message'=>'Your request was sent to the admin. Claim your prize in person.']);
} else {
    http_response_code(500);
    // For production you might return a generic message and log $conn->error to a file
    echo json_encode(['success'=>false, 'message'=>'Database error: ' . $conn->error]);
}
$stmt->close();
$conn->close();
exit;
