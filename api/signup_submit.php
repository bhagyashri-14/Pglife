<?php

require("../includes/database_connect.php");

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../PHPMailer/src/Exception.php';
require '../PHPMailer/src/PHPMailer.php';
require '../PHPMailer/src/SMTP.php';

header("Content-Type: application/json");

/* ================= GET FORM DATA ================= */

$full_name    = trim($_POST['full_name']);
$phone        = trim($_POST['phone']);
$email        = trim($_POST['email']);
$password_raw = $_POST['password'];
$college_name = trim($_POST['college_name']);
$gender       = $_POST['gender'];

/* ================= VALIDATION ================= */

if (!$full_name || !$phone || !$email || !$password_raw || !$college_name || !$gender) {
    echo json_encode([
        "success" => false,
        "message" => "All fields are required"
    ]);
    exit;
}

/* ================= HASH PASSWORD ================= */

$password = password_hash($password_raw, PASSWORD_DEFAULT);

/* ================= CHECK EMAIL EXISTS ================= */

$stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo json_encode([
        "success" => false,
        "message" => "Email already registered"
    ]);
    exit;
}

/* ================= INSERT USER ================= */

$insert = $conn->prepare("
INSERT INTO users (email, password, full_name, phone, gender, college_name)
VALUES (?, ?, ?, ?, ?, ?)
");

$insert->bind_param("ssssss",
    $email,
    $password,
    $full_name,
    $phone,
    $gender,
    $college_name
);

if (!$insert->execute()) {
    echo json_encode([
        "success" => false,
        "message" => "Database error"
    ]);
    exit;
}

/* ================= SEND EMAIL ================= */

try {

    $mail = new PHPMailer(true);

    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'koturwarbhagyashri@gmail.com';   // 🔴 YOUR GMAIL
    $mail->Password   = 'qamf qmmg jbau ntzp';     // 🔴 YOUR APP PASSWORD
    $mail->SMTPSecure = 'tls';
    $mail->Port       = 587;

    // Fix localhost SSL issue
    $mail->SMTPOptions = [
        'ssl' => [
            'verify_peer' => false,
            'verify_peer_name' => false,
            'allow_self_signed' => true,
        ],
    ];

    $mail->setFrom('koturwarbhagyashri@gmail.com', 'PG Life Team');
    $mail->addAddress($email, $full_name);

    $mail->isHTML(true);
    $mail->Subject = 'Welcome to PG Life 🎉';

    $mail->Body = "
        <h2>Welcome $full_name 👋</h2>
        <p>Your account has been successfully created on <b>PG Life</b>.</p>
        <p>You can now login and explore PG accommodations. Thank you for Choosing PG Life!</p>
        <br>
        <p>Regards,<br><b>PG Life Team</b></p>
    ";

    $mail->send();

} catch (Exception $e) {
    // Even if mail fails, account is created
    echo json_encode([
        "success" => true,
        "name" => $full_name,
        "message" => "Account created, but email could not be sent."
    ]);
    exit;
}

/* ================= FINAL SUCCESS RESPONSE ================= */

echo json_encode([
    "success" => true,
    "name" => $full_name,
    "message" => "Account created successfully 🎉"
]);

mysqli_close($conn);
?>