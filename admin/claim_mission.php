<?php
session_start();
include '../includes/connection.php';

if (!isset($_SESSION['user_id'])) {
    echo "Error: User not logged in.";
    exit;
}

$user_id = $_SESSION['user_id'];
$mission_id = $_POST['mission_id'];

// Mark mission as claimed if completed
$sql = "UPDATE user_missions 
        SET is_completed = 1, completed_at = NOW() 
        WHERE user_id = ? AND mission_id = ? AND progress >= (
            SELECT goal_value FROM missions WHERE id = ?
        )";
$stmt = $conn->prepare($sql);
$stmt->bind_param("iii", $user_id, $mission_id, $mission_id);

if ($stmt->execute()) {
    // Add points to user table
    $pointsQuery = "UPDATE user u 
                    JOIN missions m ON m.id = ? 
                    SET u.points = u.points + m.reward_points 
                    WHERE u.id = ?";
    $addPoints = $conn->prepare($pointsQuery);
    $addPoints->bind_param("ii", $mission_id, $user_id);
    $addPoints->execute();

    header("Location: user_missions.php?success=1");
} else {
    echo "Error updating mission.";
}
