<?php
session_start();
require '../includes/database_connect.php';

/* LOGIN CHECK */
if (!isset($_SESSION['owner_id'])) {
    header("Location: ../login.php");
    exit;
}

$owner_id = $_SESSION['owner_id'];

/* UNREAD MESSAGE COUNT */
$unread_count = 0;

$count_query = "
    SELECT COUNT(*) AS total_unread
    FROM messages m
    JOIN chats c ON m.chat_id = c.id
    WHERE c.owner_id = ?
    AND m.sender_type = 'student'
    AND m.is_read = 0
";

$stmt_count = $conn->prepare($count_query);
$stmt_count->bind_param("i", $owner_id);
$stmt_count->execute();
$count_result = $stmt_count->get_result();

if ($count_result && $count_result->num_rows > 0) {
    $count_row = $count_result->fetch_assoc();
    $unread_count = $count_row['total_unread'];
}

/* FETCH OWNER NAME */
$stmt = $conn->prepare("SELECT name FROM owners WHERE owner_id = ?");
$stmt->bind_param("i", $owner_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $owner = $result->fetch_assoc();
    $owner_name = $owner['name'];
} else {
    header("Location: ../logout.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Owner Dashboard | PGLife</title>
    <link rel="stylesheet" href="../css/dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
    <nav class="navbar">
        <div class="logo">PGLife</div>

        <div class="top-right-section">
            <a href="chat.php" class="chat-icon-wrapper">
                <i class="fas fa-comment-dots chat-icon"></i>
                <?php if ($unread_count > 0) { ?>
                    <span class="chat-badge"><?php echo $unread_count; ?></span>
                <?php } ?>
            </a>

            <span class="welcome-text">Welcome, <?php echo htmlspecialchars($owner_name); ?></span>
            <a href="../logout.php" class="logout-btn">Logout</a>
        </div>
    </nav>

    <header class="dashboard-header">
        <div class="header-content">
            <h1>My Owner Dashboard</h1>
            <p>Manage your properties and connect with students.</p>
        </div>
    </header>

    <main class="dashboard-container">
        <div class="card">
            <div class="icon-box blue-bg">👤</div>
            <h3>My Profile</h3>
            <p class="description">View and update your personal owner account details.</p>
            <a href="edit_profile.php" class="btn btn-blue">Edit Profile</a>
        </div>

        <div class="card">
            <div class="icon-box purple-bg">➕</div>
            <h3>Add New PG</h3>
            <p class="description">List a new property to make it available for students.</p>
            <a href="add_pg.php" class="btn btn-purple">Add PG</a>
        </div>

        <div class="card">
            <div class="icon-box orange-bg">🏠</div>
            <h3>My PG Listings</h3>
            <p class="description">View and manage your existing PG properties.</p>
            <a href="my_pgs.php" class="btn btn-orange">View PGs</a>
        </div>
    </main>
</body>
</html>