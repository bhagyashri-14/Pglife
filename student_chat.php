<?php
session_start();
require 'includes/database_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$student_id = $_SESSION['user_id'];

/* Fetch student details */
$stmt_user = $conn->prepare("SELECT full_name FROM users WHERE id = ?");
$stmt_user->bind_param("i", $student_id);
$stmt_user->execute();
$user_result = $stmt_user->get_result();

if ($user_result->num_rows > 0) {
    $user = $user_result->fetch_assoc();
    $student_name = $user['full_name'];
} else {
    header("Location: logout.php");
    exit;
}

/* Fetch student chats with unread count for each PG */
$chat_query = "
    SELECT 
        c.id AS chat_id,
        p.name AS pg_name,
        COUNT(CASE WHEN m.sender_type = 'owner' AND m.is_read = 0 THEN 1 END) AS unread_count
    FROM chats c
    JOIN properties p ON c.property_id = p.id
    LEFT JOIN messages m ON m.chat_id = c.id
    WHERE c.student_id = ?
    GROUP BY c.id, p.name
    ORDER BY c.id DESC
";

$stmt_chat = $conn->prepare($chat_query);
$stmt_chat->bind_param("i", $student_id);
$stmt_chat->execute();
$chat_result = $stmt_chat->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Chats</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f7fb;
            margin: 0;
            padding: 0;
        }

        .header {
            background: #2d6cdf;
            color: white;
            padding: 18px 25px;
        }

        .container {
            width: 90%;
            max-width: 900px;
            margin: 30px auto;
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }

        .chat-item {
            border-bottom: 1px solid #eee;
            padding: 15px 10px;
        }

        .chat-item:last-child {
            border-bottom: none;
        }

        .chat-item a {
            text-decoration: none;
            color: #222;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .chat-item a:hover {
            color: #2d6cdf;
        }

        .pg-name {
            font-size: 18px;
            font-weight: bold;
        }

        .chat-badge {
            background: red;
            color: white;
            font-size: 12px;
            font-weight: bold;
            border-radius: 50%;
            min-width: 22px;
            height: 22px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 2px 6px;
        }

        .back-btn {
            display: inline-block;
            margin-top: 20px;
            text-decoration: none;
            background: #2d6cdf;
            color: white;
            padding: 10px 16px;
            border-radius: 8px;
        }
    </style>
</head>
<body>

<div class="header">
    <h2>My Chats</h2>
    <p>Hello, <?php echo htmlspecialchars($student_name); ?></p>
</div>

<div class="container">
    <h3>Chats with PG Owners</h3>

    <?php if ($chat_result->num_rows > 0) { ?>
        <?php while ($chat = $chat_result->fetch_assoc()) { ?>
            <div class="chat-item">
                <a href="view_student_chat.php?chat_id=<?php echo $chat['chat_id']; ?>">
                    <span class="pg-name"><?php echo htmlspecialchars($chat['pg_name']); ?></span>
                    <?php if ($chat['unread_count'] > 0) { ?>
                        <span class="chat-badge"><?php echo $chat['unread_count']; ?></span>
                    <?php } ?>
                </a>
            </div>
        <?php } ?>
    <?php } else { ?>
        <p>No chats found.</p>
    <?php } ?>

    <a href="dashboard.php" class="back-btn">Back to Dashboard</a>
</div>

</body>
</html>