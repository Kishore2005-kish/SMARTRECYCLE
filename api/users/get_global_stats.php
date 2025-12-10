<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

require_once "../db.php";

/* ---------- CATEGORY TOTALS (ALL USERS) ---------- */
$catSQL = "
    SELECT c.name, SUM(s.weight_kg) AS total_kg
    FROM submissions s
    JOIN trash_categories c ON s.category_id = c.id
    GROUP BY s.category_id
";
$catRes = $conn->query($catSQL);
$category = [];
while ($r = $catRes->fetch_assoc()) {
    $category[] = $r;
}

/* ---------- DAILY TREND ---------- */
$dailySQL = "
    SELECT DATE(created_at) AS day, SUM(weight_kg) AS total_kg
    FROM submissions
    GROUP BY DATE(created_at)
    ORDER BY day ASC
";
$dailyRes = $conn->query($dailySQL);
$daily = [];
while ($r = $dailyRes->fetch_assoc()) {
    $daily[] = $r;
}

/* ---------- MONTHLY TREND ---------- */
$monthlySQL = "
    SELECT DATE_FORMAT(created_at, '%Y-%m') AS month,
           SUM(weight_kg) AS total_kg
    FROM submissions
    GROUP BY DATE_FORMAT(created_at, '%Y-%m')
    ORDER BY month ASC
";
$monthlyRes = $conn->query($monthlySQL);
$monthly = [];
while ($r = $monthlyRes->fetch_assoc()) {
    $monthly[] = $r;
}

/* ---------- SUMMARY ---------- */
$summarySQL = "
    SELECT 
      (SELECT COUNT(*) FROM submissions) AS total_submissions,
      (SELECT COUNT(*) FROM users) AS total_users,
      (SELECT SUM(weight_kg) FROM submissions) AS total_kg
";
$summary = $conn->query($summarySQL)->fetch_assoc();

echo json_encode([
    "status" => "success",
    "category" => $category,
    "daily" => $daily,
    "monthly" => $monthly,
    "summary" => $summary
]);

$conn->close();
?>
