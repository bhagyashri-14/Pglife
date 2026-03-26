<?php
session_start();
require "includes/database_connect.php";

$user_id = $_SESSION['user_id'];
$rating = $_POST['rating'];
$feedback = $_POST['feedback'];

$query = "INSERT INTO app_reviews (user_id,rating,feedback)
VALUES ('$user_id','$rating','$feedback')";

mysqli_query($conn,$query);

header("Location: app_review.php?success=1");
exit();
?>