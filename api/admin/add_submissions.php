<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");

include "../db.php";

$data = json_decode(file_get_contents("php://input"), true);

// ✅ Validate input
if (!$data || !isset($data['admin_id'], $data['user_id'], $data['category_id'], $data['weight'])) {
    echo json_encode(["status" => "error", "message" => "Missing fields"]);
    exit;
}

$admin_id    = (int)$data['admin_id'];
$user_id     = (int)$data['user_id'];
$category_id = (int)$data['category_id'];
$weight      = (float)$data['weight'];

// ✅ Get category details
$cat = $conn->prepare("SELECT points_per_kg FROM trash_categories WHERE id = ?");
$cat->bind_param("i", $category_id);
$cat->execute();
$res = $cat->get_result();

if ($res->num_rows === 0) {
    echo json_encode(["status" => "error", "message" => "Invalid category"]);
    exit;
}

$points_per_kg = $res->fetch_assoc()['points_per_kg'];
$points_awarded = $weight * $points_per_kg;

// ✅ Insert submission record
$stmt = $conn->prepare("INSERT INTO submissions (user_id, category_id, weight_kg, points_awarded, admin_id) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("iidii", $user_id, $category_id, $weight, $points_awarded, $admin_id);

if (!$stmt->execute()) {
    echo json_encode(["status" => "error", "message" => "Insert failed: " . $stmt->error]);
    exit;
}

// ✅ Update total points
$update = $conn->prepare("UPDATE users SET total_points = total_points + ? WHERE id = ?");
$update->bind_param("di", $points_awarded, $user_id);

if (!$update->execute()) {
    echo json_encode(["status" => "error", "message" => "Update failed: " . $update->error]);
    exit;
}

echo json_encode([
    "status" => "success",
    "message" => "Points added successfully",
    "points_awarded" => $points_awarded
]);
?>
