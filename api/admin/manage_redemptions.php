<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST");

include "../db.php";

// IF ADMIN IS FETCHING LIST
if ($_SERVER["REQUEST_METHOD"] === "GET") {

    $sql = "
        SELECT r.id, r.uid, u.name, rw.name AS reward_name, r.status, r.redeemed_at, r.points_spent
        FROM redemptions r
        JOIN users u ON r.uid = u.uid
        JOIN rewards rw ON r.reward_id = rw.id
        ORDER BY r.redeemed_at DESC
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


// IF ADMIN APPROVES / REJECTS
$data = json_decode(file_get_contents("php://input"), true);

$id = $data['id'] ?? null;
$status = $data['status'] ?? null;

if (!$id || !$status) {
    echo json_encode(["status" => "error", "message" => "Invalid data"]);
    exit;
}

$update = $conn->prepare("UPDATE redemptions SET status = ? WHERE id = ?");
$update->bind_param("si", $status, $id);

if ($update->execute()) {
    echo json_encode(["status" => "success", "message" => "Updated successfully"]);
} else {
    echo json_encode(["status" => "error", "message" => "Update failed"]);
}

$conn->close();
?>
