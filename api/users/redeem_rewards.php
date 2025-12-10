<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");

require_once "../db.php";

$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data['uid']) || !isset($data['reward_id'])) {
    echo json_encode([
        "status" => "error",
        "message" => "uid and reward_id required"
    ]);
    exit;
}

$uid = $data['uid'];
$reward_id = $data['reward_id'];

try {
    $conn->begin_transaction();

    // Get reward cost
    $stmt = $conn->prepare("SELECT cost_points FROM rewards WHERE id = ?");
    $stmt->bind_param("i", $reward_id);
    $stmt->execute();
    $reward = $stmt->get_result()->fetch_assoc();

    if (!$reward) {
        echo json_encode(["status" => "error", "message" => "Reward not found"]);
        exit;
    }

    $points_spent = $reward['cost_points'];

    // Insert redemption entry (NO point deduction here)
    $stmt = $conn->prepare("
        INSERT INTO redemptions (uid, reward_id, points_spent, status) 
        VALUES (?, ?, ?, 'pending')
    ");
    $stmt->bind_param("sii", $uid, $reward_id, $points_spent);
    $stmt->execute();

    $conn->commit();

    echo json_encode([
        "status" => "success",
        "message" => "Reward redemption submitted",
        "points_spent" => $points_spent
    ]);

} catch (Exception $e) {
    $conn->rollback();
    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage()
    ]);
}

$conn->close();
?>
