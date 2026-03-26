<?php
session_start();
require_once __DIR__ . "/../includes/database_connect.php";


header("Content-Type: application/json");

// Check login
if (!isset($_SESSION['user_id'])) {
    echo json_encode([
        "success" => false,
        "is_logged_in" => false
    ]);
    exit;
}

// Validate input
if (!isset($_GET['property_id']) || !is_numeric($_GET['property_id'])) {
    echo json_encode([
        "success" => false,
        "message" => "Invalid property id"
    ]);
    exit;
}

$user_id = intval($_SESSION['user_id']);
$property_id = intval($_GET['property_id']);

// Check if already interested
$sql = "SELECT id FROM interested_users_properties 
        WHERE user_id = $user_id AND property_id = $property_id";
$result = mysqli_query($conn, $sql);

if (!$result) {
    echo json_encode([
        "success" => false,
        "message" => "Database error"
    ]);
    exit;
}

if (mysqli_num_rows($result) > 0) {
    // Remove interest
    $delete_sql = "DELETE FROM interested_users_properties 
                   WHERE user_id = $user_id AND property_id = $property_id";
    mysqli_query($conn, $delete_sql);

    echo json_encode([
        "success" => true,
        "is_interested" => false,
        "property_id" => $property_id
    ]);
} else {
    // Add interest
    $insert_sql = "INSERT INTO interested_users_properties (user_id, property_id)
                   VALUES ($user_id, $property_id)";
    mysqli_query($conn, $insert_sql);

    echo json_encode([
        "success" => true,
        "is_interested" => true,
        "property_id" => $property_id
    ]);
}
