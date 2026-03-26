<?php
session_start();


if (!isset($_SESSION['user_id'])) {
    echo "<script>
        alert('Please login first to chat with owner');
        window.location='index.php';
    </script>";
    exit();
}
require "includes/database_connect.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

if (!isset($_GET['property_id'])) {
    die("Property ID is missing.");
}

$student_id = $_SESSION['user_id'];
$property_id = (int) $_GET['property_id'];

/* Fetch owner_id from properties table */
$sql = "SELECT owner_id FROM properties WHERE id = $property_id";
$result = mysqli_query($conn, $sql);

if (!$result || mysqli_num_rows($result) == 0) {
    die("Property not found.");
}

$property = mysqli_fetch_assoc($result);
$owner_id = (int) $property['owner_id'];

if ($owner_id <= 0) {
    die("Owner not assigned to this property.");
}

/* Check if chat already exists */
$check_chat = "
    SELECT id 
    FROM chats 
    WHERE property_id = $property_id 
      AND student_id = $student_id 
      AND owner_id = $owner_id
";
$check_result = mysqli_query($conn, $check_chat);

if ($check_result && mysqli_num_rows($check_result) > 0) {
    $chat = mysqli_fetch_assoc($check_result);
    $chat_id = $chat['id'];
} else {
    $insert_chat = "
        INSERT INTO chats (property_id, student_id, owner_id) 
        VALUES ($property_id, $student_id, $owner_id)
    ";
    if (!mysqli_query($conn, $insert_chat)) {
        die("Unable to create chat: " . mysqli_error($conn));
    }
    $chat_id = mysqli_insert_id($conn);
}

header("Location: view_student_chat.php?chat_id=$chat_id");
exit();
?>