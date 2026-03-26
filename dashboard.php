<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<?php
session_start();

// Database connection
include("includes/database_connect.php");

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];


// Fetch logged-in user details
$sql = "SELECT * FROM users WHERE id = $user_id";
$result = mysqli_query($conn, $sql);

if (!$result || mysqli_num_rows($result) == 0) {
    exit("User details not found.");
}

$user = mysqli_fetch_assoc($result);

$student_id = $_SESSION['user_id'];
$unread_count = 0;

$count_query = "
    SELECT COUNT(*) AS total_unread
    FROM messages m
    JOIN chats c ON m.chat_id = c.id
    WHERE c.student_id = ?
    AND m.sender_type = 'owner'
    AND m.is_read = 0
";

$stmt_count = $conn->prepare($count_query);
$stmt_count->bind_param("i", $student_id);
$stmt_count->execute();
$count_result = $stmt_count->get_result();

if ($count_result && $count_result->num_rows > 0) {
    $count_row = $count_result->fetch_assoc();
    $unread_count = $count_row['total_unread'];
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<title>Dashboard | PG Life</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

<style>

body{
    font-family: sans-serif;
    margin:0;
    background:#f8f9fa;
}

.navbar{
    display:flex;
    justify-content:space-between;
    padding:15px 80px;
    background:white;
    align-items:center;
    box-shadow:0 2px 4px rgba(0,0,0,0.1);
}

.logo{
    font-weight:bold;
    font-size:22px;
    color:#3b71fe;
    text-decoration:none;
}

.logout-btn{
    color:#d9534f;
    border:1px solid #d9534f;
    padding:6px 15px;
    text-decoration:none;
    border-radius:4px;
}

.banner{
    background:linear-gradient(to right,#4e54c8,#8f94fb);
    color:white;
    text-align:center;
    padding:60px 0 100px;
}

.container{
    display:flex;
    justify-content:center;
    gap:25px;
    margin-top:-50px;
    padding:0 20px;
    flex-wrap:wrap;
}

.card{
    background:white;
    padding:30px;
    border-radius:8px;
    box-shadow:0 4px 12px rgba(0,0,0,0.1);
    width:320px;
    text-align:center;
}

.profile-info{
    text-align:left;
    font-size:14px;
    line-height:2;
    margin-top:15px;
}

.btn{
    display:block;
    width:100%;
    padding:10px;
    border:none;
    border-radius:4px;
    font-weight:bold;
    text-decoration:none;
    margin-top:20px;
    color:white;
}

</style>

</head>

<body>
<div class="top-right-section">
    <a href="student_chat.php" class="chat-icon-wrapper">
        <i class="fas fa-comment-dots chat-icon"></i>
        <?php if ($unread_count > 0) { ?>
            <span class="chat-badge"><?php echo $unread_count; ?></span>
        <?php } ?>
    </a>

    <b><span class="welcome-text">Hello, <?php echo htmlspecialchars($user['full_name']); ?></span></b>
    <a href="logout.php" class="logout-btn"><b>Logout</b></a>
</div>

<!-- Banner -->
<div class="banner">
<h1>My Student Dashboard</h1>
<p>Hello, <?php echo htmlspecialchars($user['full_name']); ?> 👋</p>
</div>

<!-- Dashboard Cards -->
<div class="dashboard-cards">

    <!-- CARD 1 -->
    <div class="dashboard-card">
        <div class="card-icon">
            <i class="fas fa-user"></i>
        </div>

        <h3>My Profile</h3>
        <p>View and update your personal details.</p>
        <a href="edit_profile.php" class="btn blue-btn">Edit Profile</a>
    </div>

    <!-- CARD 2 -->
    <div class="dashboard-card">
        <div class="card-icon red">
            <i class="fas fa-heart"></i>
        </div>

        <h3>Interested PGs</h3>
        <p>Shortlisted properties.</p>

        <a href="favorites.php" class="btn red-btn">View Favorites</a>
    </div>

    <!-- CARD 3 (FIXED) -->
    <div class="dashboard-card">
        <div class="card-icon orange">
            <i class="fas fa-bed"></i>
        </div>

        <h3>My Bookings</h3>
        <p>View and manage your PG bookings.</p>

        <a href="my_bookings.php" class="btn orange-btn">View Bookings</a>
    </div>

</div>
<style>
.top-right-section {
    display: flex;
    align-items: center;
    gap: 15px;
    position: absolute;
    top: 15px;
    right: 30px;
}
.dashboard-cards {
    display: flex;
    gap: 30px;
    justify-content: center;
    flex-wrap: wrap;
    margin-top: -60px;
}

.dashboard-card {
    background: #fff;
    border-radius: 12px;
    padding: 25px;
    width: 300px;
    text-align: center;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.card-icon {
    font-size: 40px;
    color: #5a67d8;
    margin-bottom: 10px;
}

.card-icon.red {
    color: #e53e3e;
}

.card-icon.orange {
    color: #f39c12;
}

/* Buttons */
.btn {
    display: block;
    margin-top: 15px;
    padding: 10px;
    border-radius: 6px;
    color: white;
    text-decoration: none;
    font-weight: 600;
}

.blue-btn { background: #3b71fe; }
.red-btn { background: #e74c3c; }
.orange-btn { background: #f39c12; }
.header-right {
    display: flex;
    align-items: center;
    justify-content: flex-start; /* 👈 change this */
    gap: 15px;
}
🔧 OPTION 2: If using Bootstrap

If your code looks like this:

<div class="ml-auto">

👉 CHANGE to:

<div class="mr-auto">

✔ ml-auto → pushes RIGHT
✔ mr-auto → pushes LEFT

🔧 OPTION 3: Full Control (Recommended)

👉 Wrap your header properly like this:

<div class="header-container">

    <!-- LEFT SIDE -->
    <div class="header-left">
        <span>
            <i class="fas fa-comment-dots"></i>
            Hello, Bhagyashri Koturwar
        </span>

        <a href="logout.php" class="logout-btn">Logout</a>
    </div>

</div>
🎨 CSS
.header-container {
    display: flex;
    justify-content: flex-start; /* 👈 THIS IS KEY */
    align-items: center;
    padding: 10px 20px;
}

.header-left {
    display: flex;
    align-items: center;
    gap: 15px;
}

.logout-btn {
    padding: 6px 12px;
    border-radius: 20px;
    border: 1px solid #ccc;
    text-decoration: none;
}
.header-right {
    display: flex;
    align-items: center;
    justify-content: flex-start; /* 👈 change this */
    gap: 15px;
}
🔧 OPTION 2: If using Bootstrap

If your code looks like this:

<div class="ml-auto">

👉 CHANGE to:

<div class="mr-auto">

✔ ml-auto → pushes RIGHT
✔ mr-auto → pushes LEFT

🔧 OPTION 3: Full Control (Recommended)

👉 Wrap your header properly like this:

<div class="header-container">

    <!-- LEFT SIDE -->
    <div class="header-left">
        <span>
            <i class="fas fa-comment-dots"></i>
            Hello, Bhagyashri Koturwar
        </span>

        <a href="logout.php" class="logout-btn">Logout</a>
    </div>

</div>
🎨 CSS
.header-container {
    display: flex;
    justify-content: flex-start; /* 👈 THIS IS KEY */
    align-items: center;
    padding: 10px 20px;
}

.header-left {
    display: flex;
    align-items: center;
    gap: 15px;
}

.logout-btn {
    padding: 6px 12px;
    border-radius: 20px;
    border: 1px solid #ccc;
    text-decoration: none;
}
.header-right {
    display: flex;
    align-items: center;
    justify-content: flex-start; /* 👈 change this */
    gap: 15px;
}
🔧 OPTION 2: If using Bootstrap

If your code looks like this:

<div class="ml-auto">

👉 CHANGE to:

<div class="mr-auto">

✔ ml-auto → pushes RIGHT
✔ mr-auto → pushes LEFT

🔧 OPTION 3: Full Control (Recommended)

👉 Wrap your header properly like this:

<div class="header-container">

    <!-- LEFT SIDE -->
    <div class="header-left">
        <span>
            <i class="fas fa-comment-dots"></i>
            Hello, Bhagyashri Koturwar
        </span>

        <a href="logout.php" class="logout-btn">Logout</a>
    </div>

</div>
🎨 CSS
.header-container {
    display: flex;
    justify-content: flex-start; /* 👈 THIS IS KEY */
    align-items: center;
    padding: 10px 20px;
}

.header-left {
    display: flex;
    align-items: center;
    gap: 15px;
}

.logout-btn {
    padding: 6px 12px;
    border-radius: 20px;
    border: 1px solid #ccc;
    text-decoration: none;
}
.header-right {
    display: flex;
    align-items: center;
    justify-content: flex-start; /* 👈 change this */
    gap: 15px;
}
</style>
</div>

</div>

</body>
</html>