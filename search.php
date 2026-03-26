<?php
require 'includes/database_connect.php';


// Collect search input
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

if ($search !== '') {
    // Redirect to property_list.php with city parameter
    header("Location: property_list.php?city=" . urlencode($search));
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>PG Search</title>
  <style>
    body {
      font-family: "Segoe UI", Arial, sans-serif;
      background: #f4f6f9;
      margin: 0;
      padding: 0;
    }
    .container {
      max-width: 900px;
      margin: 60px auto;
      background: #fff;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    h1 {
      text-align: center;
      color: #333;
      margin-bottom: 20px;
    }
    .search-bar {
      display: flex;
      justify-content: center;
      margin-bottom: 30px;
    }
    .search-bar input[type="text"] {
      width: 70%;
      padding: 12px;
      border: 1px solid #ccc;
      border-radius: 6px 0 0 6px;
      font-size: 16px;
    }
    .search-bar button {
      padding: 12px 20px;
      border: none;
      background: #0078d7;
      color: #fff;
      font-size: 16px;
      border-radius: 0 6px 6px 0;
      cursor: pointer;
      transition: background 0.3s ease;
    }
    .search-bar button:hover {
      background: #005a9e;
    }
    .pg-card {
      background: #fafafa;
      border: 1px solid #e0e0e0;
      border-radius: 8px;
      padding: 20px;
      margin-bottom: 20px;
      transition: transform 0.2s ease;
    }
    .pg-card:hover {
      transform: translateY(-3px);
      box-shadow: 0 4px 10px rgba(0,0,0,0.08);
    }
    .pg-card h3 {
      margin: 0 0 10px;
      color: #0078d7;
    }
    .pg-card p {
      margin: 5px 0;
      color: #555;
    }
    .back-link {
      display: block;
      text-align: center;
      margin-top: 30px;
    }
    .back-link a {
      text-decoration: none;
      color: #0078d7;
      font-weight: bold;
      transition: color 0.3s ease;
    }
    .back-link a:hover {
      color: #005a9e;
    }
  </style>
</head>
<body>
  <div class="container">
    <h1>Find Your Perfect PG</h1>
    <form class="search-bar" action="search_pg.php" method="GET">
      <input type="text" name="search" placeholder="Search by PG name, city, or rent...">
      <button type="submit">Search</button>
    </form>
    <?php
    if ($search !== '') {
        $search = mysqli_real_escape_string($conn, $search);

        // Base query with join to cities table
        $sql = "SELECT p.*, c.name AS city_name 
                FROM properties p 
                JOIN cities c ON p.city_id = c.id 
                WHERE 1=1";

        if (is_numeric($search)) {
            // Numeric search → rent filter
            $sql .= " AND p.rent <= $search";
        } else {
            // Text search → PG name, address, description, city name
            $sql .= " AND (p.name LIKE '%$search%' 
                       OR p.address LIKE '%$search%' 
                       OR p.description LIKE '%$search%' 
                       OR c.name LIKE '%$search%')";
        }

        $result = mysqli_query($conn, $sql);

        if ($result && mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<div class='pg-card'>";
                echo "<h3>" . htmlspecialchars($row['name']) . "</h3>";
                echo "<p><strong>City:</strong> " . htmlspecialchars($row['city_name']) . "</p>";
                echo "<p><strong>Address:</strong> " . htmlspecialchars($row['address']) . "</p>";
                echo "<p><strong>Rent:</strong> ₹" . htmlspecialchars($row['rent']) . "</p>";
                echo "<p><strong>Gender:</strong> " . ucfirst(htmlspecialchars($row['gender'])) . "</p>";
                echo "<p><strong>Ratings:</strong> Cleanliness " . $row['rating_clean'] .
                     ", Food " . $row['rating_food'] .
                     ", Safety " . $row['rating_safety'] . "</p>";
                echo "</div>";
            }
        } else {
            echo "<p>No PGs found matching your search.</p>";
        }
    } else {
        echo "<p style='text-align:center;color:#777;'>Enter a PG name, city, or rent above to search.</p>";
    }

    mysqli_close($conn);
    ?>

    <div class="back-link">
      <a href="dashboard.php">← Back to Dashboard</a>
    </div>
  </div>
</body>
</html>