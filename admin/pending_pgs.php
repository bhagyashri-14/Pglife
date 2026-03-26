<?php
session_start();
require("../includes/database_connect.php");

// 🔒 Admin check
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header("Location: admin_login.php");
    exit();
}

// =========================
// HANDLE APPROVE / REJECT
// =========================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $pg_id = intval($_POST['pg_id']);
    $action = $_POST['action'];

    // 🔍 Fetch PG details
    $stmt = $conn->prepare("SELECT * FROM pg_details WHERE pg_id=?");
    $stmt->bind_param("i", $pg_id);
    $stmt->execute();
    $pg = $stmt->get_result()->fetch_assoc();

    if ($pg) {

        // =====================
        // APPROVE
        // =====================
        if ($action === "approve") {

            // Insert into properties
            $insert = $conn->prepare("INSERT INTO properties 
                (city_id, name, address, description, gender, rent, capacity, owner_id) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $insert->bind_param(
                "issssiis",
                $pg['city_id'],
                $pg['pg_name'],
                $pg['address'],
                $pg['description'],
                $pg['gender'],
                $pg['rent'],
                $pg['capacity'],
                $pg['owner_id']
            );
            $insert->execute();

            // Get the new property_id
            $new_property_id = $insert->insert_id;

            // Copy amenities from pg_details into properties_amenities
            if (!empty($pg['amenities'])) {
                $amenities_ids = explode(',', $pg['amenities']);
                foreach ($amenities_ids as $amenity_id) {
                    $amenity_id = intval($amenity_id);
                    $sql_insert = $conn->prepare("INSERT INTO properties_amenities (property_id, amenity_id) VALUES (?, ?)");
                    $sql_insert->bind_param("ii", $new_property_id, $amenity_id);
                    $sql_insert->execute();
                }
            }
            // ✅ Copy photo from pg_details into property_photos
             if (!empty($pg['photo_path'])) {
            $sql_photo = $conn->prepare("INSERT INTO property_photos (pg_id, photo_path) VALUES (?, ?)");
            $sql_photo->bind_param("is", $pg['pg_id'], $pg['photo_path']);
            $sql_photo->execute();
            }


            $status = "approved";
        }

        // =====================
        // REJECT
        // =====================
        elseif ($action === "reject") {
            $status = "rejected";
        }

        // Update status in pg_details
        $update = $conn->prepare("UPDATE pg_details SET status=? WHERE pg_id=?");
        $update->bind_param("si", $status, $pg_id);
        $update->execute();
    }

    header("Location: pending_pgs.php");
    exit();
}

// ✅ Fetch pending PGs with owner name
$result = mysqli_query($conn, "
    SELECT pg_details.*, owners.name AS owner_name
    FROM pg_details
    JOIN owners ON pg_details.owner_id = owners.owner_id
    WHERE pg_details.status='pending'
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Pending PG Approvals</title>
<style>
body { font-family: Arial; background: #f4f6f9; }
h2 { text-align: center; }
.card {
    width: 60%; margin: 20px auto; background: white;
    padding: 20px; border-radius: 10px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}
.btn {
    padding: 8px 14px; border: none; color: white;
    border-radius: 5px; cursor: pointer; margin-right: 10px;
}
.approve { background: green; }
.reject { background: red; }
</style>
</head>
<body>

<h2>Pending PG Approvals</h2>

<?php while ($row = mysqli_fetch_assoc($result)) { ?>
<div class="card">
    <h3><?= htmlspecialchars($row['pg_name']) ?></h3>
    <p><b>Address:</b> <?= $row['address'] ?></p>
    <p><b>Rent:</b> ₹<?= $row['rent'] ?></p>
    <p><b>Room Type:</b> <?= $row['room_type'] ?></p>
    <p><b>Capacity:</b> <?= $row['capacity'] ?></p>
    <p><b>Gender:</b> <?= $row['gender'] ?></p>
    <p><b>Contact:</b> <?= $row['contact'] ?></p>
    <p><b>Description:</b> <?= $row['description'] ?></p>
    <p><b>Owner:</b> <?= $row['owner_name'] ?></p>

    <?php if (!empty($row['photo_path'])): ?>
        <img src="<?= htmlspecialchars($row['photo_path']) ?>" alt="PG Photo" style="max-width:300px; display:block; margin:10px 0;">
    <?php endif; ?>

    <form method="POST" style="display:inline;">
        <input type="hidden" name="pg_id" value="<?= $row['pg_id'] ?>">
        <input type="hidden" name="action" value="approve">
        <button class="btn approve" onclick="return confirm('Approve this PG?')">Approve</button>
    </form>

    <form method="POST" style="display:inline;">
        <input type="hidden" name="pg_id" value="<?= $row['pg_id'] ?>">
        <input type="hidden" name="action" value="reject">
        <button class="btn reject" onclick="return confirm('Reject this PG?')">Reject</button>
    </form>
</div>
<?php } ?>

</body>
</html>