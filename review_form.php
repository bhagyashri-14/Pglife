<?php
session_start();
require "includes/database_connect.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

if (!isset($_GET['property_id'])) {
    die("Property not found");
}

$property_id = (int) $_GET['property_id'];
$user_id = $_SESSION['user_id'];

/* Check booked PG */
$check_booking = "SELECT * FROM student_registration WHERE property_id = '$property_id' AND user_id = '$user_id'";
$booking_result = mysqli_query($conn, $check_booking);

if (mysqli_num_rows($booking_result) == 0) {
    die("You can review only booked PGs.");
}

/* Get property details */
$property_query = "SELECT * FROM properties WHERE id = '$property_id'";
$property_result = mysqli_query($conn, $property_query);
$property = mysqli_fetch_assoc($property_result);

if (!$property) {
    die("Property not found");
}

/* Check already reviewed */
$review_check = "SELECT * FROM reviews WHERE property_id = '$property_id' AND user_id = '$user_id'";
$review_check_result = mysqli_query($conn, $review_check);

if (mysqli_num_rows($review_check_result) > 0) {
    die("You have already submitted a review for this PG.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Write Review | PG Life</title>
    <?php include "includes/head_links.php"; ?>
    <style>
        body{
            background:#f5f7fb;
            font-family: Arial, sans-serif;
        }

        .review-page{
            max-width: 760px;
            margin: 40px auto;
            padding: 20px;
        }

        .review-card{
            background:#fff;
            border-radius:20px;
            padding:30px;
            box-shadow:0 10px 30px rgba(0,0,0,0.08);
        }

        .review-title{
            font-size:28px;
            font-weight:700;
            color:#222;
            margin-bottom:8px;
        }

        .review-subtitle{
            color:#666;
            margin-bottom:25px;
            font-size:15px;
        }

        .pg-name-box{
            background:#f8fbff;
            border:1px solid #e7eef7;
            border-radius:14px;
            padding:14px 16px;
            margin-bottom:24px;
        }

        .pg-name-box h4{
            margin:0;
            color:#2b2b2b;
            font-size:18px;
        }

        .form-group{
            margin-bottom:18px;
        }

        .form-group label{
            display:block;
            margin-bottom:8px;
            font-weight:600;
            color:#333;
        }

        .form-control{
            width:100%;
            border:1px solid #dcdfe6;
            border-radius:12px;
            padding:12px 14px;
            font-size:15px;
            outline:none;
            box-sizing:border-box;
        }

        .form-control:focus{
            border-color:#43c0b7;
            box-shadow:0 0 0 3px rgba(67,192,183,0.12);
        }

        .rating-grid{
            display:grid;
            grid-template-columns:1fr 1fr;
            gap:16px;
        }

        .btn-row{
            display:flex;
            gap:12px;
            margin-top:20px;
            flex-wrap:wrap;
        }

        .submit-btn{
            background:linear-gradient(135deg,#57c7c0,#39b3ac);
            color:#fff;
            border:none;
            border-radius:12px;
            padding:12px 22px;
            font-weight:600;
            cursor:pointer;
        }

        .back-btn{
            background:#fff;
            color:#333;
            border:1px solid #d6dce5;
            border-radius:12px;
            padding:12px 22px;
            text-decoration:none;
            font-weight:600;
        }

        @media (max-width: 768px){
            .rating-grid{
                grid-template-columns:1fr;
            }
        }
    </style>
</head>
<body>

<?php include "includes/header.php"; ?>

<div class="review-page">
    <div class="review-card">
        <div class="review-title">Write a Review</div>
        <div class="review-subtitle">Share your experience to help other students choose better.</div>

        <div class="pg-name-box">
            <h4><?php echo htmlspecialchars($property['name']); ?></h4>
        </div>

        <form action="submit_review.php" method="POST">
            <input type="hidden" name="property_id" value="<?php echo $property_id; ?>">

            <div class="form-group">
                <label>Overall Rating</label>
                <select name="rating" class="form-control" required>
                    <option value="">Select Rating</option>
                    <option value="5">5 - Excellent</option>
                    <option value="4">4 - Very Good</option>
                    <option value="3">3 - Good</option>
                    <option value="2">2 - Average</option>
                    <option value="1">1 - Poor</option>
                </select>
            </div>

            <div class="rating-grid">
                <div class="form-group">
                    <label>Cleanliness</label>
                    <select name="cleanliness_rating" class="form-control" required>
                        <option value="">Select</option>
                        <option value="5">5</option>
                        <option value="4">4</option>
                        <option value="3">3</option>
                        <option value="2">2</option>
                        <option value="1">1</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Food</label>
                    <select name="food_rating" class="form-control" required>
                        <option value="">Select</option>
                        <option value="5">5</option>
                        <option value="4">4</option>
                        <option value="3">3</option>
                        <option value="2">2</option>
                        <option value="1">1</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Safety</label>
                    <select name="safety_rating" class="form-control" required>
                        <option value="">Select</option>
                        <option value="5">5</option>
                        <option value="4">4</option>
                        <option value="3">3</option>
                        <option value="2">2</option>
                        <option value="1">1</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label>Your Review</label>
                <textarea name="review_text" class="form-control" rows="6" placeholder="Write about cleanliness, food, safety, staff behavior, location, etc." required></textarea>
            </div>

            <div class="btn-row">
                <button type="submit" class="submit-btn">Submit Review</button>
                <a href="property_detail.php?property_id=<?php echo $property_id; ?>" class="back-btn">Back to Property</a>
            </div>
        </form>
    </div>
</div>

<?php include "includes/footer.php"; ?>
</body>
</html>