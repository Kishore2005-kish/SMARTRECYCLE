<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");

include "../db.php";

$data = json_decode(file_get_contents("php://input"), true);

if (!$data || !isset($data['name'], $data['email'], $data['phone'], $data['password'])) {
    echo json_encode(["status" => "error", "message" => "Missing fields"]);
    exit;
}

$name     = $data['name'];
$email    = $data['email'];
$phone    = $data['phone'];
$password = $data['password'];

// Check duplicate email
$check = $conn->prepare("SELECT id FROM users WHERE email = ?");
$check->bind_param("s", $email);
$check->execute();
$check->store_result();

if ($check->num_rows > 0) {
    echo json_encode(["status" => "error", "message" => "Email already registered"]);
    exit;
}

$uid = bin2hex(random_bytes(10)); // 20-char UID

$stmt = $conn->prepare("INSERT INTO users (name, email, phone, password_hash, uid) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("sssss", $name, $email, $phone, $password, $uid);

if ($stmt->execute()) {
    echo json_encode(["status" => "success", "message" => "Registered successfully"]);
} else {
    echo json_encode(["status" => "error", "message" => "DB insert failed"]);
}
?>
