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
    die("You can report issue only for booked PGs.");
}

/* Get property */
$property_query = "SELECT * FROM properties WHERE id = '$property_id'";
$property_result = mysqli_query($conn, $property_query);
$property = mysqli_fetch_assoc($property_result);

if (!$property) {
    die("Property not found");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Report Issue | PG Life</title>
    <?php include "includes/head_links.php"; ?>
    <style>
        body{
            background:#f5f7fb;
            font-family: Arial, sans-serif;
        }

        .issue-page{
            max-width:720px;
            margin:40px auto;
            padding:20px;
        }

        .issue-card{
            background:#fff;
            border-radius:20px;
            padding:30px;
            box-shadow:0 10px 30px rgba(0,0,0,0.08);
        }

        .issue-title{
            font-size:28px;
            font-weight:700;
            margin-bottom:8px;
            color:#222;
        }

        .issue-subtitle{
            color:#666;
            margin-bottom:25px;
        }

        .pg-box{
            background:#fff8f8;
            border:1px solid #ffd6d6;
            border-radius:14px;
            padding:14px 16px;
            margin-bottom:24px;
        }

        .pg-box h4{
            margin:0;
            color:#333;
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
            box-sizing:border-box;
            outline:none;
        }

        .form-control:focus{
            border-color:#ff7e7e;
            box-shadow:0 0 0 3px rgba(255,126,126,0.12);
        }

        .btn-row{
            display:flex;
            gap:12px;
            flex-wrap:wrap;
            margin-top:20px;
        }

        .issue-btn{
            background:linear-gradient(135deg,#ff8a8a,#ff6b6b);
            color:#fff;
            border:none;
            padding:12px 22px;
            border-radius:12px;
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
    </style>
</head>
<body>

<?php include "includes/header.php"; ?>

<div class="issue-page">
    <div class="issue-card">
        <div class="issue-title">Report an Issue</div>
        <div class="issue-subtitle">Tell us what problem you are facing with this PG.</div>

        <div class="pg-box">
            <h4><?php echo htmlspecialchars($property['name']); ?></h4>
        </div>

        <form action="submit_issue.php" method="POST">
            <input type="hidden" name="property_id" value="<?php echo $property_id; ?>">

            <div class="form-group">
                <label>Issue Subject</label>
                <input type="text" name="subject" class="form-control" placeholder="Example: Water issue, food issue, room issue" required>
            </div>

            <div class="form-group">
                <label>Describe the Issue</label>
                <textarea name="issue_text" class="form-control" rows="6" placeholder="Write your problem in detail..." required></textarea>
            </div>

            <div class="btn-row">
                <button type="submit" class="issue-btn">Submit Issue</button>
                <a href="property_detail.php?property_id=<?php echo $property_id; ?>" class="back-btn">Back to Property</a>
            </div>
        </form>
    </div>
</div>

<?php include "includes/footer.php"; ?>
</body>
</html>