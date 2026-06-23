<?php
session_start();

if (isset($_SESSION['admin_id'])) {
    $admin_id = $_SESSION['admin_id'];

    $conn = new mysqli("localhost", "eco_trade", "eco_trade", "eco_trade");
    if ($conn->connect_error) {
        error_log("DB connection failed: " . $conn->connect_error);
    } else {
        // Set is_active to 0 for this admin
        $stmt = $conn->prepare("UPDATE admins SET is_active = 0 WHERE id = ?");
        $stmt->bind_param("i", $admin_id);
        $stmt->execute();
        $stmt->close();
        $conn->close();
    }
}

session_unset();
session_destroy();
header("Location: index.php");
exit();
?>
