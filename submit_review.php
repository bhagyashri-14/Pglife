<?php
session_start();
require "includes/database_connect.php";
$user_id = $_SESSION['user_id'];
$property_id = $_POST['property_id'];

/* CHECK IF USER ALREADY REVIEWED */

$check_query = "
SELECT * 
FROM reviews 
WHERE property_id='$property_id' 
AND user_id='$user_id'
";

$check_result = mysqli_query($conn,$check_query);

if(mysqli_num_rows($check_result) > 0){
    die("You already reviewed this PG.");
}

/* INSERT REVIEW */

$rating = $_POST['rating'];
$clean = $_POST['cleanliness_rating'];
$food = $_POST['food_rating'];
$safety = $_POST['safety_rating'];
$review = $_POST['review_text'];

$query = "
INSERT INTO reviews
(property_id,user_id,rating,cleanliness_rating,food_rating,safety_rating,review_text)
VALUES
('$property_id','$user_id','$rating','$clean','$food','$safety','$review')
";

mysqli_query($conn,$query);

header("Location: property_detail.php?property_id=$property_id&review=success");

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    die("Invalid request");
}

$user_id = $_SESSION['user_id'];
$property_id = (int) $_POST['property_id'];
$rating = (int) $_POST['rating'];
$cleanliness_rating = (int) $_POST['cleanliness_rating'];
$food_rating = (int) $_POST['food_rating'];
$safety_rating = (int) $_POST['safety_rating'];
$review_text = mysqli_real_escape_string($conn, $_POST['review_text']);

/* check booking */
$check_booking = "SELECT * FROM student_registration WHERE property_id = '$property_id' AND user_id = '$user_id'";
$booking_result = mysqli_query($conn, $check_booking);

if (mysqli_num_rows($booking_result) == 0) {
    die("You can review only booked PGs.");
}

/* duplicate review check */
$duplicate_query = "SELECT * FROM reviews WHERE property_id = '$property_id' AND user_id = '$user_id'";
$duplicate_result = mysqli_query($conn, $duplicate_query);

if (mysqli_num_rows($duplicate_result) > 0) {
    die("You already reviewed this PG.");
}

$insert_query = "
INSERT INTO reviews (property_id, user_id, rating, cleanliness_rating, food_rating, safety_rating, review_text)
VALUES ('$property_id', '$user_id', '$rating', '$cleanliness_rating', '$food_rating', '$safety_rating', '$review_text')
";

if (mysqli_query($conn, $insert_query)) {
    header("Location: property_detail.php?property_id=$property_id&review_submitted=1");
    exit();
} else {
    echo "Database error: " . mysqli_error($conn);
}
?>