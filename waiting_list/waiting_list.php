<?php
require("../includes/database_connect.php");

$property_id = $_GET['property_id'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Join Waiting List</title>
</head>

<body style="margin:0; font-family: Arial, sans-serif; background: #f4f6f9;">

<div style="
    width: 420px;
    margin: 60px auto;
    background: #ffffff;
    padding: 25px 30px;
    border-radius: 10px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
">

    <h2 style="text-align:center; margin-bottom:20px; color:#333;">
        Join Waiting List
    </h2>

    <form action="waiting_list_submit.php" method="POST">

        <input type="hidden" name="property_id" value="<?php echo $property_id; ?>">

        <!-- Full Name -->
        <label style="font-weight:600;">Full Name</label>
        <input type="text" name="name" required 
        style="width:100%; padding:10px; margin:8px 0 15px; border:1px solid #ccc; border-radius:6px;">

        <!-- Email -->
        <label style="font-weight:600;">Email</label>
        <input type="email" name="email" required 
        style="width:100%; padding:10px; margin:8px 0 15px; border:1px solid #ccc; border-radius:6px;">

        <!-- Phone -->
        <label style="font-weight:600;">Phone</label>
        <input type="text" name="phone" required 
        style="width:100%; padding:10px; margin:8px 0 15px; border:1px solid #ccc; border-radius:6px;">

        <!-- Room Type -->
        <label style="font-weight:600;">Room Type</label>
        <select name="room_type"
        style="width:100%; padding:10px; margin:8px 0 15px; border:1px solid #ccc; border-radius:6px;">
            <option value="Single">Single</option>
            <option value="Double">Double</option>
            <option value="Triple">Triple</option>
        </select>

        <!-- Move-in Date -->
        <label style="font-weight:600;">Move-in Date</label>
        <input type="date" name="move_in_date" required 
        style="width:100%; padding:10px; margin:8px 0 15px; border:1px solid #ccc; border-radius:6px;">

        <!-- Message -->
        <label style="font-weight:600;">Message</label>
        <textarea name="message" rows="3"
        style="width:100%; padding:10px; margin:8px 0 20px; border:1px solid #ccc; border-radius:6px;"></textarea>

        <!-- Button -->
        <button type="submit" 
        style="
            width:100%;
            padding:12px;
            background:#2bb673;
            color:white;
            border:none;
            border-radius:6px;
            font-size:16px;
            font-weight:bold;
            cursor:pointer;
        ">
            Join Waiting List
        </button>

    </form>
</div>

</body>
</html>