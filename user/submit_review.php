<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: /eco_trades/index.php");
    exit();
}
include '../includes/connection.php';

$user_id = $_SESSION['user'];
$rating  = isset($_POST['rating']) ? intval($_POST['rating']) : 0;
$comment = trim($_POST['comment']);

if ($rating >= 1 && $rating <= 5 && $comment !== '') {
    $stmt = $conn->prepare("INSERT INTO reviews (user_id, rating, comment) VALUES (?, ?, ?)");
    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }
    $stmt->bind_param("iis", $user_id, $rating, $comment);
    if (!$stmt->execute()) {
        die("Execute failed: " . $stmt->error);
    }
    $stmt->close();
}

header("Location: user_rating.php");
exit();
