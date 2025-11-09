<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");

include "../db.php";

$data = json_decode(file_get_contents("php://input"), true);
if (!$data || !isset($data['username'], $data['password'])) {
    echo json_encode(["status"=>"error","message"=>"Missing fields"]); exit;
}

$username = $data['username'];
$password = $data['password'];

$stmt = $conn->prepare("SELECT id, username, password_hash FROM admin WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows === 0) {
    echo json_encode(["status"=>"error","message"=>"Admin not found"]); exit;
}

$admin = $res->fetch_assoc();
if ($admin['password_hash'] !== $password) {
    echo json_encode(["status"=>"error","message"=>"Incorrect password"]); exit;
}

unset($admin['password_hash']);
echo json_encode(["status"=>"success","message"=>"Login successful","admin"=>$admin]);
