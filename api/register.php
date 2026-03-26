<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

if (!isset($_SESSION['user_id'])) {
    echo "<script>
        alert('Please login first to book this PG');
        window.location='../index.php';
    </script>";
    exit();
}
require("../includes/database_connect.php");
$user_id = $_SESSION['user_id'];


if($_SERVER["REQUEST_METHOD"] != "POST"){
    die("Invalid Request");
}


use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../PHPMailer/src/Exception.php';
require '../PHPMailer/src/PHPMailer.php';
require '../PHPMailer/src/SMTP.php';


if ($_SERVER["REQUEST_METHOD"] == "POST") {

$property_id = $_POST['property_id'];
$pg_name = $_POST['pg_name'];
$name = $_POST['name'];
$email = $_POST['email'];
$dob = $_POST['dob'];
$gender = $_POST['gender'];
$contact = $_POST['contact'];
$address = $_POST['address'];
$college_name = $_POST['college_name'];
$parent_number = $_POST['parent_number'];
$aadhar = $_POST['aadhar'];

$deposit_amount = $_POST['deposit_amount'];
$payment_method = $_POST['payment_method'];

$upi_id = $_POST['upi_id'] ?? NULL;
$card_number = $_POST['card_number'] ?? NULL;

$payment_status = "Paid";


/* GENERATE BOOKING ID */

$booking_id = "PG" . date("Y") . rand(1000,9999);


/* CHECK DUPLICATE CONTACT */

$check_query = "SELECT * FROM student_registration 
WHERE contact='$contact' AND property_id='$property_id' AND status='active'";
$check_result = mysqli_query($conn,$check_query);


$check_query = "SELECT * FROM student_registration 
WHERE contact='$contact' AND property_id='$property_id' AND status='active'";

if(mysqli_num_rows($check_result) > 0){

echo "<script>
alert('This mobile number is already registered!');
window.history.back();
</script>";

exit();

}


/* INSERT BOOKING */

$sql = "INSERT INTO student_registration
(property_id, user_id, booking_id, name, email, dob, gender, contact, address, college_name, parent_number, aadhar, payment_method, payment_status, upi_id, card_number, deposit_amount, status)

VALUES

('$property_id','$user_id','$booking_id','$name','$email','$dob','$gender','$contact','$address','$college_name','$parent_number','$aadhar','$payment_method','$payment_status','$upi_id','$card_number','$deposit_amount','active')";



if(mysqli_query($conn,$sql)){

echo "Booking Successful";

}
else{

echo "Database Error: " . mysqli_error($conn);

}


/* SEND EMAIL RECEIPT */
$query = "SELECT name FROM properties WHERE id = '$property_id'";
$result = mysqli_query($conn, $query);

$property = mysqli_fetch_assoc($result);

$pg_name = $property['name'];

$mail = new PHPMailer(true);

$mail->isSMTP();
$mail->Host       = 'smtp.gmail.com';
$mail->SMTPAuth   = true;
$mail->Username   = 'koturwarbhagyashri@gmail.com';     // change
$mail->Password   = 'qamf qmmg jbau ntzp';        // change
$mail->SMTPSecure = 'tls';
$mail->Port       = 587;

$mail->setFrom('koturwarbhagyashri@gmail.com', 'PG Life');
$mail->addAddress($email, $name);

$mail->isHTML(true);

$mail->Subject = "PG Booking Confirmation - $booking_id";

$mail->Body = "

<h2>Booking Confirmed 🎉</h2>

<p>Hello <b>$name</b>,</p>

<p>Your PG booking has been successfully confirmed.</p>

<hr>

<h3>Booking Details</h3>

<p><b>PG Name:</b> $pg_name</p>
<p><b>Booking ID:</b> $booking_id</p>
<p><b>Deposit Paid:</b> ₹$deposit_amount</p>
<p><b>Payment Method:</b> $payment_method</p>
<p><b>Payment Status:</b> Paid</p>
<p><b>Date:</b> ".date('d M Y')."</p>

<hr>

<p>Thank you for choosing <b>PG Life</b>.</p>

";

$mail->send();


/* REDIRECT TO SUCCESS PAGE */

echo "<script>
alert('PG Booking Successful!');
window.location='booking_success.php?name=$name&pg=$pg_name&booking_id=$booking_id';
</script>";

}
else{

echo "Error: ".mysqli_error($conn);

}

?>