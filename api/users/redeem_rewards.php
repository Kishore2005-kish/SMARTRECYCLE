<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");

include "../db.php";

$data = json_decode(file_get_contents("php://input"), true);

$uid = $data['uid'] ?? null;
$reward_id = $data['reward_id'] ?? null;

if (!$uid || !$reward_id) {
    echo json_encode(["status" => "error", "message" => "Missing required fields"]);
    exit;
}

// 1. CHECK USER EXISTS
$userSQL = $conn->prepare("SELECT total_points FROM users WHERE uid = ?");
$userSQL->bind_param("s", $uid);
$userSQL->execute();
$user = $userSQL->get_result()->fetch_assoc();

if (!$user) {
    echo json_encode(["status" => "error", "message" => "Invalid user"]);
    exit;
}

// 2. CHECK REWARD EXISTS
$rewardSQL = $conn->prepare("SELECT points_required FROM rewards WHERE id = ?");
$rewardSQL->bind_param("i", $reward_id);
$rewardSQL->execute();
$reward = $rewardSQL->get_result()->fetch_assoc();

if (!$reward) {
    echo json_encode(["status" => "error", "message" => "Invalid reward"]);
    exit;
}

// 3. CHECK POINTS SUFFICIENT
if ($user['total_points'] < $reward['points_required']) {
    echo json_encode(["status" => "error", "message" => "Not enough points"]);
    exit;
}

$conn->begin_transaction();

try {

    // Deduct points from user
    $newPoints = $user['total_points'] - $reward['points_required'];
    $updateSQL = $conn->prepare("UPDATE users SET total_points = ? WHERE uid = ?");
    $updateSQL->bind_param("is", $newPoints, $uid);
    $updateSQL->execute();

    // Insert redemption (your table uses created_at automatically)
    $insertSQL = $conn->prepare(
        "INSERT INTO redemptions (uid, reward_id, status)
         VALUES (?, ?, 'pending')"
    );
    $insertSQL->bind_param("si", $uid, $reward_id);
    $insertSQL->execute();

    $conn->commit();

    echo json_encode(["status" => "success", "message" => "Reward redeemed successfully"]);

} catch (Exception $e) {
    $conn->rollback();
    echo json_encode(["status" => "error", "message" => "Transaction failed"]);
}

$conn->close();
