<?php
session_start();
require "includes/database_connect.php";

if (!isset($_SESSION['user_id'])) {
    exit("User not logged in");
}

if(!isset($_POST['chat_id'], $_POST['message'])) exit;

$chat_id = (int)$_POST['chat_id'];
$message = trim($_POST['message']);
$student_id = $_SESSION['user_id'];

if($message === "") exit;

// 1️⃣ Insert student message
$stmt1 = $conn->prepare("INSERT INTO messages (chat_id, sender_type, sender_id, message) VALUES (?, 'student', ?, ?)");
$stmt1->bind_param("iis", $chat_id, $student_id, $message);
$stmt1->execute();
$stmt1->close();

// 2️⃣ Fetch property data
$stmt2 = $conn->prepare("
    SELECT 
        p.name, 
        p.address, 
        p.rent,
        GROUP_CONCAT(a.name SEPARATOR ', ') AS facilities
    FROM chats c
    JOIN properties p ON c.property_id = p.id
    LEFT JOIN properties_amenities pa ON pa.property_id = p.id
    LEFT JOIN amenities a ON pa.amenity_id = a.id
    WHERE c.id = ?
    GROUP BY p.id
");
$stmt2->bind_param("i", $chat_id);
$stmt2->execute();
$result = $stmt2->get_result();
$property = $result->fetch_assoc();
$stmt2->close();

// 3️⃣ Auto-reply logic
$msg = strtolower($message);

if (strpos($msg, "where") !== false || strpos($msg, "address") !== false || strpos($msg, "location") !== false) {
    $reply = "📍 {$property['name']} is located at {$property['address']}.";
}
elseif (strpos($msg, "price") !== false || strpos($msg, "rent") !== false || strpos($msg, "cost") !== false) {
    $reply = "💰 Rent for {$property['name']} is ₹{$property['rent']} per month.";
}
elseif (
    strpos($msg, "facil") !== false || 
    strpos($msg, "amenit") !== false || 
    strpos($msg, "wifi") !== false || 
    strpos($msg, "food") !== false || 
    strpos($msg, "laundry") !== false
) {
    $reply = "🏠 Facilities at {$property['name']}: " . ($property['facilities'] ?: 'Not available');
}
elseif (strpos($msg, "hi") !== false || strpos($msg, "hello") !== false) {
    $reply = "👋 Hello! How can I assist you regarding {$property['name']}?";
}
elseif (
    strpos($msg, "ok") !== false || 
    strpos($msg, "thanks") !== false
) {
    $reply = "You're welcome 😊. Let me know if you need anything else.";
}
else {
    $reply = "Thanks 😊. Ask about 📍location, 💰rent, or 🏠facilities of {$property['name']}.";
}

// 4️⃣ Insert auto-reply
$stmt3 = $conn->prepare("INSERT INTO messages (chat_id, sender_type, sender_id, message) VALUES (?, 'owner', 0, ?)");
$stmt3->bind_param("is", $chat_id, $reply);
$stmt3->execute();
$stmt3->close();

echo "success";
?>