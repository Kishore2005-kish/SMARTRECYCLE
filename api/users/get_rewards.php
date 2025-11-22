<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

include "../db.php";

$sql = "SELECT id, name, description, points_required, image 
        FROM rewards 
        WHERE is_active = 1
        ORDER BY points_required ASC";

$result = $conn->query($sql);

$rewards = [];

while ($row = $result->fetch_assoc()) {
    $row['image'] = "../../" . $row['image']; // adjust path for frontend
    $rewards[] = $row;
}

echo json_encode(["status" => "success", "rewards" => $rewards]);
$conn->close();
