<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once "../includes/database_connect.php";

$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

if ($email === '' || $password === '') {
    die("Email and password required");
}

// 1. Pehle query define karein (YAHAN ERROR THA)
$query = "SELECT owner_id, password FROM owners WHERE email = ?";

// 2. Prepare karein
$stmt = mysqli_prepare($conn, $query);

if (!$stmt) {
    die("Query Error: " . mysqli_error($conn));
}

// 3. Bind aur Execute karein
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

// 4. Data fetch karein (FETCH PEHLE HONA CHAHIYE)
if ($row = mysqli_fetch_assoc($result)) {
    // 5. Password verify karein
    if (password_verify($password, $row['password'])) {
        // 6. Session set karein
        $_SESSION['owner_id'] = $row['owner_id'];
        header("Location: dashboard.php");
        exit;
    } else {
        echo "Wrong password";
    }
} else {
    echo "Email not found";
}
?>