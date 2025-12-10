<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST");

include "../db.php";


// ===============================
// GET REDEMPTIONS (ADMIN)
// ===============================
if ($_SERVER["REQUEST_METHOD"] === "GET") {

    $sql = "
        SELECT 
            r.id,
            r.uid,
            u.name,
            u.points AS user_points,
            rw.name AS reward_name,
            r.status,
            r.points_spent
        FROM redemptions r
        JOIN users u ON r.uid = u.uid
        JOIN rewards rw ON r.reward_id = rw.id
        ORDER BY r.id DESC
    ";

    $result = $conn->query($sql);

    $rows = [];
    while ($row = $result->fetch_assoc()) {
        $rows[] = $row;
    }

    echo json_encode([
        "status" => "success",
        "data" => $rows
    ]);
    exit;
}


// ===============================
// APPROVE / REJECT REDEMPTION
// ===============================
$data = json_decode(file_get_contents("php://input"), true);

$id = $data['id'] ?? null;
$status = $data['status'] ?? null;

if (!$id || !$status) {
    echo json_encode(["status" => "error", "message" => "Invalid data"]);
    exit;
}

$update = $conn->prepare("UPDATE redemptions SET status = ? WHERE id = ?");
$update->bind_param("si", $status, $id);

if (!$update->execute()) {
    echo json_encode(["status" => "error", "message" => "Failed to update status"]);
    exit;
}


// =========================================
// GET USER ID + POINTS SPENT
// =========================================
$getInfo = $conn->prepare("SELECT uid, points_spent FROM redemptions WHERE id = ?");
$getInfo->bind_param("i", $id);
$getInfo->execute();
$result = $getInfo->get_result();
$info = $result->fetch_assoc();

if (!$info) {
    echo json_encode(["status" => "error", "message" => "Redemption not found"]);
    exit;
}

$uid = $info['uid'];
$pointsSpent = $info['points_spent'];


// ===============================
// DEDUCT POINTS
// ===============================
if ($status === "approved") {
    $deduct = $conn->prepare("UPDATE users SET points = points - ? WHERE uid = ?");
    $deduct->bind_param("is", $pointsSpent, $uid);

    if (!$deduct->execute()) {
        echo json_encode(["status" => "error", "message" => "Failed to deduct points"]);
        exit;
    }
}

echo json_encode(["status" => "success", "message" => "Updated successfully"]);
?>
