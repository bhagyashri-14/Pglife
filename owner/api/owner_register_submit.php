<?php
require_once "../../includes/database_connect.php";

$full_name = $_POST['full_name'] ?? '';
$email     = $_POST['email'] ?? '';
$phone     = $_POST['phone'] ?? '';
$password  = $_POST['password'] ?? '';

if (!$full_name || !$email || !$phone || !$password) {
    die("All fields are required");
}

$hashed_password = password_hash($password, PASSWORD_DEFAULT);

$sql = "INSERT INTO owners (full_name, email, phone, password)
        VALUES ('$full_name', '$email', '$phone', '$hashed_password')";

if (mysqli_query($conn, $sql)) {
    header("Location: ../login.php?registered=1");
    exit;
} else {
    echo "Database Error: " . mysqli_error($conn);
}