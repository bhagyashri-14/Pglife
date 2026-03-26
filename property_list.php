<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once "includes/database_connect.php";

/* -------------------- VALIDATE INPUT -------------------- */

if (!isset($_GET['city']) || empty($_GET['city'])) {
    die("City not specified in URL");
}

$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : NULL;
$city_name = mysqli_real_escape_string($conn, $_GET['city']);

/* -------------------- FETCH CITY -------------------- */

$sql_1 = "SELECT * FROM cities WHERE name='$city_name'";
$result_1 = mysqli_query($conn,$sql_1);
$city = mysqli_fetch_assoc($result_1);

if(!$city){
    die("No PGs available in this city");
}

$city_id = $city['id'];

/* -------------------- FILTER CONDITIONS -------------------- */

$conditions = [];
$conditions[] = "city_id=$city_id";

/* Area filter */
if(!empty($_GET['area'])){
    $area = mysqli_real_escape_string($conn,$_GET['area']);
    $conditions[] = "address LIKE '%$area%'";
}

/* Gender filter */

if(!empty($_GET['gender'])){

    $gender = mysqli_real_escape_string($conn,$_GET['gender']);

    if($gender == "female"){
        $conditions[] = "(gender='female' OR gender='unisex')";
    }

    elseif($gender == "male"){
        $conditions[] = "(gender='male' OR gender='unisex')";
    }

    elseif($gender == "unisex"){
        $conditions[] = "gender='unisex'";
    }

}

/* Rent filter */

if(!empty($_GET['rent'])){
    $rent = (int)$_GET['rent'];
    $conditions[] = "rent <= $rent";
}

/* -------------------- FETCH PROPERTIES -------------------- */

$sql_2 = "SELECT * FROM properties";

if(!empty($conditions)){
    $sql_2 .= " WHERE ".implode(" AND ",$conditions);
}

$result_2 = mysqli_query($conn,$sql_2);
$properties = mysqli_fetch_all($result_2,MYSQLI_ASSOC);


/* -------------------- INTERESTED USERS -------------------- */

$sql_3 = "
SELECT *
FROM interested_users_properties iup
INNER JOIN properties p ON iup.property_id=p.id
WHERE p.city_id=$city_id
";

$result_3 = mysqli_query($conn,$sql_3);
$interested_users_properties = mysqli_fetch_all($result_3,MYSQLI_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta name="viewport" content="width=device-width, initial-scale=1">

<title>PGs in <?php echo htmlspecialchars($city_name); ?> | PG Life</title>

<?php include "includes/head_links.php"; ?>

<link href="css/property_list.css" rel="stylesheet">

</head>

<body>

<?php include "includes/header.php"; ?>


<nav aria-label="breadcrumb">

<ol class="breadcrumb py-2">

<li class="breadcrumb-item">
<a href="index.php">Home</a>
</li>

<li class="breadcrumb-item active">
<?php echo htmlspecialchars($city_name); ?>
</li>

</ol>

</nav>


<div class="container-fluid">

<div class="row">


<!-- FILTER SIDEBAR -->

<div class="col-md-3">

<div class="filter-sidebar">

<h4 class="filter-title">Filters</h4>

<form method="GET">

<input type="hidden" name="city" value="<?php echo htmlspecialchars($city_name); ?>">

<!-- AREA -->

<div class="filter-group">

<label class="filter-label">Area</label>

<input type="text" name="area"
class="filter-input"
value="<?= $_GET['area'] ?? '' ?>"
placeholder="Search area">

</div>


<!-- GENDER -->

<div class="filter-group">

<label class="filter-label">Gender</label>

<div class="gender-buttons">

<label class="gender-btn">
<input type="radio" name="gender" value="male"
<?= ($_GET['gender'] ?? '') == 'male' ? 'checked' : '' ?>>
<span>Boys</span>
</label>

<label class="gender-btn">
<input type="radio" name="gender" value="female"
<?= ($_GET['gender'] ?? '') == 'female' ? 'checked' : '' ?>>
<span>Girls</span>
</label>

<label class="gender-btn">
<input type="radio" name="gender" value="unisex"
<?= ($_GET['gender'] ?? '') == 'unisex' ? 'checked' : '' ?>>
<span>Unisex</span>
</label>

</div>

</div>


<!-- RENT -->

<div class="filter-group">

<label class="filter-label">Max Rent</label>

<select name="rent" class="filter-input">

<option value="">Any</option>
<option value="5000"
<?= ($_GET['rent'] ?? '') == 5000 ? 'selected' : '' ?>>
Below ₹5000
</option>
<option value="8000"
<?= ($_GET['rent'] ?? '') == 8000 ? 'selected' : '' ?>>
Below ₹8000
</option>
<option value="10000"
<?= ($_GET['rent'] ?? '') == 10000 ? 'selected' : '' ?>>
Below ₹10000
</option>

</select>

</div>


<button class="filter-btn">

Apply Filters

</button>

</form>

</div>

</div>


<!-- PROPERTY LIST -->

<div class="col-md-9">

<?php if(count($properties)==0): ?>

<div class="alert alert-warning">
No PG found with selected filters.
</div>

<?php endif; ?>


<?php foreach($properties as $property): ?>

<?php

$property_images = glob("img/properties/".$property['id']."/*");
$image = !empty($property_images) ? $property_images[0] : "img/no-image.png";

$total_rating = round(
($property['rating_clean']+$property['rating_food']+$property['rating_safety'])/3,
1
);

$interested_users_count = 0;
$is_interested = false;

foreach($interested_users_properties as $iup){

if($iup['property_id']==$property['id']){

$interested_users_count++;

if($iup['user_id']==$user_id){
$is_interested=true;
}

}

}

?>

<div class="property-card row">

<div class="col-md-4">

<img src="<?php echo $image; ?>" class="property-image">

</div>


<div class="col-md-8">

<div class="d-flex justify-content-between">

<div class="star-container">

<?php for($i=0;$i<5;$i++): ?>

<?php if($total_rating >= $i+0.8): ?>
<i class="fas fa-star"></i>

<?php elseif($total_rating >= $i+0.3): ?>
<i class="fas fa-star-half-alt"></i>

<?php else: ?>
<i class="far fa-star"></i>

<?php endif; ?>

<?php endfor; ?>

</div>

<div>

<i class="<?php echo $is_interested ? 'fas' : 'far'; ?> fa-heart"></i>

<?php echo $interested_users_count; ?> interested

</div>

</div>


<div class="property-name mt-2">

<?php echo htmlspecialchars($property['name']); ?>

</div>


<div class="text-muted">

<?php echo htmlspecialchars($property['address']); ?>

</div>


<div class="row mt-3">

<div class="col-6">

<div class="rent">

₹ <?php echo number_format($property['rent']); ?>

</div>

<div class="text-muted">

per month

</div>

</div>


<div class="col-6 text-right">

<a href="property_detail.php?property_id=<?php echo $property['id']; ?>" class="btn btn-primary">

View Details

</a>

</div>

</div>

</div>

</div>

<?php endforeach; ?>

</div>

</div>

</div>


<?php

include "includes/signup_modal.php";
include "includes/login_modal.php";
include "includes/footer.php";

?>

<script src="js/property_list.js"></script>

</body>
</html>