<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");

require_once "../db.php";

$data = json_decode(file_get_contents("php://input"), true);

$uid    = $data["uid"] ?? null;
$name   = $data["name"] ?? null;
$email  = $data["email"] ?? null;
$phone  = $data["phone"] ?? null;
$reason = $data["reason"] ?? null;

if (!$uid || !$name || !$email || !$phone || !$reason) {
    echo json_encode(["status" => "error", "message" => "Missing fields"]);
    exit;
}

$sql = $conn->prepare("
    INSERT INTO volunteers (uid, name, email, phone, reason)
    VALUES (?, ?, ?, ?, ?)
");

$sql->bind_param("sssss", $uid, $name, $email, $phone, $reason);

if ($sql->execute()) {
    echo json_encode(["status" => "success", "message" => "You are now a volunteer!"]);
} else {
    echo json_encode(["status" => "error", "message" => "Database error"]);
}

$conn->close();
?>
