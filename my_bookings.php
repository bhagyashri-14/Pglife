<?php
session_start();
require "includes/database_connect.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];

/* FETCH BOOKINGS WITH PG DETAILS */
$query = "
SELECT sr.*, p.name AS pg_name, p.address, p.rent
FROM student_registration sr
JOIN properties p ON sr.property_id = p.id
WHERE sr.user_id = '$user_id'
ORDER BY sr.id DESC
";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Bookings | PG Life</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <?php include "includes/head_links.php"; ?>

    <style>
        body {
            background: #f5f7fb;
            font-family: 'Segoe UI', sans-serif;
        }

        .container {
            max-width: 1100px;
            margin: 40px auto;
            padding: 20px;
        }

        h2 {
            text-align: center;
            margin-bottom: 30px;
        }

        .booking-card {
            background: #fff;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
        }

        .booking-left {
            max-width: 65%;
        }

        .booking-left h3 {
            margin-bottom: 5px;
        }

        .booking-left p {
            margin: 3px 0;
            color: #555;
        }

        .status {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            display: inline-block;
            margin-top: 5px;
        }

        .active {
            background: #d4edda;
            color: #155724;
        }

        .cancelled {
            background: #f8d7da;
            color: #721c24;
        }

        .booking-right {
            text-align: right;
        }

        .rent {
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .cancel-btn {
            background: #e74c3c;
            color: white;
            padding: 8px 15px;
            border-radius: 6px;
            text-decoration: none;
            display: inline-block;
        }

        .cancel-btn:hover {
            background: #c0392b;
        }

        .no-booking {
            text-align: center;
            color: #777;
        }
    </style>
</head>

<body>

<?php include "includes/header.php"; ?>

<div class="container">

    <h2>My Bookings</h2>

    <?php if (mysqli_num_rows($result) > 0): ?>

        <?php while ($row = mysqli_fetch_assoc($result)) { ?>

            <div class="booking-card">

                <!-- LEFT -->
                <div class="booking-left">

                    <h3><?= htmlspecialchars($row['pg_name']) ?></h3>

                    <p><?= htmlspecialchars($row['address']) ?></p>

                    <p><strong>Name:</strong> <?= $row['name'] ?></p>
                    <p><strong>Email:</strong> <?= $row['email'] ?></p>
                    <p><strong>Contact:</strong> <?= $row['contact'] ?></p>

                    <span class="status <?= $row['status'] ?>">
                        <?= ucfirst($row['status']) ?>
                    </span>

                </div>

                <!-- RIGHT -->
                <div class="booking-right">

                    <div class="rent">₹ <?= number_format($row['rent']) ?>/month</div>

                    <?php if ($row['status'] == 'active') { ?>
                        <a href="cancel_booking.php?booking_id=<?= $row['id'] ?>"
                           class="cancel-btn"
                           onclick="return confirm('Are you sure you want to cancel? Refund will be processed.');">
                           Cancel Booking
                        </a>
                    <?php } else { ?>
                        <p style="color:red;">Booking Cancelled</p>
                    <?php } ?>

                </div>

            </div>

        <?php } ?>

    <?php else: ?>

        <p class="no-booking">You have no bookings yet.</p>

    <?php endif; ?>

</div>

</body>
</html>