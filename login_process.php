<?php
ob_start();
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'includes/connection.php';

$username = trim($_POST['username']);
$password = trim($_POST['password']);


// Super Admin login
$stmt = $conn->prepare("SELECT * FROM super_admin WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $admin = $result->fetch_assoc();
    if ($password === $admin['password']) {
        session_unset();  
        session_regenerate_id(true);  

        $_SESSION['admin'] = $admin['username'];
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['session_key'] = uniqid('admin_', true);  
        header("Location: /eco_trades/super_admin/super_admin_dash.php");
        exit();
    }
}

// Admin login
$stmt = $conn->prepare("SELECT * FROM admins WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $admin = $result->fetch_assoc();
    if ($password === $admin['password']) {
        // Update is_active = 1 because admin logged in
        $stmt_update = $conn->prepare("UPDATE admins SET is_active = 1 WHERE id = ?");
        $stmt_update->bind_param("i", $admin['id']);
        $stmt_update->execute();
        $stmt_update->close();

        session_unset();  
        session_regenerate_id(true); 

        $_SESSION['admin'] = $admin['username'];
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['session_key'] = uniqid('admin_', true);  
        header("Location: /eco_trades/admin/admin_dash.php");
        exit();
    }
}

// User login
$stmt = $conn->prepare("SELECT * FROM user WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();
    if ($password === $user['password']) {
        session_unset();  
        session_regenerate_id(true);  

        $_SESSION['user'] = $user['id'];  
        $_SESSION['user_name'] = $user['username'];
        $_SESSION['session_key'] = uniqid('user_', true); 
        header("Location: /eco_trades/user/user_dash.php");
        exit();
    }
}

echo "<script>alert('Invalid login.'); window.location.href = 'index.php';</script>";
exit();
ob_end_flush();
?>
