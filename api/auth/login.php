<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");

include "../db.php";

$data = json_decode(file_get_contents("php://input"), true);

if (!$data || !isset($data['email'], $data['password'])) {
    echo json_encode(["status" => "error", "message" => "Missing fields"]);
    exit;
}

$email = $data['email'];
$password = $data['password'];

$stmt = $conn->prepare("SELECT id, name, email, phone, password_hash, uid, total_points FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(["status" => "error", "message" => "User not found"]);
    exit;
}

$user = $result->fetch_assoc();

if ($user['password_hash'] !== $password) {
    echo json_encode(["status" => "error", "message" => "Incorrect password"]);
    exit;
}

unset($user['password_hash']); // do not send password back to frontend

echo json_encode([
    "status" => "success",
    "message" => "Login successful",
    "user" => $user
]);
?>
