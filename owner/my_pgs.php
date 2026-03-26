<?php
require("../includes/database_connect.php");
session_start();

// Ensure owner is logged in
if (!isset($_SESSION['owner_id'])) {
    header("Location: owner_login.php");
    exit();
}

$owner_id = $_SESSION['owner_id'];

// Fetch PGs added by this owner from both tables
$query = "
    SELECT pg_id AS id, pg_name AS name, address, rent, contact, capacity, status
    FROM pg_details
    WHERE owner_id = ?
    UNION
    SELECT id, name, address, rent, '' AS contact, capacity, 'approved' AS status
    FROM properties
    WHERE owner_id = ?
";
$stmt = $conn->prepare($query);
$stmt->bind_param("ii", $owner_id, $owner_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>My PG Listings</title>
  <style>
    body {
      font-family: 'Segoe UI', Arial, sans-serif;
      background-color: #f0f4f8;
      margin: 0;
      padding: 20px;
    }
    h2 {
      text-align: center;
      color: #3b71fe;
      margin-bottom: 20px;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      background: #fff;
      box-shadow: 0 3px 8px rgba(0,0,0,0.1);
    }
    th, td {
      padding: 10px;
      border: 1px solid #ddd;
      text-align: center;
      font-size: 0.95em;
    }
    th {
      background-color: #3b71fe;
      color: #fff;
    }
    tr:nth-child(even) {
      background-color: #f9f9f9;
    }
    .status-approved { color: green; font-weight: bold; }
    .status-pending { color: orange; font-weight: bold; }
    .status-rejected { color: red; font-weight: bold; }
    .back-link {
      display: block;
      margin-top: 20px;
      text-align: center;
      color: #555;
      text-decoration: none;
    }
    .back-link:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <h2>PGs Added by You</h2>
  <table>
    <tr>
      <th>ID</th>
      <th>Name</th>
      <th>Address</th>
      <th>Rent</th>
      <th>Capacity</th>
      <th>Status</th>
    </tr>
    <?php
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $statusClass = "status-" . strtolower($row['status']);
            echo "<tr>
                    <td>{$row['id']}</td>
                    <td>{$row['name']}</td>
                    <td>{$row['address']}</td>
                    <td>₹{$row['rent']}</td>
                    <td>{$row['capacity']}</td>
                    <td class='{$statusClass}'>{$row['status']}</td>
                  </tr>";
        }
    } else {
        echo "<tr><td colspan='7'>No PGs added yet.</td></tr>";
    }
    ?>
  </table>
  <a href="dashboard.php" class="back-link">Back to Dashboard</a>
</body>
</html>