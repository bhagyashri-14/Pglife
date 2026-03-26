<?php
require "../includes/database_connect.php";

// Include PHPMailer files
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../vendor/phpmailer/phpmailer/src/Exception.php';
require '../vendor/phpmailer/phpmailer/src/PHPMailer.php';
require '../vendor/phpmailer/phpmailer/src/SMTP.php';

if (!isset($_GET['property_id'])) {
    die("Property ID missing");
}

$property_id = $_GET['property_id'];

$query = "SELECT * FROM waiting_list 
          WHERE property_id='$property_id' AND status='waiting'";

$result = mysqli_query($conn, $query);

if (!$result) {
    die("Query Failed: " . mysqli_error($conn));
}

while ($row = mysqli_fetch_assoc($result)) {

    $mail = new PHPMailer(true);

    try {
        // SMTP SETTINGS (GMAIL)
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'koturwarbhagyashri@gmail.com';      // 👈 your Gmail
        $mail->Password   = 'qamf qmmg jbau ntzp';         // 👈 App Password
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        // Sender & Receiver
        $mail->setFrom('koturwarbhagyashri@gmail.com', 'PG Life');
        $mail->addAddress($row['email'], $row['name']);

        // Email Content
        $mail->isHTML(true);
        $mail->Subject = "Room Available in Your Selected PG 🎉";

        $mail->Body = "
        <h3>Hello {$row['name']},</h3>
        <p>Great news! 🎉</p>
        <p>A room is now available in your selected PG.</p>
        <p><b>Property ID:</b> {$row['property_id']}</p>
        <p>Please login and book your room now before it's gone!</p>
        <br>
        <a href='http://localhost/Sejal/property/property_detail.php?id={$row['property_id']}' 
           style='padding:10px 15px;background:#2bb673;color:#fff;text-decoration:none;border-radius:5px;'>
           Book Now
        </a>
        <br><br>
        <p>Regards,<br>PG Life Team</p>
        ";

        $mail->send();

        // Update status after email sent
        $update = "UPDATE waiting_list SET status='notified' WHERE id=".$row['id'];
        mysqli_query($conn, $update);

    } catch (Exception $e) {
        echo "Mail failed for {$row['email']} - {$mail->ErrorInfo}<br>";
    }
}

echo "✅ All users notified successfully!";
?>