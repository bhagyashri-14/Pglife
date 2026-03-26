<?php
session_start();
require "includes/database_connect.php";

$chat_id = (int)$_GET['chat_id'];

$query = "SELECT sender_type, message FROM messages WHERE chat_id = $chat_id ORDER BY id ASC";
$result = mysqli_query($conn, $query);

while($row = mysqli_fetch_assoc($result)){

    if($row['sender_type'] == 'student'){
        echo "<div class='message user'>{$row['message']}</div>";
    } else {
        echo "<div class='message owner'>{$row['message']}</div>";
    }
}
?>