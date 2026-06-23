<?php
session_start();
include 'includes/connection.php'; // Your DB connection
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

$username_error = '';
$email_error = '';
$password_mismatch_error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password_raw = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $gender = mysqli_real_escape_string($conn, $_POST['gender']);

    if ($password_raw !== $confirm_password) {
        $password_mismatch_error = 'Passwords do not match!';
    } else {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $email_error = 'Invalid email format.';
        }

        $check_username = $conn->query("SELECT * FROM `user` WHERE username = '$username'");
        if ($check_username->num_rows > 0) {
            $username_error = 'Username already taken.';
        }

        $check_email = $conn->query("SELECT * FROM `user` WHERE email = '$email'");
        if ($check_email->num_rows > 0) {
            $email_error = 'Email already registered.';
        }

        if (empty($username_error) && empty($email_error) && empty($password_mismatch_error)) {
            // ✅ Store user data temporarily in session
            $_SESSION['pending_user'] = [
                'account_id' => mt_rand(100000, 999999),
                'username' => $username,
                'email' => $email,
                'password' => $password_raw,
                'gender' => $gender,
                //  'password' => password_hash($password_raw, PASSWORD_DEFAULT),
            ];

            // ✅ Generate OTP
            $otp = rand(100000, 999999);
            $_SESSION['otp'] = $otp;

            // ✅ Send OTP
            sendOTP($email, $otp);

            // ✅ Redirect to OTP verification
            header("Location: register_verify.php");
            exit();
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
        $mail->Password = 'uzhm qula scwr nrcg'; // Use app password
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        $mail->setFrom('ecotrade.july012025@gmail.com', 'Ecotrade Official');
        $mail->addAddress($email);
        $mail->isHTML(true);
        $mail->Subject = 'Your OTP for Registration';
        $mail->Body = "Your OTP is <b>$otp</b>. Do not share it with anyone.";

        $mail->send();
    } catch (Exception $e) {
        echo "Mailer Error: {$mail->ErrorInfo}";
    }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modern Sign Up Page</title>
    <link href="https://cdn.jsdelivr.net/npm/remixicon@2.5.0/fonts/remixicon.css" rel="stylesheet">
    <link rel="stylesheet" href="./assets/css/signup.css">
</head>

<body>
    <div class="container">
        <div class="design"></div>
        <div class="login">
            <h3 class="title">Sign Up</h3>

            <div class="form-wrapper">
                <form action="signup.php" method="POST">
                    <!-- Username Input -->
                    <div class="text-input">
                        <i class="ri-user-fill"></i>
                        <input type="text" name="username" placeholder="Username" value="<?php echo isset($_POST['username']) ? $_POST['username'] : ''; ?>" required>
                    </div>
                    <?php if ($username_error): ?>
                        <div class="error-message" style="color: red; font-size: 12px; margin-top: 5px; margin-left: 5px;">
                            <?php echo $username_error; ?>
                        </div>
                    <?php endif; ?>

                    <!-- Email Input -->
                    <div class="text-input">
                        <i class="ri-mail-fill"></i>
                        <input type="email" name="email" placeholder="Email" value="<?php echo isset($_POST['email']) ? $_POST['email'] : ''; ?>" required>
                    </div>
                    <?php if ($email_error): ?>
                        <div class="error-message" style="color: red; font-size: 12px; margin-top: 5px; margin-left: 5px;">
                            <?php echo $email_error; ?>
                        </div>
                    <?php endif; ?>

                    <!-- Password Input -->
                    <div class="text-input" style="position: relative;">
                        <i class="ri-lock-fill"></i>
                        <input type="password" name="password" id="password" placeholder="Password" minlength="8" value="<?php echo isset($_POST['password']) ? $_POST['password'] : ''; ?>" required>
                        <i class="ri-eye-line" id="toggle-password" style="position: absolute; right: 10px; top: 8px; cursor: pointer;"></i>
                    </div>

                    <!-- Confirm Password Input -->
                    <div class="text-input" style="position: relative;">
                        <i class="ri-lock-fill"></i>
                        <input type="password" name="confirm_password" id="confirm_password" placeholder="Confirm Password" minlength="8" value="<?php echo isset($_POST['confirm_password']) ? $_POST['confirm_password'] : ''; ?>" required>
                        <i class="ri-eye-line" id="toggle-confirm-password" style="position: absolute; right: 10px; top: 8px; cursor: pointer;"></i>
                    </div>
                    <?php if ($password_mismatch_error): ?>
                        <div class="error-message" style="color: red; font-size: 12px; margin-top: 5px; margin-left: 5px;">
                            <?php echo $password_mismatch_error; ?>
                        </div>
                    <?php endif; ?>

                    <!-- Gender Select -->
                    <div class="text-input">
                        <i class="ri-user-3-fill"></i>
                        <select name="gender" required>
                            <option value="">Select Gender</option>
                            <option value="Male" <?php echo (isset($_POST['gender']) && $_POST['gender'] == 'Male') ? 'selected' : ''; ?>>Male</option>
                            <option value="Female" <?php echo (isset($_POST['gender']) && $_POST['gender'] == 'Female') ? 'selected' : ''; ?>>Female</option>
                        </select>
                    </div>

                    <button type="submit" class="login-btn">SIGN UP</button>
                </form>

                <div class="forgot">
                    Already have an account? <a href="index.php" class="forgot">Login</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Script for password visibility toggle -->
    <script>
        const togglePassword = document.getElementById('toggle-password');
        const passwordField = document.getElementById('password');
        const toggleConfirmPassword = document.getElementById('toggle-confirm-password');
        const confirmPasswordField = document.getElementById('confirm_password');

        togglePassword.addEventListener('click', function () {
            const type = passwordField.type === 'password' ? 'text' : 'password';
            passwordField.type = type;
            togglePassword.classList.toggle('ri-eye-off-line');
        });

        toggleConfirmPassword.addEventListener('click', function () {
            const type = confirmPasswordField.type === 'password' ? 'text' : 'password';
            confirmPasswordField.type = type;
            toggleConfirmPassword.classList.toggle('ri-eye-off-line');
        });
    </script>
</body>

</html>
