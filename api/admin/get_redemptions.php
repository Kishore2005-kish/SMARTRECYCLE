<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

require_once "../db.php";

$sql = "
    SELECT 
        r.id,
        r.uid,
        u.name,
        u.total_points AS user_points,
        rw.name AS reward_name,
        r.status,
        r.points_spent,
        r.created_at
    FROM redemptions r
    JOIN users u ON r.uid = u.uid
    JOIN rewards rw ON r.reward_id = rw.id
    ORDER BY r.id DESC
";

$res = $conn->query($sql);

$data = [];
while ($row = $res->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode([
    "status" => "success",
    "data" => $data
]);
?>
