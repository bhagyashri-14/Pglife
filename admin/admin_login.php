<?php
session_start();
require("../includes/database_connect.php");

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $userid = mysqli_real_escape_string($conn, $_POST['username']); // form field is "username"
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Simple check (replace with hashed password in production)
    $sql = "SELECT * FROM admin WHERE userid='$userid' AND password='$password'";
    $result = mysqli_query($conn, $sql);
    $admin = mysqli_fetch_assoc($result);

    if ($admin) {
        $_SESSION['is_admin'] = true;
        $_SESSION['admin_id'] = $admin['id'];

        // ✅ Show success message and redirect
        echo "<script>
                alert('Login successful!');
                window.location.href = 'pending_pgs.php';
              </script>";
        exit;
    } else {
        $error = "Invalid credentials!";
    }
}
?> <!-- ✅ Close PHP before HTML starts -->

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Login</title>
  <style>
    body {
      font-family: "Segoe UI", Arial, sans-serif;
      background: #f9f9f9;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }
    .login-card {
      background: #fff;
      padding: 40px;
      border-radius: 12px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.2);
      width: 350px;
      text-align: center;
      border-top: 6px solid #ff6b6b;
      animation: fadeIn 0.6s ease;
    }
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }
    .login-card h2 {
      margin-bottom: 25px;
      color: #333;
      font-size: 22px;
      font-weight: 600;
    }
    .login-card input {
      width: 100%;
      padding: 12px;
      margin: 10px 0;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 14px;
      outline: none;
      transition: border-color 0.3s ease, box-shadow 0.3s ease;
    }
    .login-card input:focus {
      border-color: #3b71fe;
      box-shadow: 0 0 6px rgba(59,113,254,0.4);
    }
    .login-card button {
      width: 100%;
      padding: 12px;
      background: linear-gradient(135deg, #3b71fe, #6dd5ed);
      border: none;
      border-radius: 8px;
      color: #fff;
      font-size: 16px;
      cursor: pointer;
      transition: opacity 0.3s ease;
      margin-top: 15px;
    }
    .login-card button:hover {
      opacity: 0.9;
    }
    .error {
      color: #ff4d4d;
      margin-bottom: 10px;
      font-size: 14px;
    }
  </style>
</head>
<body>
  <div class="login-card">
    <h2>Admin Login</h2>
    <?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>
    <form method="POST">
      <input type="text" name="username" placeholder="User ID" required>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit">Login</button>
    </form>
  </div>
</body>
</html>