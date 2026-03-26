<?php
session_start();
require_once("includes/database_connect.php");

// Redirect if not logged in
if (!isset($_SESSION["user_id"])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION["user_id"];

// Fetch current user details
$query = "SELECT full_name, email, phone, college_name FROM users WHERE id = $user_id";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $full_name = mysqli_real_escape_string($conn, $_POST["full_name"]);
    $email     = mysqli_real_escape_string($conn, $_POST["email"]);
    $phone     = mysqli_real_escape_string($conn, $_POST["phone"]);
    $college   = mysqli_real_escape_string($conn, $_POST["college_name"]);

    $update_query = "UPDATE users 
                     SET full_name='$full_name', email='$email', phone='$phone', college_name='$college' 
                     WHERE id=$user_id";

    if (mysqli_query($conn, $update_query)) {
        $_SESSION["success"] = "Profile updated successfully!";
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Error updating profile: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Profile</title>
    <link rel="stylesheet" href="css/dashboard.css">
    <style>
        body {
            height: 100vh;
            display: flex;
            justify-content: center;   /* Horizontal center */
            align-items: center;       /* Vertical center */
            background: #f0f2f5;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .container {
            width: 100%;
            max-width: 500px;
            padding: 20px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #3b71fe;
        }
        label {
            display: block;
            margin-top: 10px;
            font-weight: bold;
        }
        input {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .btn-group {
            margin-top: 20px;
            display: flex;
            justify-content: space-between;
        }
        .btn {
            flex: 1;
            padding: 10px 15px;
            background: #3b71fe;
            color: white;
            border: none;
            border-radius: 5px;
            text-align: center;
            cursor: pointer;
            margin: 0 5px;
        }
        .btn:hover {
            background: #2a52c4;
        }
        .btn.cancel {
            background: #999;
        }
        .btn.cancel:hover {
            background: #666;
        }
        .error {
            color: red;
            margin-bottom: 10px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Edit Profile</h2>
        <?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>
        <form method="POST">
            <label>Full Name:</label>
            <input type="text" name="full_name" value="<?php echo htmlspecialchars($user['full_name']); ?>" required>

            <label>Email:</label>
            <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>

            <label>Phone:</label>
            <input type="text" name="phone" value="<?php echo htmlspecialchars($user['phone']); ?>" required>

            <label>College:</label>
            <input type="text" name="college_name" value="<?php echo htmlspecialchars($user['college_name']); ?>" required>

            <div class="btn-group">
                <button type="submit" class="btn">Save Changes</button>
                <a href="dashboard.php" class="btn cancel">Cancel</a>
            </div>
        </form>
    </div>
</body>
</html>