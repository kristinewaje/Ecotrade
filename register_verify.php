<?php
session_start();
include 'includes/connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $enteredOTP = $_POST["otp"];

    if ($enteredOTP == $_SESSION['otp']) {
        // ✅ Get user data from session
        $user = $_SESSION['pending_user'];
        $account_id = $user['account_id'];
        $username = $user['username'];
        $email = $user['email'];
        $password_hashed = $user['password'];
        $gender = $user['gender'];

        // ✅ Insert into DB
        $sql = "INSERT INTO `user` (account_id, username, email, password, gender) 
                VALUES ('$account_id', '$username', '$email', '$password_hashed', '$gender')";

        if ($conn->query($sql) === TRUE) {
            unset($_SESSION['otp']);
            unset($_SESSION['pending_user']);
            echo "<script>alert('Registration successful!'); window.location.href = 'index.php';</script>";
            exit();
        } else {
            echo "<script>alert('Database Error: " . addslashes($conn->error) . "');</script>";
        }
    } else {
        echo "<div class='error'>Incorrect OTP. Please try again.</div>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>OTP Verification</title>
    <link rel="stylesheet" href="./assets/css/register_verify.css">
</head>
<body>
    <div class="Login">
        <h1>OTP Verification</h1>
        <form method="post">
            <div class="form-group">
                <label for="otp">Enter the 6-digit code sent to your email:</label>
                <input type="text" name="otp" id="otp" placeholder="One Time Password" required> 
                <button type="submit" class="Login-button" name="verify">Verify</button>
            </div>
        </form>
          <!-- Countdown Timer Display -->
        <p id="countdown-text">This code will expire in <span id="countdown">00:00</span></p>
    </div>

    <!-- Countdown Script -->
    <script>
    const countdownElement = document.getElementById("countdown");
    const EXPIRY_KEY = "otp_expiry_time";

    function updateCountdown() {
        const now = new Date().getTime();
        const timeLeft = expiryTime - now;

        if (timeLeft <= 0) {
            clearInterval(timer);
            localStorage.removeItem(EXPIRY_KEY);
            window.location.href = "signup.php";
            return;
        }

        const minutes = Math.floor((timeLeft / 1000) / 60);
        const seconds = Math.floor((timeLeft / 1000) % 60);
        countdownElement.textContent = 
            `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
    }

    // Set expiry time if not already set
    let expiryTime = localStorage.getItem(EXPIRY_KEY);
    if (!expiryTime) {
        expiryTime = new Date().getTime() + 1 * 60 * 1000;
        localStorage.setItem(EXPIRY_KEY, expiryTime);
    } else {
        expiryTime = parseInt(expiryTime);
    }

    // Initial display without subtracting a second too early
    updateCountdown();
    const timer = setInterval(updateCountdown, 1000);
</script>



</body>

</html>
