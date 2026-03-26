<?php
session_start();
require "includes/database_connect.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    die("Invalid request");
}

$user_id = $_SESSION['user_id'];
$property_id = (int) $_POST['property_id'];
$subject = mysqli_real_escape_string($conn, $_POST['subject']);
$issue_text = mysqli_real_escape_string($conn, $_POST['issue_text']);

/* check booking */
$check_booking = "SELECT * FROM student_registration WHERE property_id = '$property_id' AND user_id = '$user_id'";
$booking_result = mysqli_query($conn, $check_booking);

if (mysqli_num_rows($booking_result) == 0) {
    die("You can report issue only for booked PGs.");
}

$insert_query = "
INSERT INTO issues (property_id, user_id, subject, issue_text)
VALUES ('$property_id', '$user_id', '$subject', '$issue_text')
";

if (mysqli_query($conn, $insert_query)) {
    header("Location: property_detail.php?property_id=$property_id&issue_submitted=1");
    exit();
} else {
    echo "Database error: " . mysqli_error($conn);
}
?>