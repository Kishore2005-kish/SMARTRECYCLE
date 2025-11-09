<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

include "../db.php";

if (!isset($_GET['uid'])) {
    echo json_encode(["status" => "error", "message" => "Missing UID"]);
    exit;
}

$uid = $_GET['uid'];

// get user id from uid
$userQuery = $conn->prepare("SELECT id FROM users WHERE uid = ?");
$userQuery->bind_param("s", $uid);
$userQuery->execute();
$userResult = $userQuery->get_result();

if ($userResult->num_rows === 0) {
    echo json_encode(["status" => "error", "message" => "User not found"]);
    exit;
}

$user = $userResult->fetch_assoc();
$user_id = $user['id'];

// get submissions
$query = $conn->prepare("SELECT s.id, t.name AS category, s.weight_kg, s.points_awarded, s.created_at 
                         FROM submissions s 
                         JOIN trash_categories t ON s.category_id = t.id 
                         WHERE s.user_id = ? 
                         ORDER BY s.created_at DESC");
$query->bind_param("i", $user_id);
$query->execute();
$result = $query->get_result();

$submissions = [];
while ($row = $result->fetch_assoc()) {
    $submissions[] = $row;
}

echo json_encode([
    "status" => "success",
    "data" => $submissions
]);
?>
