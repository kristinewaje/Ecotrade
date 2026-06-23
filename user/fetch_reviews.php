<?php
session_start();
include '../includes/connection.php';

header('Content-Type: application/json');

// Fetch latest 20 reviews
$sql = "SELECT r.rating, r.comment, u.username, r.created_at
        FROM reviews r
        JOIN user u ON r.user_id = u.id
        ORDER BY r.created_at DESC
        LIMIT 20";

$result = $conn->query($sql);
$reviews = [];

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $reviews[] = [
            'rating' => (int)$row['rating'],
            'comment' => htmlspecialchars($row['comment']),
            'username' => htmlspecialchars($row['username']),
            'created_at' => date("M d, Y h:i A", strtotime($row['created_at']))
        ];
    }
}
echo json_encode($reviews);
exit;
