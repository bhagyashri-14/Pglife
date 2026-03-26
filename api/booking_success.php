<?php
session_start();

$name = $_GET['name'] ?? "Student";
?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<title>Booking Confirmed | PG Life</title>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/css/bootstrap.min.css">

<style>

.success-card{
margin-top:100px;
padding:40px;
border-radius:12px;
box-shadow:0 5px 20px rgba(0,0,0,0.1);
text-align:center;
}

.success-icon{
font-size:60px;
color:#28a745;
}

</style>

</head>

<body>

<div class="container">

<div class="row justify-content-center">

<div class="col-md-6">

<div class="success-card">

<div class="success-icon">
✔
</div>

<h2 class="mt-3">Booking Confirmed!</h2>

<p class="text-muted">
Thank you <b><?php echo $name; ?></b> for booking with PG Life.
</p>

<p>
Your registration and payment were successful.
</p>

<a href="../index.php" class="btn btn-primary">Back to Home</a>

<a href="../dashboard.php" class="btn btn-outline-secondary">
Go to Dashboard
</a>
</a>

</div>

</div>

</div>

</div>

</body>
</html>