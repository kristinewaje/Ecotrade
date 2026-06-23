<?php
session_start();
require '../includes/connection.php';

if (!isset($_SESSION['user'])) {
    header("Location: ../index.php");
    exit();
}

$userId = $_SESSION['user'];
$avatar  = $_POST['avatar'] ?? 'default.png'; // only filename

$stmt = $conn->prepare("UPDATE user SET avatar = ? WHERE id = ?");
$stmt->bind_param("si", $avatar, $userId);
$stmt->execute();

header("Location: user_setting.php");


exit();
