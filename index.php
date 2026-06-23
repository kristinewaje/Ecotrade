<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EcoTrade — Sign In</title>
    <link href="https://cdn.jsdelivr.net/npm/remixicon@2.5.0/fonts/remixicon.css" rel="stylesheet">
    <link rel="stylesheet" href="./assets/css/index_style.css">
</head>

<body>
    <div class="container">

        <div class="design">
            <div class="design-content">
                <div class="brand-mark">
                    <i class="ri-leaf-line"></i>
                </div>
                <h1 class="brand-name">EcoTrade</h1>
                <p class="brand-tagline">Sustainable commerce,<br>smarter choices.</p>
                <ul class="feature-list">
                    <li><i class="ri-checkbox-circle-line"></i> Track your eco-impact</li>
                    <li><i class="ri-checkbox-circle-line"></i> Verified green merchants</li>
                    <li><i class="ri-checkbox-circle-line"></i> Carbon-neutral deliveries</li>
                </ul>
            </div>
            <div class="design-circles">
                <span class="circle c1"></span>
                <span class="circle c2"></span>
                <span class="circle c3"></span>
            </div>
        </div>

        <div class="login">
            <div class="login-inner">
                <div class="login-header">
                    <span class="mobile-logo"><i class="ri-leaf-line"></i> EcoTrade</span>
                    <h3 class="title">Welcome back</h3>
                    <p class="subtitle">Sign in to your account</p>
                </div>

                <form action="login_process.php" method="POST">
                    <div class="text-input">
                        <i class="ri-user-line"></i>
                        <input type="text" name="username" placeholder="Username" required>
                    </div>

                    <div class="text-input">
                        <i class="ri-lock-line"></i>
                        <input type="password" id="password" name="password" placeholder="Password" required>
                        <i id="togglePassword" class="ri-eye-line toggle-pw"></i>
                    </div>

                    <button type="submit" class="login-btn">
                        Sign in <i class="ri-arrow-right-line"></i>
                    </button>
                </form>

                <a href="forgot_password.php" class="forgot">Forgot your password?</a>

                <div class="divider"><span>or</span></div>

                <div class="create">
                    <span>Don't have an account?</span>
                    <a href="signup.php" class="create-link">Create one <i class="ri-arrow-right-line"></i></a>
                </div>
            </div>
        </div>

    </div>

    <script>
        const togglePassword = document.getElementById('togglePassword');
        const password = document.getElementById('password');

        togglePassword.addEventListener('click', () => {
            const type = password.type === 'password' ? 'text' : 'password';
            password.type = type;
            togglePassword.classList.toggle('ri-eye-line');
            togglePassword.classList.toggle('ri-eye-off-line');
        });
    </script>
</body>

</html>