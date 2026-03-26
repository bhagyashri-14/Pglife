<?php
session_start();
require("../includes/database_connect.php");

header("Content-Type: application/json");

// Allow only POST request
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode([
        "success" => false,
        "message" => "Invalid request method"
    ]);
    exit;
}

$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

if (empty($email) || empty($password)) {
    echo json_encode([
        "success" => false,
        "message" => "Email and password are required"
    ]);
    exit;
}

// Get user by email
$sql = "SELECT * FROM users WHERE email = '$email'";
$result = mysqli_query($conn, $sql);

if (!$result || mysqli_num_rows($result) == 0) {
    echo json_encode([
        "success" => false,
        "message" => "Login failed! Invalid email or password."
    ]);
    exit;
}

$row = mysqli_fetch_assoc($result);

// 🔥 Correct way to verify hashed password
if (!password_verify($password, $row['password'])) {
    echo json_encode([
        "success" => false,
        "message" => "Login failed! Invalid email or password."
    ]);
    exit;
}

// Success
$_SESSION['user_id'] = $row['id'];
$_SESSION['full_name'] = $row['full_name'];
$_SESSION['email'] = $row['email'];

echo json_encode([
    "success" => true,
    "message" => "Login successful!"
]);

mysqli_close($conn);
?>