<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

require_once "../db.php";

$uid = $_GET['uid'] ?? null;
if (!$uid) {
    echo json_encode(["status" => "error", "message" => "Missing UID"]);
    exit;
}

// 1. GET USER ID FROM UID
$userSQL = $conn->prepare("SELECT id FROM users WHERE uid = ?");
$userSQL->bind_param("s", $uid);
$userSQL->execute();
$userResult = $userSQL->get_result()->fetch_assoc();

if (!$userResult) {
    echo json_encode(["status" => "error", "message" => "User not found"]);
    exit;
}

$user_id = $userResult['id'];

// 2. SUMMARY STATS
$summarySQL = $conn->prepare("
    SELECT 
        COUNT(*) AS total_submissions,
        COALESCE(SUM(weight_kg), 0) AS total_weight
    FROM submissions
    WHERE user_id = ?
");
$summarySQL->bind_param("i", $user_id);
$summarySQL->execute();
$summary = $summarySQL->get_result()->fetch_assoc();

// 3. CATEGORY DISTRIBUTION
$categorySQL = $conn->prepare("
    SELECT tc.name, SUM(s.weight_kg) AS total_kg
    FROM submissions s
    JOIN trash_categories tc ON tc.id = s.category_id
    WHERE s.user_id = ?
    GROUP BY tc.id
");
$categorySQL->bind_param("i", $user_id);
$categorySQL->execute();
$categoryData = $categorySQL->get_result()->fetch_all(MYSQLI_ASSOC);

// 4. DAILY TREND
$dailySQL = $conn->prepare("
    SELECT DATE(created_at) AS day, SUM(weight_kg) AS total_kg
    FROM submissions
    WHERE user_id = ?
    GROUP BY DATE(created_at)
    ORDER BY day ASC
");
$dailySQL->bind_param("i", $user_id);
$dailySQL->execute();
$dailyData = $dailySQL->get_result()->fetch_all(MYSQLI_ASSOC);

// 5. MONTHLY TREND
$monthlySQL = $conn->prepare("
    SELECT DATE_FORMAT(created_at, '%Y-%m') AS month, SUM(weight_kg) AS total_kg
    FROM submissions
    WHERE user_id = ?
    GROUP BY DATE_FORMAT(created_at, '%Y-%m')
    ORDER BY month ASC
");
$monthlySQL->bind_param("i", $user_id);
$monthlySQL->execute();
$monthlyData = $monthlySQL->get_result()->fetch_all(MYSQLI_ASSOC);

echo json_encode([
    "status" => "success",
    "summary" => $summary,
    "category" => $categoryData,
    "daily" => $dailyData,
    "monthly" => $monthlyData
]);
?>
