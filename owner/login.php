<?php
session_start();

if (isset($_GET['registered'])) {
    echo "<script>alert('Registration successful! Please login.');</script>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PG Owner Login | PG Life</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #667eea, #764ba2);
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* NAVBAR */
        .navbar {
            background: white;
            padding: 15px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .logo {
            font-size: 22px;
            font-weight: bold;
            color: #764ba2;
        }

        .nav-links a {
            margin-left: 20px;
            text-decoration: none;
            color: #333;
            font-weight: 500;
        }

        .nav-links a.active {
            color: #764ba2;
        }

        /* MAIN CONTAINER */
        .login-container {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px 20px;
        }

        .login-box {
            background: white;
            width: 100%;
            max-width: 400px;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            animation: fadeIn 0.6s ease-in-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .login-box h2 {
            text-align: center;
            margin-bottom: 10px;
            color: #333;
        }

        .subtitle {
            text-align: center;
            margin-bottom: 25px;
            color: #777;
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            font-size: 14px;
            margin-bottom: 6px;
            display: block;
            color: #555;
        }

        .form-group input {
            width: 100%;
            padding: 10px;
            border-radius: 6px;
            border: 1px solid #ccc;
            font-size: 14px;
        }

        .password-wrapper {
            position: relative;
        }

        .password-wrapper i {
            position: absolute;
            right: 10px;
            top: 38px;
            cursor: pointer;
            color: #777;
        }

        .remember {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 13px;
            margin-bottom: 20px;
        }

        .remember a {
            text-decoration: none;
            color: #764ba2;
        }

        .login-btn {
            width: 100%;
            padding: 10px;
            background: #764ba2;
            border: none;
            color: white;
            border-radius: 6px;
            font-size: 15px;
            cursor: pointer;
            transition: 0.3s;
        }

        .login-btn:hover {
            background: #5b368a;
        }

        .footer-text {
            text-align: center;
            margin-top: 20px;
            font-size: 13px;
        }

        .footer-text a {
            color: #764ba2;
            text-decoration: none;
            font-weight: 500;
        }

        .error-msg {
            background: #ffe5e5;
            color: red;
            padding: 8px;
            margin-bottom: 15px;
            border-radius: 6px;
            text-align: center;
            font-size: 13px;
        }

        footer {
            text-align: center;
            padding: 15px;
            background: white;
            font-size: 13px;
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <div class="navbar">
        <div class="logo">PGLife</div>
        <div class="nav-links">
            <a href="register.php"><i class="fas fa-user"></i> Signup</a>
            <a href="login.php" class="active"><i class="fas fa-sign-in-alt"></i> Login</a>
        </div>
    </div>

    <!-- LOGIN SECTION -->
    <div class="login-container">
        <div class="login-box">

            <h2>PG Owner Login</h2>
            <p class="subtitle">Manage your PG listings easily</p>

            <?php
            if(isset($_GET['error'])){
                echo "<div class='error-msg'>Invalid Email or Password</div>";
            }
            ?>

            <form action="login_submit.php" method="POST">

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" required autocomplete="email">
                </div>

                <div class="form-group password-wrapper">
                    <label>Password</label>
                    <input type="password" name="password" id="password" required autocomplete="current-password">
                    <i class="fas fa-eye" id="togglePassword"></i>
                </div>

                <div class="remember">
                    <label><input type="checkbox" name="remember"> Remember me</label>
                    <a href="forgot_password.php">Forgot Password?</a>
                </div>

                <button type="submit" class="login-btn">Login</button>

            </form>

            <p class="footer-text">
                Don't have an account? <a href="register.php">Register here</a>
            </p>

        </div>
    </div>

    <footer>
        &copy; 2026 PG Life | All Rights Reserved
    </footer>

<script>
    const togglePassword = document.querySelector('#togglePassword');
    const password = document.querySelector('#password');

    togglePassword.addEventListener('click', function () {
        const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
        password.setAttribute('type', type);
        this.classList.toggle('fa-eye-slash');
    });
</script>
 <div id="successToast" class="success-toast">
    <i class="fas fa-check-circle"></i>
    <span>Registration successful! Please login.</span>
</div>
 <script>
document.addEventListener("DOMContentLoaded", function () {
    const toast = document.getElementById("successToast");
    const urlParams = new URLSearchParams(window.location.search);

    if (urlParams.get("registered") === "1") {
        toast.style.display = "flex";

        setTimeout(() => {
            toast.style.display = "none";

            const url = new URL(window.location);
            url.searchParams.delete("registered");
            window.history.replaceState({}, document.title, url.pathname);
        }, 3000);
    }
});
 
 
</body>
</html>