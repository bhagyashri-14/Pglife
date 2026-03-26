<?php
session_start();
require_once("includes/database_connect.php");

// Redirect if not logged in
if (!isset($_SESSION["user_id"])) {
    header("Location: index.php");
    exit();
}
$user_id = $_SESSION["user_id"];

// Fetch PGs the user is interested in
$query = "SELECT properties.id, properties.name, properties.address, 
                 properties.rent, properties.gender, properties.description
          FROM properties
          INNER JOIN interested_users_properties 
          ON properties.id = interested_users_properties.property_id
          WHERE interested_users_properties.user_id = $user_id";

$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Favorites</title>
    <link rel="stylesheet" href="css/dashboard.css">
    <style>
        body {
            background: #f0f2f5;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            text-align: center;
        }
        .container {
            max-width: 800px;
            margin: 50px auto;
            padding: 25px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.15);
        }
        h2 {
            margin-bottom: 20px;
            color: #3b71fe;
        }
        .pg-card {
            padding: 15px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 8px;
            background: #fafafa;
            text-align: left;
            cursor: pointer;
            transition: background 0.2s;
        }
        .pg-card:hover {
            background: #f5f9ff;
        }
        .pg-name {
            font-size: 18px;
            font-weight: bold;
            color: #333;
        }
        .pg-address, .pg-rent, .pg-room, .pg-contact {
            color: #666;
            margin-top: 5px;
        }
        .back-link {
            display: inline-block;
            margin-top: 20px;
            color: #007bff;
            text-decoration: none;
            font-size: 14px;
        }
        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>My Favorite PGs</h2>
        <?php
        if (mysqli_num_rows($result) > 0) {
            while ($pg = mysqli_fetch_assoc($result)) {
                echo "<a href='property_detail.php?property_id=" . $pg['id'] . "' style='text-decoration:none; color:inherit;'>";
                echo "<div class='pg-card'>";
                echo "<div class='pg-name'>" . htmlspecialchars($pg['name']) . "</div>";
                echo "<div class='pg-address'>Address: " . htmlspecialchars($pg['address']) . "</div>";
                echo "<div class='pg-rent'>Rent: ₹" . htmlspecialchars($pg['rent']) . "</div>";
                echo "<div class='pg-room'>Gender: " . htmlspecialchars($pg['gender']) . "</div>";
                echo "<div class='pg-contact'>Description: " . htmlspecialchars($pg['description']) . "</div>";
                echo "</div>";
                echo "</a>";
            }
        } else {
            echo "<p style='color:#666;'>You have no favorites yet.</p>";
        }
        ?>
    </div>
    <!-- Plain link below the box -->
    <a href="/SEJAL/dashboard.php" class="back-link">Back to Dashboard</a>
</body>
</html>