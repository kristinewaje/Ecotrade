<?php
session_start();
include 'includes/connection.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

$modal_message = '';
$show_modal = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Step 1: Request OTP
    if (isset($_POST['request_otp'])) {
        $email = mysqli_real_escape_string($conn, $_POST['email']);

        $check_email = $conn->query("SELECT * FROM `user` WHERE email = '$email'");
        if ($check_email->num_rows == 0) {
            $modal_message = "Email not registered!";
            $show_modal = true;
        } else {
            $otp = rand(100000, 999999);
            $_SESSION['forgot_email'] = $email;
            $_SESSION['forgot_otp'] = $otp;

            sendOTP($email, $otp);

            $modal_message = "OTP sent to your email!";
            $show_modal = true;
            $_SESSION['step'] = 2; // Move to OTP step
        }
    }

    // Step 2: Verify OTP
    if (isset($_POST['verify_otp'])) {
        $user_otp = $_POST['otp'];
        if ($user_otp == $_SESSION['forgot_otp']) {
            $modal_message = "OTP verified! You can reset your password now.";
            $show_modal = true;
            $_SESSION['step'] = 3; // Move to reset password step
        } else {
            $modal_message = "Invalid OTP!";
            $show_modal = true;
        }
    }

    // Step 3: Reset Password
    if (isset($_POST['reset_password'])) {
        $password = $_POST['password'];
        $confirm_password = $_POST['confirm_password'];

        if (strlen($password) < 8) {
            $modal_message = "Password must be at least 8 characters!";
            $show_modal = true;
        } elseif ($password !== $confirm_password) {
            $modal_message = "Passwords do not match!";
            $show_modal = true;
        } else {
            $email = $_SESSION['forgot_email'];
            $stmt = $conn->prepare("UPDATE `user` SET password = ? WHERE email = ?");
            $stmt->bind_param("ss", $password, $email);

            if ($stmt->execute()) {
                $_SESSION['reset_success'] = true;
                $modal_message = "Password successfully reset!";
                $show_modal = true;

                unset($_SESSION['forgot_email']);
                unset($_SESSION['forgot_otp']);
                unset($_SESSION['step']);
            } else {
                $modal_message = "Failed to reset password.";
                $show_modal = true;
            }
        }
    }
}

function sendOTP($email, $otp) {
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'ecotrade.july012025@gmail.com';
        $mail->Password = 'uzhm qula scwr nrcg'; // App password
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        $mail->setFrom('ecotrade.july012025@gmail.com', 'Ecotrade Official');
        $mail->addAddress($email);
        $mail->isHTML(true);
        $mail->Subject = 'Your OTP for Password Reset';
        $mail->Body = "Your OTP for password reset is <b>$otp</b>. Do not share it with anyone.";

        $mail->send();
    } catch (Exception $e) {
        global $modal_message, $show_modal;
        $modal_message = "Mailer Error: {$mail->ErrorInfo}";
        $show_modal = true;
    }
}

$step = $_SESSION['step'] ?? 1;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Forgot Password | Ecotrade</title>
<link rel="stylesheet" href="forgot_password.css">
</head>
<body>

<div class="container">
<?php if ($step == 1): ?>
<form method="POST" class="form-card">
    <h2>Forgot Password</h2>
    <input type="email" name="email" placeholder="Enter your registered email" required>
    <button type="submit" name="request_otp">Send OTP</button>
</form>

<?php elseif ($step == 2): ?>
<form method="POST" class="form-card">
    <h2>Verify OTP</h2>
    <input type="text" name="otp" placeholder="Enter OTP" required>
    <button type="submit" name="verify_otp">Verify OTP</button>
</form>

<?php elseif ($step == 3): ?>
<form method="POST" class="form-card">
    <h2>Reset Password</h2>
    <input type="password" name="password" placeholder="New Password (min 8 chars)" required>
    <input type="password" name="confirm_password" placeholder="Confirm Password" required>
    <button type="submit" name="reset_password">Reset Password</button>
</form>
<?php endif; ?>
</div>

<!-- Modal -->
<div id="modal" class="modal">
  <div class="modal-content">
    <p><?= htmlspecialchars($modal_message) ?></p>
    <button 
    <?php 
    if (isset($_SESSION['reset_success']) && $_SESSION['reset_success'] === true) {
        echo 'onclick="window.location.href=\'index.php\'"';
        unset($_SESSION['reset_success']);
    } else {
        echo 'onclick="document.getElementById(\'modal\').style.display=\'none\'"';
    }
    ?>
    >OK</button>
  </div>
</div>

<!-- Modal Script -->
<script>
<?php if ($show_modal && $_SERVER['REQUEST_METHOD'] === 'POST'): ?>
document.getElementById('modal').style.display = 'flex';
<?php endif; ?>
</script>

</body>
</html>
