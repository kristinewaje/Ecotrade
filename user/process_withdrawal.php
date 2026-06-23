<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user'])) {
    die("User not logged in.");
}

$userId = $_SESSION['user'];  // This is the correct session variable

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $userName = $_POST['userName'];
    $userNumber = $_POST['userNumber'];
    $amount = intval($_POST['amount']);
    $requiredPoints = $amount * 20;

    // Connect to DB
    require_once __DIR__ . '/../includes/connection.php';

    // Check current points
    $stmt = $conn->prepare("SELECT points FROM user WHERE id = ?");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $stmt->bind_result($currentPoints);
    $stmt->fetch();
    $stmt->close();

    if ($requiredPoints > $currentPoints) {
        echo "Insufficient points.";
    } else {
        // Deduct points
        $stmt = $conn->prepare("UPDATE user SET points = points - ? WHERE id = ?");
        $stmt->bind_param("ii", $requiredPoints, $userId);
        $stmt->execute();
        $stmt->close();

        // Optionally record the cashout
        $stmt = $conn->prepare("INSERT INTO cashout_request (user_id, amount, points_required, status, requested_at, user_number, requested_name)
            VALUES (?, ?, ?, 'pending', NOW(), ?, ?)");
        $stmt->bind_param("iiiss", $userId, $amount, $requiredPoints, $userNumber, $userName);
        $stmt->execute();
        $stmt->close();

        echo "Cashout request submitted successfully.";
    }

    $conn->close();
}
?>
