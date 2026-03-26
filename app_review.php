<?php
session_start();
require "includes/database_connect.php";

if(!isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];
?>

<!DOCTYPE html>
<html>
<head>
<title>Rate PG Life</title>

<style>

body{
font-family:Segoe UI, sans-serif;
background:#f2e6d5;
margin:0;
padding:0;
display:flex;
justify-content:center;
align-items:center;
height:100vh;
}

/* Review Card */

.review-card{
background:#f7efe3;
padding:40px;
border-radius:18px;
box-shadow:0 8px 20px rgba(0,0,0,0.08);
text-align:center;
width:420px;
border:1px solid rgba(0,0,0,0.05);
}

.review-card h2{
margin-bottom:10px;
font-weight:600;
color:#333;
}

.review-card p{
color:#6d6d6d;
font-size:15px;
margin-bottom:25px;
}

/* Star Rating */

.rating{
display:flex;
justify-content:center;
flex-direction:row-reverse;
gap:8px;
margin-bottom:20px;
}

.rating input{
display:none;
}

.rating label{
font-size:30px;
color:#ccc;
cursor:pointer;
transition:0.2s;
}

.rating label:hover,
.rating label:hover ~ label{
color:#FFD700;
}

.rating input:checked ~ label{
color:#FFD700;
}

/* Feedback textarea */

textarea{
width:100%;
height:110px;
border:1px solid #ddd;
border-radius:8px;
padding:12px;
font-size:14px;
resize:none;
outline:none;
margin-bottom:20px;
}

textarea:focus{
border-color:#3BAA84;
box-shadow:0 0 6px rgba(59,170,132,0.3);
}

/* Button */

.submit-btn{
background:#3BAA84;
color:white;
padding:12px 22px;
border:none;
border-radius:10px;
font-size:15px;
cursor:pointer;
transition:0.3s;
}

.submit-btn:hover{
background:#2f9573;
}

/* Success Message */

.success-msg{
position:fixed;
top:25px;
right:25px;
background:#3BAA84;
color:white;
padding:14px 22px;
border-radius:10px;
box-shadow:0 6px 18px rgba(0,0,0,0.2);
font-size:14px;
animation:fadein 0.4s;
}

@keyframes fadein{
from{opacity:0; transform:translateY(-10px);}
to{opacity:1; transform:translateY(0);}
}

</style>

</head>

<body>

<?php
if(isset($_GET['success'])){
echo '<div class="success-msg">✅ Thank you for your feedback!</div>';

echo "<script>
setTimeout(function(){
document.querySelector('.success-msg').style.display='none';
},3000);
</script>";
}
?>

<div class="review-card">

<h2>Enjoying PG Life?</h2>
<p>Your feedback helps us improve the platform.</p>

<form method="POST" action="submit_app_review.php">

<div class="rating">

<input type="radio" name="rating" id="star5" value="5" required>
<label for="star5">★</label>

<input type="radio" name="rating" id="star4" value="4">
<label for="star4">★</label>

<input type="radio" name="rating" id="star3" value="3">
<label for="star3">★</label>

<input type="radio" name="rating" id="star2" value="2">
<label for="star2">★</label>

<input type="radio" name="rating" id="star1" value="1">
<label for="star1">★</label>

</div>

<textarea name="feedback" placeholder="Tell us about your experience..." required></textarea>

<button type="submit" class="submit-btn">
Submit Feedback
</button>

</form>

</div>

</body>
</html>