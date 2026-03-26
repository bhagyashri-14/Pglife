<?php
session_start();
require "../includes/database_connect.php";

if (!isset($_POST['chat_id']) || !isset($_POST['message']) || !isset($_POST['sender_type'])) {
    die("Invalid request.");
}

$chat_id = (int) $_POST['chat_id'];
$sender_type = $_POST['sender_type'];
$message = trim($_POST['message']);

if ($message === '') {
    die("Message cannot be empty.");
}

$message = mysqli_real_escape_string($conn, $message);

if ($sender_type === 'student') {
    if (!isset($_SESSION['user_id'])) {
        die("Student not logged in.");
    }
    $sender_id = (int) $_SESSION['user_id'];

    $insert_sql = "
        INSERT INTO messages (chat_id, sender_type, sender_id, message, is_read)
        VALUES ($chat_id, 'student', $sender_id, '$message', 0)
    ";
    mysqli_query($conn, $insert_sql);

    header("Location: ../chat.php?chat_id=" . $chat_id);
    exit();
}

if ($sender_type === 'owner') {
    if (!isset($_SESSION['owner_id'])) {
        die("Owner not logged in.");
    }
    $sender_id = (int) $_SESSION['owner_id'];

    $insert_sql = "
        INSERT INTO messages (chat_id, sender_type, sender_id, message, is_read)
        VALUES ($chat_id, 'owner', $sender_id, '$message', 0)
    ";
    mysqli_query($conn, $insert_sql);

    header("Location: ../owner_chat_view.php?chat_id=" . $chat_id);
    exit();
}

die("Invalid sender type.");
?>