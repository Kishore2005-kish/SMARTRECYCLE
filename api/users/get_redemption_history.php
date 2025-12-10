<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, OPTIONS");

require_once "../db.php";

if (!isset($_GET['uid'])) {
    echo json_encode([
        "status" => "error",
        "message" => "uid is required"
    ]);
    exit;
}

$uid = $_GET['uid'];

try {
    $sql = "SELECT 
                r.id,
                rw.name AS reward_name,
                rw.image AS reward_image,
                r.points_spent,
                r.status,
                r.created_at
            FROM redemptions r
            JOIN rewards rw ON r.reward_id = rw.id
            WHERE r.uid = ?
            ORDER BY r.created_at DESC";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $uid);
    $stmt->execute();
    $result = $stmt->get_result();

    $rows = [];
    while ($row = $result->fetch_assoc()) {
        // Trim newline bugs
        $row['reward_image'] = trim($row['reward_image']);
        $rows[] = $row;
    }

    echo json_encode([
        "status" => "success",
        "data" => $rows
    ]);

} catch (Exception $e) {
    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage()
    ]);
}

$conn->close();
