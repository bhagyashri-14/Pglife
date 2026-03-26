<?php
session_start();
require "includes/database_connect.php";

/* ---------- CHECK PROPERTY ID ---------- */
if (!isset($_GET['property_id'])) {
    die("Property not found");
}

$property_id = (int) $_GET['property_id'];
$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;

/* ---------- COUNT CURRENT BOOKINGS ---------- */
$booking_query = "
SELECT COUNT(*) AS total 
FROM student_registration 
WHERE property_id='$property_id' 
AND status='active'
";
$booking_result = mysqli_query($conn, $booking_query);
$booking_data = mysqli_fetch_assoc($booking_result);
$current_bookings = $booking_data['total'];

/* ---------- GET PG CAPACITY ---------- */
$capacity_query = "SELECT capacity FROM properties WHERE id = '$property_id'";
$capacity_result = mysqli_query($conn, $capacity_query);
$capacity_data = mysqli_fetch_assoc($capacity_result);
$capacity = $capacity_data['capacity'];

/* ---------- FETCH PROPERTY DETAILS ---------- */
$sql_1 = "
    SELECT *,
           p.id AS property_id,
           p.name AS property_name,
           c.name AS city_name
    FROM properties p
    INNER JOIN cities c ON p.city_id = c.id
    WHERE p.id = $property_id
";
$result_1 = mysqli_query($conn, $sql_1);

if (!$result_1) {
    die("Something went wrong!");
}

$property = mysqli_fetch_assoc($result_1);

if (!$property) {
    die("Property not found");
}

/* ---------- FETCH TESTIMONIALS ---------- */
$sql_2 = "SELECT * FROM testimonials WHERE property_id = $property_id";
$result_2 = mysqli_query($conn, $sql_2);
$testimonials = mysqli_fetch_all($result_2, MYSQLI_ASSOC);

/* ---------- FETCH AMENITIES ---------- */
$sql_3 = "
    SELECT a.*
    FROM amenities a
    INNER JOIN properties_amenities pa ON a.id = pa.amenity_id
    WHERE pa.property_id = $property_id
";
$result_3 = mysqli_query($conn, $sql_3);
$amenities = mysqli_fetch_all($result_3, MYSQLI_ASSOC);

/* ---------- INTERESTED USERS ---------- */
$sql_4 = "SELECT * FROM interested_users_properties WHERE property_id = $property_id";
$result_4 = mysqli_query($conn, $sql_4);
$interested_users = mysqli_fetch_all($result_4, MYSQLI_ASSOC);
$interested_users_count = mysqli_num_rows($result_4);

/* ---------- FETCH REVIEWS ---------- */
$review_query = "
    SELECT r.*, u.full_name
    FROM reviews r
    INNER JOIN users u ON r.user_id = u.id
    WHERE r.property_id = $property_id
    ORDER BY r.id DESC
";
$review_result = mysqli_query($conn, $review_query);
$reviews = mysqli_fetch_all($review_result, MYSQLI_ASSOC);

/* ---------- CALCULATE TOTAL RATING ---------- */
$total_rating = ($property['rating_clean'] + $property['rating_food'] + $property['rating_safety']) / 3;
$total_rating = round($total_rating, 1);


$booking = null;

