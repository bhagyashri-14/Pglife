<?php
require("../includes/database_connect.php");
session_start();

// Check login
if (!isset($_SESSION['owner_id'])) {
    die("Owner not logged in.");
}

$success = "";
$error = "";

// PHPMailer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../PHPMailer/src/Exception.php';
require '../PHPMailer/src/PHPMailer.php';
require '../PHPMailer/src/SMTP.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $owner_id     = $_SESSION['owner_id'];
    $pg_name      = mysqli_real_escape_string($conn, $_POST['pgName']);
    $address      = mysqli_real_escape_string($conn, $_POST['address']);
    $rent         = (int) $_POST['rent'];
    $room_type    = mysqli_real_escape_string($conn, $_POST['roomType']);
    $contact      = mysqli_real_escape_string($conn, $_POST['contact']);
    $capacity     = (int) $_POST['capacity'];
    $gender       = mysqli_real_escape_string($conn, $_POST['gender']);
    $city_id      = (int) $_POST['city_id'];
    $description  = mysqli_real_escape_string($conn, $_POST['description']);
    $amenities_str = !empty($_POST['amenities']) ? implode(", ", $_POST['amenities']) : NULL;

    $query = "INSERT INTO pg_details 
    (owner_id, pg_name, address, rent, room_type, amenities, contact, capacity, status, gender, city_id, description)
    VALUES
    ('$owner_id','$pg_name','$address','$rent','$room_type','$amenities_str','$contact','$capacity','pending','$gender','$city_id','$description')";

    if (mysqli_query($conn, $query)) {

        $pg_id = mysqli_insert_id($conn);

        // Upload images
        if (!empty($_FILES['photos']['name'][0])) {
            $dir = "..//uploads/$pg_id/";
            if (!is_dir($dir)) mkdir($dir, 0777, true);

            foreach ($_FILES['photos']['tmp_name'] as $key => $tmp_name) {
                $file = time() . "_" . basename($_FILES['photos']['name'][$key]);
                $path = $dir . $file;

                if (move_uploaded_file($tmp_name, $path)) {
                    mysqli_query($conn, "INSERT INTO property_photos (pg_id, photo_path) VALUES ('$pg_id','uploads/$file')");
                }
            }
        }

        // SEND MAIL TO ADMIN
        $mail = new PHPMailer(true);

        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'koturwarbhagyashri@gmail.com';
            $mail->Password = 'qamf qmmg jbau ntzp';
            $mail->SMTPSecure = 'tls';
            $mail->Port = 587;

            $mail->setFrom('koturwarbhagyashri@gmail.com', 'PG Life');
            $mail->addAddress('bhagyashrikoturwar55@gmail.com', 'Admin');

            $mail->isHTML(true);
            $mail->Subject = "New PG Request";

            $mail->Body = "
                <h3>New PG Request</h3>
                <p><b>PG:</b> $pg_name</p>
                <p><b>Address:</b> $address</p>
                <p><b>Rent:</b> ₹$rent</p>
                <p><b>Owner ID:</b> $owner_id</p>

                <p>Please review and approve/reject the request in the admin panel.</p>
            ";

            $mail->send();
        } catch (Exception $e) {}

        $success = "PG added successfully! Wait for admin approval.";
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Add PG Details</title>
  <style>
    body {
      font-family: 'Segoe UI', Arial, sans-serif;
      background:#f0f4f8;
      margin:0;
      display:flex;
      align-items:center;
      justify-content:center;
      min-height:100vh;
    }
    .container {
      background:#fff;
      border-radius:8px;
      padding:20px;
      max-width:650px;
      width:100%;
      box-shadow:0 3px 8px rgba(0,0,0,0.1);
    }
    h2 {
      text-align:center;
      color:#3b71fe;
      margin-bottom:10px;
    }
    p {
      text-align:center;
      color:#555;
      font-size:0.9em;
    }
    form {
      display:flex;
      flex-direction:column;
    }
    label {
      margin-top:10px;
      font-weight:600;
      font-size:0.9em;
    }
    input, textarea, select {
      padding:8px;
      border:1px solid #ccc;
      border-radius:6px;
      font-size:0.9em;
      width:100%;
      box-sizing:border-box;
    }
    .amenities {
      display:flex;
      flex-wrap:wrap;
      gap:8px;
      margin-top:6px;
    }
    .amenities label {
      font-weight:normal;
      font-size:0.85em;
    }
    button {
      margin-top:15px;
      padding:10px;
      background:#3b71fe;
      color:#fff;
      border:none;
      border-radius:6px;
      font-size:1em;
      cursor:pointer;
    }
    button:hover {
      background:#2a52c4;
    }
    .success {
      color:green;
      text-align:center;
      margin-bottom:8px;
    }
    .error {
      color:red;
      text-align:center;
      margin-bottom:8px;
    }
    .back-link {
      margin-top:12px;
      text-align:center;
      display:block;
      color:#555;
      font-size:0.85em;
      text-decoration:none;
    }
    .back-link:hover {
      text-decoration:underline;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>Add PG Details</h2>
    <p>Fill the form below to list your property</p>
    <?php if (!empty($success)) echo "<p class='success'>$success</p>"; ?>
    <?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>
    <form method="POST" enctype="multipart/form-data">
      <label for="pgName">PG Name</label>
      <input type="text" id="pgName" name="pgName" required />

      <label for="address">Address</label>
      <textarea id="address" name="address" required></textarea>

      <label>Gender</label>
      <input type="radio" name="gender" value="male" required> Male
      <input type="radio" name="gender" value="female"> Female
      <input type="radio" name="gender" value="unisex"> Unisex

      <label for="rent">Monthly Rent (₹)</label>
      <input type="number" id="rent" name="rent" required />

      <label for="roomType">Room Type</label>
      <select id="roomType" name="roomType" required>
        <option value="">Select Room Type</option>
        <option value="Single">Single</option>
        <option value="Double">Double</option>
        <option value="Triple">Triple</option>
      </select>

      <label>Amenities</label>
      <div class="amenities">
        <?php
          $result = mysqli_query($conn, "SELECT id, name FROM amenities");
          while($row = mysqli_fetch_assoc($result)) {
              echo '<label><input type="checkbox" name="amenities[]" value="'.$row['id'].'"> '.$row['name'].'</label>';
          }
        ?>
      </div>

      <label for="contact">Contact</label>
      <input type="text" id="contact" name="contact" placeholder="Enter phone/email" required />

      <label for="capacity">Capacity</label>
      <input type="number" id="capacity" name="capacity" required />

      <label for="city_id">City ID</label>
      <input type="number" id="city_id" name="city_id" required />

      <label for="description">Description</label>
      <textarea id="description" name="description"></textarea>

      <label for="photos">Upload Photos</label>
      <input type="file" id="photos" name="photos[]" multiple accept="image/*" />

      <button type="submit">Add PG</button>
    </form>
    <a href="dashboard.php" class="back-link">Back to Dashboard</a>
  </div>
</body>
</html>