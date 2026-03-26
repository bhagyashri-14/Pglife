<?php
require_once __DIR__ . "/../includes/database_connect.php";
header("Content-Type: application/json");

$text = strtolower(trim($_POST['message']));

/* ================= FILTER OBJECT ================= */
$filters = [
    "city" => null,
    "budget" => null,
    "gender" => null,
    "food" => false,
    "safety" => false
];

/* ================= EXTRACT CITY ================= */
$cities = ["mumbai", "pune", "delhi", "bangalore", "bengaluru", "hyderabad"];
foreach ($cities as $c) {
    if (strpos($text, $c) !== false) {
        $filters["city"] = ucfirst($c);
        if ($filters["city"] === "Bengaluru") {
            $filters["city"] = "Bangalore";
        }
        break;
    }
}

/* ================= EXTRACT BUDGET ================= */
if (preg_match('/\d+/', $text, $m)) {
    $filters["budget"] = (int)$m[0];
}

/* ================= EXTRACT GENDER ================= */
if (strpos($text, "girl") !== false || strpos($text, "female") !== false) {
    $filters["gender"] = "female";
}
if (strpos($text, "boy") !== false || strpos($text, "male") !== false) {
    $filters["gender"] = "male";
}

/* ================= OTHER INTENTS ================= */
if (strpos($text, "food") !== false) {
    $filters["food"] = true;
}
if (strpos($text, "safe") !== false || strpos($text, "security") !== false) {
    $filters["safety"] = true;
}

/* ================= GREETING ================= */
if (preg_match("/hi|hello|hey/", $text)) {
    echo json_encode([
        "reply" => "Hi 👋 I’m your Student Assistant. Try asking: 'PG for girls under 8000 in Pune'"
    ]);
    exit;
}

/* ================= BUILD QUERY ================= */
$sql = "
SELECT p.name, p.rent, p.gender, c.name AS city
FROM properties p
JOIN cities c ON p.city_id = c.id
WHERE 1=1
";

if ($filters["city"]) {
    $sql .= " AND c.name = '{$filters["city"]}'";
}
if ($filters["budget"]) {
    $sql .= " AND p.rent <= {$filters["budget"]}";
}
if ($filters["gender"]) {
    $sql .= " AND p.gender = '{$filters["gender"]}'";
}

$sql .= " ORDER BY p.rent ASC LIMIT 1";

$result = mysqli_query($conn, $sql);

/* ================= RESPONSE ================= */
if ($row = mysqli_fetch_assoc($result)) {
    $reply = "🏠 I found a PG for you:<br>";
    $reply .= "<b>Name:</b> {$row['name']}<br>";
    $reply .= "<b>City:</b> {$row['city']}<br>";
    $reply .= "<b>Rent:</b> ₹{$row['rent']}<br>";
    $reply .= "<b>Suitable for:</b> {$row['gender']}";
} else {
    $reply = "❌ No PG found matching all your filters. Try changing budget or city.";
}

echo json_encode([
    "reply" => $reply,
    "applied_filters" => $filters
]);
