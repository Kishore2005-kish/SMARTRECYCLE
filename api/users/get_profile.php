<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

include "../db.php";

if (!isset($_GET['uid'])) {
    echo json_encode([
        "status" => "error",
        "message" => "Missing uid"
    ]);
    exit;
}

$uid = $_GET['uid'];

$stmt = $conn->prepare("SELECT uid, name, email, phone, total_points FROM users WHERE uid = ?");
$stmt->bind_param("s", $uid);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    echo json_encode([
        "status" => "error",
        "message" => "User not found"
    ]);
    exit;
}

$user = $result->fetch_assoc();

echo json_encode([
    "status" => "success",
    "data" => $user  // IMPORTANT: dashboard expects `data`
]);

$conn->close();
