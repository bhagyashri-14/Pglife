<?php
session_start();
require "includes/database_connect.php";

/* CHECK LOGIN */
if(!isset($_SESSION['user_id'])){
die("Please login first");
}

/* VALIDATE BOOKING ID */
if(!isset($_GET['booking_id'])){
die("Invalid request");
}

$booking_id = $_GET['booking_id'];

/* FETCH BOOKING */
$query = "SELECT * FROM student_registration WHERE id='$booking_id'";
$result = mysqli_query($conn,$query);
$booking = mysqli_fetch_assoc($result);

if(!$booking){
die("Booking not found");
}

/* EXTRACT DATA */
$deposit = $booking['deposit_amount'];
$email   = $booking['email'];
$name    = $booking['name'];

/* REFUND LOGIC */
$deduction = 200; // fixed deduction
$refund = $deposit - $deduction;

if($refund < 0){
$refund = 0;
}

/* UPDATE DATABASE */
mysqli_query($conn,"
UPDATE student_registration
SET status='cancelled',
refund_amount='$refund',
cancel_date=NOW()
WHERE id='$booking_id'
");

/* ================= EMAIL ================= */

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require 'PHPMailer/src/Exception.php';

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
$mail->addAddress($email, $name);

$mail->isHTML(true);

$mail->Subject = "Booking Cancelled - PG Life";

$mail->Body = "
<h3>Hello $name,</h3>

<p>Your PG booking has been successfully cancelled.</p>

<hr>

<p><b>Deposit Paid:</b> ₹$deposit</p>
<p><b>Deduction:</b> ₹$deduction</p>
<p><b>Refund Amount:</b> ₹$refund</p>

<hr>

<p>The refund will be processed shortly.</p>

<p>Thank you for using <b>PG Life</b>.</p>
";

$mail->send();

} catch (Exception $e) {
error_log("Mail Error: " . $mail->ErrorInfo);
}

/* REDIRECT */

echo "<script>
alert('Booking cancelled successfully. Refund: ₹$refund');
window.location='dashboard.php';
</script>";

?>