if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];

    $booking_sql = "
        SELECT * FROM student_registration 
        WHERE property_id = '$property_id' 
        AND user_id = '$user_id'
        ORDER BY id DESC LIMIT 1
    ";

    $booking_result = mysqli_query($conn, $booking_sql);

    if ($booking_result && mysqli_num_rows($booking_result) > 0) {
        $booking = mysqli_fetch_assoc($booking_result);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($property['property_name']); ?> | PG Life</title>

    <?php include "includes/head_links.php"; ?>
    <link href="css/property_detail.css" rel="stylesheet" />
</head>

<body>

<?php include "includes/header.php"; ?>

<nav aria-label="breadcrumb">
    <ol class="breadcrumb py-2">
        <li class="breadcrumb-item">
            <a href="index.php">Home</a>
        </li>
        <li class="breadcrumb-item">
            <a href="property_list.php?city=<?= urlencode($property['city_name']); ?>">
                <?= htmlspecialchars($property['city_name']); ?>
            </a>
        </li>
        <li class="breadcrumb-item active" aria-current="page">
            <?= htmlspecialchars($property['property_name']); ?>
        </li>
    </ol>
</nav>

<div id="property-images" class="carousel slide" data-ride="carousel">
    <ol class="carousel-indicators">
        <?php
        $property_images = glob("img/properties/" . $property['property_id'] . "/*");
        foreach ($property_images as $index => $property_image) {
        ?>
            <li data-target="#property-images" data-slide-to="<?= $index ?>" class="<?= $index == 0 ? 'active' : ''; ?>"></li>
        <?php } ?>
    </ol>

    <div class="carousel-inner">
        <?php foreach ($property_images as $index => $property_image) { ?>
            <div class="carousel-item <?= $index == 0 ? 'active' : ''; ?>">
                <img class="d-block w-100" src="<?= $property_image ?>" alt="slide">
            </div>
        <?php } ?>
    </div>

    <a class="carousel-control-prev" href="#property-images" role="button" data-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="sr-only">Previous</span>
    </a>

    <a class="carousel-control-next" href="#property-images" role="button" data-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="sr-only">Next</span>
    </a>
</div>

<div class="property-summary page-container">
    <div class="row no-gutters justify-content-between">

        <div class="star-container" title="<?= $total_rating ?>">
            <?php
            $rating = $total_rating;
            for ($i = 0; $i < 5; $i++) {
                if ($rating >= $i + 0.8) {
                    echo '<i class="fas fa-star"></i>';
                } elseif ($rating >= $i + 0.3) {
                    echo '<i class="fas fa-star-half-alt"></i>';
                } else {
                    echo '<i class="far fa-star"></i>';
                }
            }
            ?>
        </div>

        <div class="interested-container">
            <?php
            $is_interested = false;
            foreach ($interested_users as $interested_user) {
                if ($interested_user['user_id'] == $user_id) {
                    $is_interested = true;
                    break;
                }
            }

            if ($is_interested) {
                echo '<i class="is-interested-image fas fa-heart"></i>';
            } else {
                echo '<i class="is-interested-image far fa-heart"></i>';
            }
            ?>
            <div class="interested-text">
                <span class="interested-user-count"><?= $interested_users_count ?></span> interested
            </div>
        </div>
    </div>

    <div class="detail-container">
        <div class="property-name"><?= htmlspecialchars($property['property_name']); ?></div>
        <div class="property-address"><?= htmlspecialchars($property['address']); ?></div>
        <div class="property-gender">
            <?php
            if ($property['gender'] == "male") {
                echo '<img src="img/male.png" alt="Male">';
            } elseif ($property['gender'] == "female") {
                echo '<img src="img/female.png" alt="Female">';
            } else {
                echo '<img src="img/unisex.png" alt="Unisex">';
            }
            ?>
        </div>
    </div>

    <div class="row no-gutters">
        <div class="rent-container col-6">
    <div class="rent">₹ <?= number_format($property['rent']) ?>/-</div>
    <div class="rent-unit">per month</div>
</div>

<div class="button-container col-6">

    <?php if ($current_bookings < $capacity): ?>
        <div class="property-action-buttons">

            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="start_chat.php?property_id=<?= $property['property_id']; ?>" class="chat-owner-btn action-btn">
                    <i class="fas fa-comments"></i>
                    <span>Chat with Owner</span>
                </a>

                <button id="bookBtn" class="action-btn book-now-btn" type="button">
                    <i class="fas fa-calendar-check"></i>
                    <span>Book Now</span>
                </button>

            <?php else: ?>
                <a href="index.php" class="chat-owner-btn action-btn"
                   onclick="alert('Please login first to chat with owner');">
                    <i class="fas fa-comments"></i>
                    <span>Chat with Owner</span>
                </a>

                <a href="index.php" class="book-now-btn action-btn"
                   onclick="alert('Please login first to book this PG');">
                    <i class="fas fa-calendar-check"></i>
                    <span>Book Now</span>
                </a>
            <?php endif; ?>

            <p class="rooms-left-text">
                Only <?= $capacity - $current_bookings; ?> rooms left!
            </p>

        </div>

    <?php else: ?>

        <div class="property-action-buttons">

            <button class="action-btn book-now-btn" type="button" disabled>
                <i class="fas fa-ban"></i>
                <span>PG Full</span>
            </button>

            <p style="color:red; width:280px; text-align:center; margin:0;">
                Currently this PG is full.
            </p>
<a href="../waiting_list/waiting_list.php?property_id=<?php echo $property_id; ?>" style="text-decoration:none;">

    <div style="
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        padding: 14px 40px;
        border: 2px solid #40b3a2;
        border-radius: 35px;
        background: #e8f7f5;
        color: #40b3a2;
        font-size: 18px;
        font-weight: 600;
        cursor: pointer;
        width: 280px;
        transition: all 0.3s ease;
    "
    onmouseover="this.style.background='#40b3a2'; this.style.color='#fff';"
    onmouseout="this.style.background='#e8f7f5'; this.style.color='#40b3a2';"
    >

        ⏳ <span>Join Waiting List</span>

    </div>

</a>
        </div>

    <?php endif; ?>

</div>
   

<div class="property-amenities">
    <div class="page-container">
        <h2 class="amenities-title">Amenities</h2>

        <div class="amenities-grid">
            <?php foreach ($amenities as $amenity) { ?>
                <div class="amenity-item">
                    <img src="img/amenities/<?= $amenity['icon']; ?>.svg" class="amenity-icon" alt="<?= htmlspecialchars($amenity['name']); ?>">
                    <span><?= htmlspecialchars($amenity['name']); ?></span>
                </div>
            <?php } ?>
        </div>
    </div>
</div>

<div class="property-about page-container">
    <h1>About the Property</h1>
    <p><?= htmlspecialchars($property['description']); ?></p>
</div>

<div class="property-rating">
    <div class="page-container">
        <h1>Property Rating</h1>

        <div class="rating-wrapper">
            <div class="rating-left">

                <div class="rating-criteria-card">
                    <div class="rating-label">
                        <i class="rating-criteria-icon fas fa-broom"></i>
                        <span class="rating-criteria-text">Cleanliness</span>
                    </div>
                    <div class="rating-criteria-star-container" title="<?= $property['rating_clean'] ?>">
                        <?php
                        $rating = $property['rating_clean'];
                        for ($i = 0; $i < 5; $i++) {
                            if ($rating >= $i + 0.8) {
                                echo '<i class="fas fa-star"></i>';
                            } elseif ($rating >= $i + 0.3) {
                                echo '<i class="fas fa-star-half-alt"></i>';
                            } else {
                                echo '<i class="far fa-star"></i>';
                            }
                        }
                        ?>
                    </div>
                </div>

                <div class="rating-criteria-card">
                    <div class="rating-label">
                        <i class="rating-criteria-icon fas fa-utensils"></i>
                        <span class="rating-criteria-text">Food Quality</span>
                    </div>
                    <div class="rating-criteria-star-container" title="<?= $property['rating_food'] ?>">
                        <?php
                        $rating = $property['rating_food'];
                        for ($i = 0; $i < 5; $i++) {
                            if ($rating >= $i + 0.8) {
                                echo '<i class="fas fa-star"></i>';
                            } elseif ($rating >= $i + 0.3) {
                                echo '<i class="fas fa-star-half-alt"></i>';
                            } else {
                                echo '<i class="far fa-star"></i>';
                            }
                        }
                        ?>
                    </div>
                </div>

                <div class="rating-criteria-card">
                    <div class="rating-label">
                        <i class="rating-criteria-icon fas fa-lock"></i>
                        <span class="rating-criteria-text">Safety</span>
                    </div>
                    <div class="rating-criteria-star-container" title="<?= $property['rating_safety'] ?>">
                        <?php
                        $rating = $property['rating_safety'];
                        for ($i = 0; $i < 5; $i++) {
                            if ($rating >= $i + 0.8) {
                                echo '<i class="fas fa-star"></i>';
                            } elseif ($rating >= $i + 0.3) {
                                echo '<i class="fas fa-star-half-alt"></i>';
                            } else {
                                echo '<i class="far fa-star"></i>';
                            }
                        }
                        ?>
                    </div>
                </div>

            </div>

            <div class="rating-right">
                <div class="rating-circle">
                    <div class="rating-circle-label">Overall Rating</div>
                    <div class="total-rating"><?= $total_rating ?></div>
                    <div class="rating-circle-star-container">
                        <?php
                        $rating = $total_rating;
                        for ($i = 0; $i < 5; $i++) {
                            if ($rating >= $i + 0.8) {
                                echo '<i class="fas fa-star"></i>';
                            } elseif ($rating >= $i + 0.3) {
                                echo '<i class="fas fa-star-half-alt"></i>';
                            } else {
                                echo '<i class="far fa-star"></i>';
                            }
                        }
                        ?>
                    </div>
                    <p class="rating-note">Based on cleanliness, food and safety</p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="property-testimonials page-container">
    <h1>What people say</h1>

    <?php foreach ($testimonials as $testimonial) { ?>
        <div class="testimonial-block">
            <div class="testimonial-image-container">
                <img class="testimonial-img"
                     src="img/<?= !empty($testimonial['image']) ? htmlspecialchars($testimonial['image']) : 'profile1.jpg'; ?>"
                     alt="User Image">
            </div>

            <div class="testimonial-text">
                <i class="fa fa-quote-left"></i>
                <p><?= htmlspecialchars($testimonial['content']); ?></p>
            </div>

            <div class="testimonial-name">
                - <?= htmlspecialchars($testimonial['user_name']); ?>
            </div>
        </div>
    <?php } ?>
</div>

<div class="review-action-box page-container">
    <?php if (isset($_SESSION['user_id'])): ?>
        <a href="review_form.php?property_id=<?= $property['property_id']; ?>" class="review-action-btn">
            <i class="fas fa-star"></i> Write Review
        </a>

        <a href="report_issue.php?property_id=<?= $property['property_id']; ?>" class="issue-action-btn">
            <i class="fas fa-exclamation-circle"></i> Report Issue
        </a>
    <?php else: ?>
        <a href="index.php" class="review-action-btn" onclick="alert('Please login first to continue');">
            <i class="fas fa-star"></i> Write Review
        </a>

        <a href="index.php" class="issue-action-btn" onclick="alert('Please login first to continue');">
            <i class="fas fa-exclamation-circle"></i> Report Issue
        </a>
    <?php endif; ?>
</div>

<div class="property-reviews page-container">
    <h1>Student Reviews</h1>

    <?php if (count($reviews) > 0) { ?>
        <?php foreach ($reviews as $review) { ?>
            <div class="review-card-box">
                <div class="review-top">
                    <h4><?= htmlspecialchars($review['full_name']); ?></h4>
                    <span class="review-rating-badge"><?= $review['rating']; ?>/5</span>
                </div>

                <div class="review-rating-row">
                    <span>Cleanliness: <strong><?= $review['cleanliness_rating']; ?>/5</strong></span>
                    <span>Food: <strong><?= $review['food_rating']; ?>/5</strong></span>
                    <span>Safety: <strong><?= $review['safety_rating']; ?>/5</strong></span>
                </div>

                <p class="review-text"><?= htmlspecialchars($review['review_text']); ?></p>
                <div class="review-date"><?= date("d M Y", strtotime($review['created_at'])); ?></div>
            </div>
        <?php } ?>
    <?php } else { ?>
        <p>No student reviews yet.</p>
    <?php } ?>
</div>

<?php
include "includes/signup_modal.php";
include "includes/login_modal.php";
include "api/register_form.php";
include "includes/footer.php";
?>

<div id="bookingModal" class="custom-modal">
    <div class="custom-modal-content">
        <span class="close-btn">&times;</span>

        <h3>PG Booking</h3>

        <form method="POST" action="api/register.php" class="booking-form">
            <input type="hidden" name="property_id" value="<?= $property['property_id'] ?>">
            <input type="hidden" name="pg_name" value="<?= htmlspecialchars($property['property_name']) ?>">

            <div class="step-indicator">
                <span class="step active">1</span>
                <span class="line"></span>
                <span class="step">2</span>
            </div>

            <div class="form-step active">
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label>Full Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>

                    <div class="form-group col-md-6">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label>Date of Birth</label>
                        <input type="date" name="dob" class="form-control" required>
                    </div>

                    <div class="form-group col-md-6">
                        <label>Gender</label>
                        <div class="gender-box">
                            <label><input type="radio" name="gender" value="Male" required> Male</label>
                            <label><input type="radio" name="gender" value="Female"> Female</label>
                        </div>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label>Contact Number</label>
                        <input type="tel" name="contact" class="form-control" required>
                    </div>

                    <div class="form-group col-md-6">
                        <label>Parent Number</label>
                        <input type="tel" name="parent_number" class="form-control" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Address</label>
                    <textarea name="address" class="form-control"></textarea>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label>College Name</label>
                        <input type="text" name="college_name" class="form-control">
                    </div>

                    <div class="form-group col-md-6">
                        <label>Aadhar Number</label>
                        <input type="text" name="aadhar" class="form-control">
                    </div>
                </div>

                <button type="button" class="btn next-btn">Next</button>
            </div>

            <div class="form-step">
                <h5 class="payment-title">Payment Details</h5>

                <div class="form-group">
                    <label>Deposit Amount</label>
                    <input type="text" class="form-control" value="₹1000" readonly>
                    <input type="hidden" name="deposit_amount" value="1000">
                </div>

                <div class="form-group">
                    <select name="payment_method" id="paymentMethod" class="form-control" required onchange="togglePaymentFields()">
                        <option value="">Select Payment Method</option>
                        <option value="UPI">UPI</option>
                        <option value="Card">Debit/Credit Card</option>
                        <option value="Cash">Cash</option>
                    </select>
                </div>

                <div id="upiField" class="payment-field">
                    <input type="text" name="upi_id" class="form-control" placeholder="Enter UPI ID">
                </div>

                <div id="cardField" class="payment-field">
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <input type="text" name="card_number" class="form-control" placeholder="Card Number">
                        </div>

                        <div class="form-group col-md-3">
                            <input type="text" name="expiry" class="form-control" placeholder="MM/YY">
                        </div>

                        <div class="form-group col-md-3">
                            <input type="text" name="cvv" class="form-control" placeholder="CVV">
                        </div>
                    </div>
                </div>

                <div class="step-buttons">
                    <button type="button" class="btn back-btn">Back</button>
                    <button type="submit" class="btn register-btn">Confirm Booking</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script type="text/javascript" src="js/property_detail.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {
    var modal = document.getElementById("bookingModal");
    var btn = document.getElementById("bookBtn");
    var close = document.querySelector(".close-btn");

    if (btn) {
        btn.onclick = function () {
            modal.style.display = "block";
            document.body.style.overflow = "hidden";
        };
    }

    if (close) {
        close.onclick = function () {
            modal.style.display = "none";
            document.body.style.overflow = "auto";
        };
    }

    window.onclick = function (event) {
        if (event.target == modal) {
            modal.style.display = "none";
            document.body.style.overflow = "auto";
        }
    };

    const nextBtn = document.querySelector(".next-btn");
    const backBtn = document.querySelector(".back-btn");
    const steps = document.querySelectorAll(".form-step");

    if (nextBtn) {
        nextBtn.addEventListener("click", function () {
            steps[0].classList.remove("active");
            steps[1].classList.add("active");
        });
    }

    if (backBtn) {
        backBtn.addEventListener("click", function () {
            steps[1].classList.remove("active");
            steps[0].classList.add("active");
        });
    }
});

function togglePaymentFields() {
    var method = document.getElementById("paymentMethod").value;

    document.getElementById("upiField").style.display = "none";
    document.getElementById("cardField").style.display = "none";

    if (method === "UPI") {
        document.getElementById("upiField").style.display = "block";
    } else if (method === "Card") {
        document.getElementById("cardField").style.display = "block";
    }
}
</script>

</body>
</html>