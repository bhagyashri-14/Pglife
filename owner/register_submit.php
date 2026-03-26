<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once "../includes/database_connect.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Invalid request");
}

$name     = $_POST['name'] ?? '';
$email    = $_POST['email'] ?? '';
$phone    = $_POST['phone'] ?? '';
$password = $_POST['password'] ?? '';

if ($name === '' || $email === '' || $phone === '' || $password === '') {
    die("Form data missing");
}

/* Check if email already exists */

$check_sql = "SELECT owner_id FROM owners WHERE email = ?";
$check_stmt = mysqli_prepare($conn, $check_sql);
mysqli_stmt_bind_param($check_stmt, "s", $email);
mysqli_stmt_execute($check_stmt);
mysqli_stmt_store_result($check_stmt);

if (mysqli_stmt_num_rows($check_stmt) > 0) {
    echo "<script>
            alert('Email already registered. Please login.');
            window.location='login.php';
          </script>";
    exit;
}

/* Hash password */

$hashed_password = password_hash($password, PASSWORD_DEFAULT);

/* Insert owner */

$sql = "INSERT INTO owners (name, email, phone, password)
        VALUES (?, ?, ?, ?)";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "ssss",
    $name,
    $email,
    $phone,
    $hashed_password
);

if (mysqli_stmt_execute($stmt)) {
    header("Location: login.php?registered=1");
    exit;
} 
else {
    echo "ERROR: " . mysqli_error($conn);
}
?>