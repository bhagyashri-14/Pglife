<?php
session_start();
require '../includes/database_connect.php';

if (!isset($_SESSION['owner_id'])) {
    header("Location: ../login.php");
    exit;
}

$owner_id = $_SESSION['owner_id'];

if (!isset($_GET['chat_id']) || !is_numeric($_GET['chat_id'])) {
    die("Invalid chat ID.");
}

$chat_id = (int) $_GET['chat_id'];

/* Check chat belongs to this owner */
$check_query = "SELECT id FROM chats WHERE id = ? AND owner_id = ?";
$stmt_check = $conn->prepare($check_query);
$stmt_check->bind_param("ii", $chat_id, $owner_id);
$stmt_check->execute();
$check_result = $stmt_check->get_result();

if ($check_result->num_rows === 0) {
    die("Chat not found or access denied.");
}

/* Mark student messages as read */
$update_read = "
    UPDATE messages 
    SET is_read = 1 
    WHERE chat_id = ? AND sender_type = 'student' AND is_read = 0
";
$stmt_update = $conn->prepare($update_read);
$stmt_update->bind_param("i", $chat_id);
$stmt_update->execute();

/* Fetch all messages */
$message_query = "
    SELECT sender_type, message, sent_at
    FROM messages
    WHERE chat_id = ?
    ORDER BY sent_at ASC
";
$stmt_msg = $conn->prepare($message_query);
$stmt_msg->bind_param("i", $chat_id);
$stmt_msg->execute();
$message_result = $stmt_msg->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Chat</title>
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
            padding: 15px 25px;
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

        .message-box {
            padding: 12px 15px;
            margin: 10px 0;
            border-radius: 10px;
            max-width: 70%;
        }

        .student {
            background: #e9f2ff;
            margin-right: auto;
        }

        .owner {
            background: #d4f8d4;
            margin-left: auto;
            text-align: right;
        }

        .time {
            display: block;
            font-size: 12px;
            color: #666;
            margin-top: 5px;
        }

        .reply-form {
            margin-top: 20px;
            display: flex;
            gap: 10px;
        }

        .reply-form textarea {
            flex: 1;
            padding: 10px;
            border-radius: 8px;
            border: 1px solid #ccc;
            resize: none;
            height: 60px;
        }

        .reply-form button {
            background: #2d6cdf;
            color: white;
            border: none;
            padding: 10px 18px;
            border-radius: 8px;
            cursor: pointer;
        }

        .back-btn {
            display: inline-block;
            margin-top: 20px;
            text-decoration: none;
            background: #555;
            color: white;
            padding: 10px 16px;
            border-radius: 8px;
        }
    </style>
</head>
<body>

<div class="header">
    <h2>Chat Conversation</h2>
</div>

<div class="container">

    <?php while ($msg = $message_result->fetch_assoc()) { ?>
        <div class="message-box <?php echo $msg['sender_type'] === 'owner' ? 'owner' : 'student'; ?>">
            <?php echo nl2br(htmlspecialchars($msg['message'])); ?>
            <span class="time"><?php echo $msg['sent_at']; ?></span>
        </div>
    <?php } ?>

    <form method="POST" class="reply-form">
        <textarea name="message" placeholder="Type your reply..." required></textarea>
        <button type="submit" name="send_message">Send</button>
    </form>

    <a href="chat.php" class="back-btn">Back to Chats</a>
</div>

</body>
</html>

<?php
if (isset($_POST['send_message'])) {
    $message = trim($_POST['message']);

    if (!empty($message)) {
        $insert_query = "
            INSERT INTO messages (chat_id, sender_type, sender_id, message, is_read)
            VALUES (?, 'owner', ?, ?, 0)
        ";
        $stmt_insert = $conn->prepare($insert_query);
        $stmt_insert->bind_param("iis", $chat_id, $owner_id, $message);
        $stmt_insert->execute();

        header("Location: view_chat.php?chat_id=" . $chat_id);
        exit;
    }
}
?>